<?php

namespace app\controllers;

use app\models\LoginForm;
use app\models\News;
use app\models\Quiz;
use Yii;
use yii\web\Controller;
use yii\web\ErrorAction;

class SiteController extends Controller
{
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
        ];
    }

    public function actionIndex(): string
    {
        $quizzes = Quiz::find()
            ->where(['is_active' => 1])
            ->with('questions')
            ->orderBy(['sort' => SORT_ASC, 'id' => SORT_ASC])
            ->all();

        $news = News::find()
            ->orderBy(['published_at' => SORT_DESC])
            ->limit(3)
            ->all();

        $questionCount = array_sum(array_map(static function (Quiz $quiz): int {
            return count($quiz->questions);
        }, $quizzes));

        return $this->render('index', [
            'heroSlides'  => array_slice($quizzes, 0, 6),
            'recommended' => array_slice($quizzes, 0, 4),
            'popular'     => $quizzes,
            'news'        => $news,
            'quizCount'   => count($quizzes),
            'questionCount' => $questionCount,
        ]);
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }

    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', ['model' => $model]);
    }
}
