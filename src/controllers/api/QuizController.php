<?php

namespace app\controllers\api;

use app\models\Quiz;
use yii\web\NotFoundHttpException;

class QuizController extends BaseApiController
{
    public function actionIndex(): array
    {
        $quizzes = Quiz::find()
            ->where(['is_active' => 1])
            ->with('questions')
            ->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        return [
            'items' => array_map(fn($q) => $q->toPublicArray(), $quizzes),
        ];
    }

    public function actionView(string $slug): array
    {
        $quiz = Quiz::find()
            ->where(['slug' => $slug, 'is_active' => 1])
            ->with('questions.options')
            ->one();

        if (!$quiz) {
            throw new NotFoundHttpException('Квиз не найден');
        }

        return [
            'quiz'      => $quiz->toPublicArray(),
            'questions' => array_map(fn($q) => $q->toPublicArray(), $quiz->questions),
        ];
    }
}