<?php

use app\assets\QuizAsset;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\LoginForm $model */

QuizAsset::register($this);

$this->title = 'Вход в QuizVerse';
?>
<div class="detail-container" style="max-width: 460px; margin: 3rem auto; padding: 2.5rem;">
    <h1 style="text-align: center; margin-bottom: 0.5rem; font-size: 1.8rem;"><?= Html::encode($this->title) ?></h1>
    <p style="text-align: center; color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.92rem;">
        Войдите, чтобы сохранять результаты и играть с друзьями
    </p>

    <?php $form = ActiveForm::begin([
        'id' => 'login-form',
        'fieldConfig' => [
            'template' => "{label}\n{input}\n{error}",
            'labelOptions' => ['style' => 'color: var(--text-secondary); font-size: 0.88rem; margin-bottom: 0.4rem; display: block;'],
            'inputOptions' => ['style' => 'width: 100%; padding: 0.85rem 1rem; background: rgba(255,255,255,0.04); border: 1.5px solid var(--border-subtle); border-radius: 0.8rem; color: var(--text-primary); font-size: 1rem; outline: none;'],
            'errorOptions' => ['style' => 'color: #f87171; font-size: 0.8rem; margin-top: 0.3rem; display: block;'],
        ],
    ]); ?>

    <div style="margin-bottom: 1rem;">
        <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'admin']) ?>
    </div>

    <div style="margin-bottom: 1rem;">
        <?= $form->field($model, 'password')->passwordInput(['placeholder' => '••••••••']) ?>
    </div>

    <div style="margin-bottom: 1.5rem;">
        <?= $form->field($model, 'rememberMe')->checkbox([
            'style' => 'accent-color: var(--accent-2); margin-right: 0.5rem;',
            'template' => "<div style=\"display:flex;align-items:center;gap:0.5rem;color:var(--text-secondary);font-size:0.88rem;\">{input}{label}</div>",
        ]) ?>
    </div>

    <?= Html::submitButton('Войти', [
        'class' => 'start-quiz-btn',
        'name' => 'login-button',
        'style' => 'margin-top: 0.5rem;',
    ]) ?>

    <?php ActiveForm::end(); ?>
</div>
