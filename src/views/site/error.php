<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception|null $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="detail-container" style="padding: 3rem; text-align: center;">
    <h1 style="font-size: 3rem; color: #a855f7; margin-bottom: 1rem;">Ошибка</h1>
    <h2 style="font-size: 1.5rem; margin-bottom: 1.5rem;"><?= Html::encode($name) ?></h2>
    <p style="color: var(--text-secondary); margin-bottom: 2rem;"><?= nl2br(Html::encode($message)) ?></p>
    <a href="<?= Yii::$app->homeUrl ?>" class="start-quiz-btn" style="display: inline-flex; max-width: 300px;">
        <i class="fas fa-home"></i> На главную
    </a>
</div>