<?php

namespace app\controllers\api;

use app\models\{AttemptAnswer, Question, QuestionOption, Quiz, QuizAttempt};
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use app\models\AttemptQuestion;

class AttemptController extends BaseApiController
{
    public function actionStart(): array
    {
        $body   = $this->bodyParams();
        $quizId = (int) ($body['quizId'] ?? 0);

        $quiz = Quiz::find()
            ->where(['id' => $quizId, 'is_active' => 1])
            ->with('questions.options')
            ->one();

        if (!$quiz) {
            throw new NotFoundHttpException('Квиз не найден');
        }
        if (count($quiz->questions) === 0) {
            throw new BadRequestHttpException('В квизе нет вопросов');
        }

        // Выбираем 10 случайных вопросов
        $allQuestionIds = array_map(fn($q) => (int) $q->id, $quiz->questions);
        shuffle($allQuestionIds);
        $selectedIds = array_slice($allQuestionIds, 0, 10);

        // Создаём попытку
        $attempt = new QuizAttempt([
            'quiz_id'    => $quiz->id,
            'token'      => $this->token(),
            'total'      => count($selectedIds),
            'started_at' => time(),
        ]);
        $attempt->save(false);

        // Сохраняем выбранные вопросы в БД в нужном порядке
        foreach ($selectedIds as $position => $questionId) {
            $aq = new AttemptQuestion([
                'attempt_id'  => $attempt->id,
                'question_id' => $questionId,
                'position'    => $position,
            ]);
            $aq->save(false);
        }

        // Формируем ответ клиенту: вопросы в порядке сохранения
        $questionsMap = [];
        foreach ($quiz->questions as $q) {
            $questionsMap[(int) $q->id] = $q;
        }
        $selectedQuestions = [];
        foreach ($selectedIds as $id) {
            if (isset($questionsMap[$id])) {
                $selectedQuestions[] = $questionsMap[$id];
            }
        }

        return [
            'attemptId' => (int) $attempt->id,
            'quiz'      => $quiz->toPublicArray(),
            'questions' => array_map(fn($q) => $q->toPublicArray(), $selectedQuestions),
        ];
    }

    public function actionAnswer(int $id): array
    {
        $attempt = $this->findAttempt($id);
        if ($attempt->finished_at) {
            throw new BadRequestHttpException('Попытка завершена');
        }

        $body       = $this->bodyParams();
        $questionId = (int) ($body['questionId'] ?? 0);
        $optionId   = (int) ($body['optionId'] ?? 0);

        // Проверка: этот вопрос действительно был выдан в данной попытке
        $isAllowed = AttemptQuestion::find()
            ->where(['attempt_id' => $attempt->id, 'question_id' => $questionId])
            ->exists();
        if (!$isAllowed) {
            throw new BadRequestHttpException('Этот вопрос не выдавался в данной попытке');
        }

        $question = Question::find()
            ->where(['id' => $questionId, 'quiz_id' => $attempt->quiz_id])
            ->one();
        if (!$question) {
            throw new NotFoundHttpException('Вопрос не найден');
        }

        $option = QuestionOption::find()
            ->where(['id' => $optionId, 'question_id' => $question->id])
            ->one();
        if (!$option) {
            throw new BadRequestHttpException('Вариант ответа не найден');
        }

        $answer = AttemptAnswer::findOne([
            'attempt_id'  => $attempt->id,
            'question_id' => $question->id,
        ]);
        if (!$answer) {
            $answer = new AttemptAnswer([
                'attempt_id'  => $attempt->id,
                'question_id' => $question->id,
            ]);
        }
        $answer->option_id  = $option->id;
        $answer->is_correct = (bool) $option->is_correct;
        $answer->save(false);

        $correct = $question->getCorrectOption();
        $score   = (int) AttemptAnswer::find()
            ->where(['attempt_id' => $attempt->id, 'is_correct' => 1])
            ->count();

        return [
            'correct'         => (bool) $option->is_correct,
            'correctOptionId' => $correct ? (int) $correct->id : null,
            'score'           => $score,
        ];
    }

    public function actionFinish(int $id): array
    {
        $attempt = $this->findAttempt($id);
        $attempt->score = (int) AttemptAnswer::find()
            ->where(['attempt_id' => $attempt->id, 'is_correct' => 1])
            ->count();
        $attempt->finished_at = time();
        $attempt->save(false);

        return [
            'score'   => (int) $attempt->score,
            'total'   => (int) $attempt->total,
            'percent' => $attempt->total > 0
                ? (int) round($attempt->score / $attempt->total * 100)
                : 0,
        ];
    }

    private function findAttempt(int $id): QuizAttempt
    {
        $attempt = QuizAttempt::findOne(['id' => $id, 'token' => $this->token()]);
        if (!$attempt) {
            throw new NotFoundHttpException('Попытка не найдена');
        }
        return $attempt;
    }
}
