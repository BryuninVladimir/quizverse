<?php

namespace app\controllers;

use app\models\Quiz;
use yii\db\Expression;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class QuizController extends Controller
{
    public function actionView(string $slug): string
    {
        return $this->render('view', ['quiz' => $this->findQuiz($slug)]);
    }

    public function actionPlay(string $slug): string
    {
        $quiz = $this->findQuiz($slug);
        $total = count($quiz->questions);

        $count = (int) Yii::$app->request->get('count', 10);
        $count = max(1, min($count, $total));

        $time = (int) Yii::$app->request->get('time', 30);
        $time = in_array($time, [10, 20, 30, 60]) ? $time : 30;

        // Массив сложностей (например, ['easy', 'medium'])
        $difficulty = Yii::$app->request->get('difficulty', ['easy', 'medium', 'hard']);
        if (!is_array($difficulty)) {
            $difficulty = ['easy', 'medium', 'hard'];
        }
        $validDifficulties = ['easy', 'medium', 'hard'];
        $difficulty = array_intersect($difficulty, $validDifficulties);
        if (empty($difficulty)) {
            $difficulty = ['easy', 'medium', 'hard']; // если ничего не выбрано, берем все
        }

        return $this->render('play', [
            'quiz' => $quiz,
            'questionCount' => $count,
            'questionTime' => $time,
            'difficulties' => array_values($difficulty),
        ]);
    }

    public function actionRandom()
    {
        $slug = Quiz::find()
            ->select('slug')
            ->where(['is_active' => 1])
            ->orderBy(new Expression('RAND()'))
            ->scalar();

        if (!$slug) {
            throw new NotFoundHttpException('Нет доступных квизов');
        }
        return $this->redirect(['/quiz/view', 'slug' => $slug]);
    }

    private function findQuiz(string $slug): Quiz
    {
        $quiz = Quiz::find()
            ->where(['slug' => $slug, 'is_active' => 1])
            ->with('questions.options')
            ->one();

        if (!$quiz) {
            throw new NotFoundHttpException('Квиз не найден');
        }
        return $quiz;
    }
}
