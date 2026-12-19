<?php

/** @var app\models\Quiz[] $quizzes */

use yii\helpers\Html;
use yii\helpers\Url;
?>
<section>
    <div class="section-header">
        <h2><i class="fas fa-wand-magic-sparkles"></i> Рекомендуем вам</h2>
        <a href="#popular" class="section-link">Смотреть все <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="rec-scroll">
        <?php foreach ($quizzes as $quiz): ?>
            <a class="rec-card"
               href="<?= Url::to(['/quiz/view', 'slug' => $quiz->slug]) ?>"
               style="--theme: <?= Html::encode($quiz->theme_color) ?>; --theme-glow: <?= Html::encode($quiz->theme_color) ?>66">
                <div class="rec-card-image">
                    <img src="<?= Html::encode($quiz->banner) ?>" alt="">
                    <span class="rec-icon-badge"><i class="fas <?= Html::encode($quiz->icon) ?>"></i></span>
                </div>
                <div class="rec-card-body">
                    <h3><?= Html::encode($quiz->title) ?></h3>
                    <div class="rec-meta">
                        <span><i class="fas fa-question-circle"></i> <?= count($quiz->questions) ?> вопросов</span>
                        <span><i class="fas fa-signal"></i> <?= Html::encode($quiz->difficultyLabel) ?></span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>