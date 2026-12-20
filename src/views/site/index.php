<?php

/** @var yii\web\View $this */
/** @var app\models\Quiz[] $heroSlides */
/** @var app\models\Quiz[] $recommended */
/** @var app\models\Quiz[] $popular */
/** @var app\models\News[] $news */
/** @var int $quizCount */
/** @var int $questionCount */

use app\assets\QuizAsset;

QuizAsset::register($this);
$this->title = 'QuizVerse — Исследуй знания';

echo $this->render('_hero', [
    'slides' => $heroSlides,
    'quizCount' => $quizCount,
    'questionCount' => $questionCount,
]);
echo $this->render('_recommended', ['quizzes' => $recommended]);
echo $this->render('_popular', ['quizzes' => $popular]);
echo $this->render('_how-to-play');
echo $this->render('_news', ['news' => $news]);
