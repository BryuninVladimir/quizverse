<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;
use app\models\Quiz;
use app\models\News;
use app\models\User;
use app\models\QuizRoom;
use app\models\QuizAttempt;

class AdminController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            // Пускаем только авторизованных с ролью manager и выше
                            return !Yii::$app->user->isGuest
                                && Yii::$app->user->identity->canAccessAdminPanel();
                        }
                    ],
                ],
                'denyCallback' => function ($rule, $action) {
                    if (Yii::$app->user->isGuest) {
                        return Yii::$app->user->loginRequired();
                    }
                    throw new ForbiddenHttpException('У вас нет прав для доступа в админку.');
                },
            ],
        ];
    }

    /**
     * Главная страница админки (дашборд)
     */
    public function actionIndex(): string
    {
        $stats = [
            'users' => User::find()->count(),
            'quizzes' => Quiz::find()->count(),
            'attempts' => QuizAttempt::find()->count(),
            'rooms' => QuizRoom::find()->count(),
        ];

        return $this->render('index', [
            'stats' => $stats,
        ]);
    }

    /**
     * Список пользователей
     */
    public function actionUsers(): string
    {
        $searchModel = new User();

        // Здесь мы не используем отдельную Search-модель для простоты,
        // просто выводим всех пользователей (Yii GridView сделает пагинацию)
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => User::find(),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('users', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Список квизов
     */
    public function actionQuizzes(): string
    {
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => Quiz::find()->with('questions'),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('quizzes', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Список новостей
     */
    public function actionNews(): string
    {
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => News::find(),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['published_at' => SORT_DESC]],
        ]);

        return $this->render('news', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Список игровых комнат
     */
    public function actionRooms(): string
    {
        $dataProvider = new \yii\data\ActiveDataProvider([
            'query' => QuizRoom::find()->with('quiz'),
            'pagination' => ['pageSize' => 20],
            'sort' => ['defaultOrder' => ['id' => SORT_DESC]],
        ]);

        return $this->render('rooms', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionImport()
    {
        $result = null;

        if (Yii::$app->request->isPost) {
            $file = \yii\web\UploadedFile::getInstanceByName('jsonFile');

            if (!$file) {
                $result = ['success' => false, 'message' => 'Файл не загружен.'];
            } else {
                $content = file_get_contents($file->tempName);
                $data = json_decode($content, true);

                if (json_last_error() !== JSON_ERROR_NONE) {
                    $result = ['success' => false, 'message' => 'Ошибка парсинга JSON: ' . json_last_error_msg()];
                } else {
                    $transaction = Yii::$app->db->beginTransaction();
                    try {
                        $isAppendMode = isset($data['quiz_slug']) && !isset($data['title']);

                        if ($isAppendMode) {
                            // РЕЖИМ ДОБАВЛЕНИЯ ВОПРОСОВ
                            $quiz = Quiz::findOne(['slug' => $data['quiz_slug']]);
                            if (!$quiz) {
                                throw new \Exception("Квиз со slug '{$data['quiz_slug']}' не найден.");
                            }
                            if (empty($data['questions']) || !is_array($data['questions'])) {
                                throw new \Exception("В JSON отсутствует массив 'questions'.");
                            }

                            $qCount = 0;
                            $startPosition = (int) \app\models\Question::find()->where(['quiz_id' => $quiz->id])->max('position') + 1;

                            foreach ($data['questions'] as $qIndex => $qData) {
                                if (empty($qData['text']) || empty($qData['options'])) continue;

                                $question = new \app\models\Question();
                                $question->quiz_id = $quiz->id;
                                $question->text = $qData['text'];
                                $question->image = $qData['image'] ?? null;
                                $question->position = $startPosition + $qIndex;
                                $question->difficulty = $qData['difficulty'] ?? 'medium';

                                if (!$question->save()) {
                                    throw new \Exception('Ошибка сохранения вопроса: ' . json_encode($question->getErrors(), JSON_UNESCAPED_UNICODE));
                                }

                                foreach ($qData['options'] as $oIndex => $oData) {
                                    $option = new \app\models\QuestionOption();
                                    $option->question_id = $question->id;
                                    $option->text = $oData['text'] ?? '';
                                    $option->is_correct = !empty($oData['is_correct']) ? 1 : 0;
                                    $option->position = $oIndex;
                                    if (!$option->save()) throw new \Exception('Ошибка сохранения варианта ответа.');
                                }
                                $qCount++;
                            }

                            $transaction->commit();
                            $result = [
                                'success' => true,
                                'message' => 'Вопросы успешно добавлены!',
                                'details' => ["Квиз: {$quiz->title}", "Добавлено вопросов: {$qCount}"]
                            ];

                        } else {
                            // РЕЖИМ СОЗДАНИЯ НОВОГО КВИЗА
                            if (empty($data['title']) || empty($data['slug']) || empty($data['questions'])) {
                                throw new \Exception('В JSON отсутствуют обязательные поля (title, slug, questions).');
                            }
                            if (Quiz::find()->where(['slug' => $data['slug']])->exists()) {
                                throw new \Exception("Квиз со slug '{$data['slug']}' уже существует.");
                            }

                            $quiz = new Quiz();
                            $quiz->title = $data['title'];
                            $quiz->slug = $data['slug'];
                            $quiz->description = $data['description'] ?? '';
                            $quiz->banner = $data['banner'] ?? null;
                            $quiz->icon = $data['icon'] ?? 'fa-bolt';
                            $quiz->theme_color = $data['theme_color'] ?? '#8b5cf6';
                            $quiz->difficulty = $data['difficulty'] ?? 'medium';
                            $quiz->time_limit = (int) ($data['time_limit'] ?? 30);
                            $quiz->is_active = 1;
                            $quiz->sort = (int) ($data['sort'] ?? 100);
                            $quiz->created_at = time();
                            $quiz->updated_at = time();

                            if (!$quiz->save()) throw new \Exception('Ошибка сохранения квиза: ' . json_encode($quiz->getErrors(), JSON_UNESCAPED_UNICODE));

                            $qCount = 0;
                            foreach ($data['questions'] as $qIndex => $qData) {
                                if (empty($qData['text']) || empty($qData['options'])) continue;

                                $question = new \app\models\Question();
                                $question->quiz_id = $quiz->id;
                                $question->text = $qData['text'];
                                $question->image = $qData['image'] ?? null;
                                $question->position = $qIndex;
                                if (!$question->save()) throw new \Exception('Ошибка сохранения вопроса.');

                                foreach ($qData['options'] as $oIndex => $oData) {
                                    $option = new \app\models\QuestionOption();
                                    $option->question_id = $question->id;
                                    $option->text = $oData['text'] ?? '';
                                    $option->is_correct = !empty($oData['is_correct']) ? 1 : 0;
                                    $option->position = $oIndex;
                                    if (!$option->save()) throw new \Exception('Ошибка сохранения варианта ответа.');
                                }
                                $qCount++;
                            }

                            $transaction->commit();
                            $result = [
                                'success' => true,
                                'message' => 'Квиз успешно создан!',
                                'details' => ["Название: {$quiz->title}", "Вопросов добавлено: {$qCount}"]
                            ];
                        }
                    } catch (\Exception $e) {
                        $transaction->rollBack();
                        $result = ['success' => false, 'message' => $e->getMessage()];
                    }
                }
            }
        }
        return $this->render('import', ['result' => $result]);
    }
}
