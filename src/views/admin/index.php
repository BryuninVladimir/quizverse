<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $stats */

$this->title = 'Админ-панель';
?>
<div class="detail-container" style="padding: 2rem; max-width: 1000px; margin: 2rem auto;">
    <h1 style="margin-bottom: 2rem; color: var(--text-primary);">
        <i class="fas fa-shield-alt" style="color: #f87171;"></i> <?= Html::encode($this->title) ?>
    </h1>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <!-- Карточки со статистикой -->
        <div class="news-card" style="text-align: center; padding: 2rem;">
            <h2 style="font-size: 2.5rem; color: #a855f7; margin-bottom: 0.5rem;"><?= $stats['users'] ?></h2>
            <span style="color: var(--text-secondary);">Пользователей</span>
        </div>
        <div class="news-card" style="text-align: center; padding: 2rem;">
            <h2 style="font-size: 2.5rem; color: #a855f7; margin-bottom: 0.5rem;"><?= $stats['quizzes'] ?></h2>
            <span style="color: var(--text-secondary);">Квизов</span>
        </div>
        <div class="news-card" style="text-align: center; padding: 2rem;">
            <h2 style="font-size: 2.5rem; color: #a855f7; margin-bottom: 0.5rem;"><?= $stats['attempts'] ?></h2>
            <span style="color: var(--text-secondary);">Попыток</span>
        </div>
        <div class="news-card" style="text-align: center; padding: 2rem;">
            <h2 style="font-size: 2.5rem; color: #a855f7; margin-bottom: 0.5rem;"><?= $stats['rooms'] ?></h2>
            <span style="color: var(--text-secondary);">Комнат</span>
        </div>
    </div>

    <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Управление таблицами</h3>
    <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <a href="<?= Url::to(['/admin/users']) ?>" class="header-cta" style="font-size: 1rem; padding: 1rem 2rem;">
            <i class="fas fa-users"></i> Пользователи
        </a>
        <a href="<?= Url::to(['/admin/quizzes']) ?>" class="header-cta" style="font-size: 1rem; padding: 1rem 2rem;">
            <i class="fas fa-list"></i> Квизы
        </a>
        <a href="<?= Url::to(['/admin/news']) ?>" class="header-cta" style="font-size: 1rem; padding: 1rem 2rem;">
            <i class="fas fa-newspaper"></i> Новости
        </a>
        <a href="<?= Url::to(['/admin/rooms']) ?>" class="header-cta" style="font-size: 1rem; padding: 1rem 2rem;">
            <i class="fas fa-door-open"></i> Комнаты
        </a>
        <a href="<?= Url::to(['/admin/import']) ?>" class="header-cta" style="font-size: 1rem; padding: 1rem 2rem; background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
            <i class="fas fa-file-import"></i> Импорт квиза (JSON)
        </a>
    </div>
</div>
