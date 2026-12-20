<?php

/** @var yii\web\View $this */
/** @var app\models\Quiz $quiz */

use app\assets\QuizAsset;
use yii\helpers\Html;
use yii\helpers\Url;

QuizAsset::register($this);
$this->title = $quiz->title . ' — QuizVerse';
?>
<div class="detail-container">
    <div class="detail-banner" style="--detail-theme: <?= Html::encode($quiz->theme_color) ?>">
        <img src="<?= Html::encode($quiz->banner) ?>" alt="">
    </div>
    <div class="detail-content">
        <a class="back-button" href="<?= Url::to(['/site/index']) ?>">
            <i class="fas fa-arrow-left"></i> Назад к квизам
        </a>
        <div class="detail-header">
            <h2><?= Html::encode($quiz->title) ?></h2>
        </div>
        <div class="tags-row">
            <span class="tag">
                <i class="fas fa-question-circle"></i> <?= count($quiz->questions) ?> вопросов
            </span>
            <span class="tag <?= Html::encode($quiz->difficultyClass) ?>">
                <i class="fas fa-signal"></i> <?= Html::encode($quiz->difficultyLabel) ?>
            </span>
            <span class="tag">
                <i class="fas fa-clock"></i> ~<?= (int) ceil($quiz->time_limit * count($quiz->questions) / 60) ?> мин
            </span>
        </div>
        <p class="detail-description"><?= Html::encode($quiz->description) ?></p>

        <?php
        $totalQuestions = count($quiz->questions);
        $questionCounts = array_values(array_filter([5, 10, 15, 20], static function (int $count) use ($totalQuestions): bool {
            return $count < $totalQuestions;
        }));
        $questionCounts[] = $totalQuestions;
        $defaultQuestionCount = min(10, $totalQuestions);
        if (!in_array($defaultQuestionCount, $questionCounts, true)) {
            $defaultQuestionCount = $totalQuestions;
        }
        ?>
        <details class="quiz-settings-disclosure">
            <summary>
                <span class="settings-summary-icon"><i class="fas fa-sliders" aria-hidden="true"></i></span>
                <span class="settings-summary-copy"><strong>Настройки игры</strong><small>Количество вопросов, время и сложность</small></span>
                <i class="fas fa-chevron-down settings-chevron" aria-hidden="true"></i>
            </summary>
            <div class="quiz-settings-content">
                <form id="quizPlayForm" action="<?= Url::to(['/quiz/play', 'slug' => $quiz->slug]) ?>" method="get">
                    <fieldset class="setting-group">
                        <legend>Количество вопросов</legend>
                        <div class="setting-options">
                            <?php foreach ($questionCounts as $count): ?>
                                <label class="setting-pill">
                                    <input type="radio" name="count" value="<?= (int) $count ?>" <?= $count === $defaultQuestionCount ? 'checked' : '' ?>>
                                    <span><?= $count === $totalQuestions ? 'Все (' . $totalQuestions . ')' : (int) $count ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <fieldset class="setting-group">
                        <legend>Время на вопрос</legend>
                        <div class="setting-options">
                            <?php foreach ([10, 20, 30, 60] as $seconds): ?>
                                <label class="setting-pill">
                                    <input type="radio" name="time" value="<?= $seconds ?>" <?= $seconds === 30 ? 'checked' : '' ?>>
                                    <span><?= $seconds ?> сек</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>

                    <fieldset class="setting-group">
                        <legend>Сложность вопросов</legend>
                        <div class="setting-options">
                            <?php foreach (['easy' => 'Лёгкие', 'medium' => 'Средние', 'hard' => 'Сложные'] as $value => $label): ?>
                                <label class="setting-pill toggle-pill">
                                    <input type="checkbox" name="difficulty[]" value="<?= $value ?>" checked>
                                    <span><?= $label ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </fieldset>
                </form>
            </div>
        </details>

        <div class="quiz-actions" aria-label="Выбери режим игры">
            <button type="submit" form="quizPlayForm" class="quiz-action-card quiz-action-solo">
                <span class="quiz-action-icon"><i class="fas fa-play" aria-hidden="true"></i></span>
                <span class="quiz-action-copy"><strong>Играть одному</strong><small>Начать квиз сейчас</small></span>
                <i class="fas fa-arrow-right quiz-action-arrow" aria-hidden="true"></i>
            </button>
            <button type="button" class="quiz-action-card quiz-action-online" id="createRoomBtn" data-quiz-id="<?= (int) $quiz->id ?>">
                <span class="quiz-action-icon"><i class="fas fa-users" aria-hidden="true"></i></span>
                <span class="quiz-action-copy"><strong>Играть с друзьями</strong><small>Создать комнату и поделиться ссылкой</small></span>
                <i class="fas fa-arrow-right quiz-action-arrow" aria-hidden="true"></i>
            </button>
        </div>
    </div>
</div>
