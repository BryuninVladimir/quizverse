<?php

namespace app\controllers;

use app\models\Quiz;
use app\services\GameSettings;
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
        $settings = GameSettings::normalize([
            'count' => Yii::$app->request->get('count'),
            'time' => Yii::$app->request->get('time'),
            'difficulty' => Yii::$app->request->get('difficulty', GameSettings::DIFFICULTIES),
        ], count($quiz->questions));

        return $this->render('play', [
            'quiz' => $quiz,
            'questionCount' => $settings['questionCount'],
            'questionTime' => $settings['questionTime'],
            'difficulties' => $settings['difficulties'],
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
