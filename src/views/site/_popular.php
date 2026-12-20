<?php

/** @var app\models\Quiz[] $quizzes */

use yii\helpers\Html;
use yii\helpers\Url;
?>
<section id="popular">
    <div class="section-header">
        <h2><i class="fas fa-fire"></i> Популярное сейчас</h2>
    </div>
    <div class="quiz-grid" id="quizGrid">
        <?php foreach ($quizzes as $quiz): ?>
            <a class="quiz-card"
               href="<?= Url::to(['/quiz/view', 'slug' => $quiz->slug]) ?>"
               data-search="<?= Html::encode(mb_strtolower($quiz->title . ' ' . $quiz->description . ' ' . $quiz->difficultyLabel)) ?>"
               style="--theme: <?= Html::encode($quiz->theme_color) ?>; --theme-glow: <?= Html::encode($quiz->theme_color) ?>66">
                <div class="card-image">
                    <img src="<?= Html::encode($quiz->banner) ?>" alt="Квиз: <?= Html::encode($quiz->title) ?>" loading="lazy">
                    <span class="card-icon-badge"><i class="fas <?= Html::encode($quiz->icon) ?>"></i></span>
                </div>
                <div class="card-content">
                    <h2><?= Html::encode($quiz->title) ?></h2>
                    <p class="description"><?= Html::encode($quiz->description) ?></p>
                    <div class="card-divider"></div>
                    <div class="quiz-meta">
                        <span class="meta-item">
                            <i class="fas fa-question-circle"></i> <?= count($quiz->questions) ?> вопросов
                        </span>
                        <span class="difficulty-badge <?= Html::encode($quiz->difficulty) ?>">
                            <?= Html::encode($quiz->difficultyLabel) ?>
                        </span>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="search-empty" id="quizSearchEmpty" hidden>Ничего не найдено. Попробуй другое название или тему.</p>
</section>
