<?php

/** @var yii\web\View $this */
/** @var app\models\Quiz $quiz */
/** @var int $questionCount */
/** @var int $questionTime */
/** @var string[] $difficulties */

use app\assets\QuizAsset;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\web\View;
use yii\helpers\Html;

QuizAsset::register($this);
$this->title = 'Игра: ' . $quiz->title;

$this->registerJs(
    'window.QuizConfig = ' . Json::htmlEncode([
        'quizId'        => (int) $quiz->id,
        'questionCount' => (int) $questionCount,
        'questionTime'  => (int) $questionTime,
        'difficulties'  => $difficulties, // массив
        'quiz'          => $quiz->toPublicArray(),
        'api'       => [
            'start'  => Url::to(['/api/attempt/start']),
            'answer' => Url::to(['/api/attempt/answer', 'id' => '__ID__']),
            'finish' => Url::to(['/api/attempt/finish', 'id' => '__ID__']),
        ],
    ]) . ';',
    View::POS_HEAD
);
?>
<div class="q-page-open">
    <div class="q-container" style="--q-theme: <?= Html::encode($quiz->theme_color) ?>; --q-theme-glow: <?= Html::encode($quiz->theme_color) ?>80;">
        <?= $this->render('//partials/_quiz-shell', [
            'themeColor' => $quiz->theme_color,
            'title'      => $quiz->title,
        ]) ?>
    </div>
</div>
