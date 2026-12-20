<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var \yii\web\View $this */

$user = Yii::$app->user;
$isGuest = $user->isGuest;
$identity = $isGuest ? null : $user->identity;
$initial = $isGuest ? '?' : mb_strtoupper(mb_substr($identity->username, 0, 1));
?>
<header class="site-header">
    <div class="header-inner">
        <a href="<?= Url::to(['/site/index']) ?>" class="logo" id="logoLink">
            <span class="logo-icon"><i class="fas fa-bolt"></i></span>
            <span>QuizVerse</span>
        </a>

        <nav class="main-nav" id="mainNav" aria-label="Основная навигация">
            <a href="<?= Url::to(['/site/index']) ?>" class="<?= Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>">Главная</a>
            <a href="<?= Url::to(['/site/index']) ?>#popular">Все квизы</a>
            <a href="<?= Url::to(['/site/index']) ?>#how-to-play">Как играть</a>
            <a href="<?= Url::to(['/site/index']) ?>#news">Новости</a>
            <a class="mobile-random-link" href="<?= Url::to(['/quiz/random']) ?>"><i class="fas fa-dice" aria-hidden="true"></i> Случайный квиз</a>
        </nav>

        <div class="header-actions">
            <?php if (Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index'): ?>
                <label class="search-box">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search" placeholder="Найти квиз..." id="headerSearch" aria-label="Поиск квизов" aria-controls="quizGrid" autocomplete="off">
                </label>
            <?php endif; ?>
            <button class="icon-btn theme-toggle" id="themeToggle" type="button" aria-label="Включить светлую тему" title="Светлая тема"><i class="fas fa-sun" aria-hidden="true"></i></button>
            <button class="icon-btn mobile-menu-toggle" id="mobileNavToggle" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="mainNav">
                <i class="fas fa-bars" aria-hidden="true"></i>
            </button>
            <button class="header-cta random-quiz-button" id="randomQuizBtn" type="button" aria-label="Случайный квиз" title="Случайный квиз" data-url="<?= Url::to(['/quiz/random']) ?>">
                <i class="fas fa-dice"></i> <span>Случайный квиз</span>
            </button>

            <?php if ($isGuest): ?>
                <a href="<?= Url::to(['/site/login']) ?>" class="header-cta" style="background: rgba(255,255,255,0.08); border: 1px solid var(--border-subtle); box-shadow: none;">
                    <i class="fas fa-sign-in-alt"></i> <span>Войти</span>
                </a>
            <?php else: ?>
                <div class="user-menu" id="userMenu">
                    <button class="avatar" id="userMenuBtn" title="<?= Html::encode($identity->username) ?>">
                        <?= Html::encode($initial) ?>
                    </button>
                    <div class="user-menu-dropdown" id="userMenuDropdown">
                        <div class="user-menu-header">
                            <strong><?= Html::encode($identity->username) ?></strong>
                            <small><?= Html::encode($identity->email) ?></small>
                        </div>
                        <?php if ($identity->canAccessAdminPanel()): ?>
                            <a href="<?= Url::to(['/admin/index']) ?>" class="user-menu-item">
                                <i class="fas fa-shield-alt"></i> Админка
                            </a>
                        <?php endif; ?>
                        <div class="user-menu-divider"></div>
                        <?= Html::beginForm(['/site/logout'], 'post', ['style' => 'margin:0']) ?>
                        <button type="submit" class="user-menu-item user-menu-logout">
                            <i class="fas fa-sign-out-alt"></i> Выйти
                        </button>
                        <?= Html::endForm() ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</header>
