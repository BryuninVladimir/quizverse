<?php

/** @var yii\web\View $this */
/** @var app\models\Quiz[] $heroSlides */
/** @var app\models\Quiz[] $recommended */
/** @var app\models\Quiz[] $popular */
/** @var app\models\News[] $news */

use app\assets\QuizAsset;

QuizAsset::register($this);
$this->title = 'QuizVerse — Исследуй знания';

echo $this->render('_hero', ['slides' => $heroSlides]);
echo $this->render('_recommended', ['quizzes' => $recommended]);
echo $this->render('_popular', ['quizzes' => $popular]);
echo $this->render('_news', ['news' => $news]);