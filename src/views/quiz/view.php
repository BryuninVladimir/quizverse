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

        <div class="quiz-settings-box" style="background: rgba(255,255,255,0.03); border: 1px solid var(--border-subtle); border-radius: 1.2rem; padding: 1.5rem; margin-top: 2rem;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; color: var(--text-primary);"><i class="fas fa-sliders-h" style="color: var(--accent-2);"></i> Настройки игры</h3>

            <form id="quizPlayForm" action="<?= Url::to(['/quiz/play', 'slug' => $quiz->slug]) ?>" method="get">
                <!-- Количество вопросов -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Количество вопросов</label>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <?php
                        $total = count($quiz->questions);
                        $counts = [5, 10, 15, 20];
                        foreach ($counts as $c): if ($c > $total) continue; ?>
                            <label class="setting-pill">
                                <input type="radio" name="count" value="<?= $c ?>" <?= $c === 10 ? 'checked' : '' ?>>
                                <span><?= $c ?></span>
                            </label>
                        <?php endforeach; ?>
                        <label class="setting-pill">
                            <input type="radio" name="count" value="<?= $total ?>">
                            <span>Все (<?= $total ?>)</span>
                        </label>
                    </div>
                </div>

                <!-- Время на ответ -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Время на один вопрос</label>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <?php foreach ([10, 20, 30, 60] as $t): ?>
                            <label class="setting-pill">
                                <input type="radio" name="time" value="<?= $t ?>" <?= $t === 30 ? 'checked' : '' ?>>
                                <span><?= $t ?> сек</span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Сложность (мультиселект) -->
                <div style="margin-bottom: 2rem;">
                    <label style="display: block; color: var(--text-secondary); font-size: 0.85rem; margin-bottom: 0.5rem;">Сложность вопросов</label>
                    <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                        <?php foreach (['easy' => 'Легкие', 'medium' => 'Средние', 'hard' => 'Сложные'] as $val => $label): ?>
                            <label class="setting-pill toggle-pill">
                                <input type="checkbox" name="difficulty[]" value="<?= $val ?>" checked>
                                <span><?= $label ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <button type="submit" class="start-quiz-btn" style="width: 100%; border: none;">
                    <i class="fas fa-play"></i> Начать игру
                </button>
            </form>
        </div>
        <button class="start-quiz-btn" id="createRoomBtn"
                data-quiz-id="<?= (int) $quiz->id ?>"
                style="margin-top: 0.8rem;">
            <i class="fas fa-users"></i> Играть с друзьями
        </button>
    </div>
</div>
