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

        <nav class="main-nav">
            <a href="<?= Url::to(['/site/index']) ?>" class="<?= Yii::$app->controller->id === 'site' && Yii::$app->controller->action->id === 'index' ? 'active' : '' ?>">Главная</a>
            <a href="<?= Url::to(['/site/index']) ?>#popular">Все квизы</a>
            <div class="nav-dropdown">
                <a href="#">Категории</a>
                <div class="mega-menu">
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'history']) ?>"><i class="fas fa-landmark"></i> История</a>
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'science']) ?>"><i class="fas fa-flask"></i> Наука</a>
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'art']) ?>"><i class="fas fa-palette"></i> Искусство</a>
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'geography']) ?>"><i class="fas fa-globe"></i> География</a>
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'literature']) ?>"><i class="fas fa-book-open"></i> Литература</a>
                    <a href="<?= Url::to(['/quiz/view', 'slug' => 'space']) ?>"><i class="fas fa-rocket"></i> Космос</a>
                </div>
            </div>
            <a href="#">Рейтинги</a>
            <a href="#">Новости</a>
        </nav>

        <div class="header-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Поиск квизов..." id="headerSearch">
            </div>
            <button class="icon-btn" id="themeToggle"><i class="fas fa-moon"></i></button>
            <button class="icon-btn" title="Поддержка"><i class="fas fa-headset"></i></button>
            <button class="header-cta" id="randomQuizBtn" data-url="<?= Url::to(['/quiz/random']) ?>">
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
                        <a href="#" class="user-menu-item">
                            <i class="fas fa-user"></i> Профиль
                        </a>
                        <a href="#" class="user-menu-item">
                            <i class="fas fa-history"></i> Мои попытки
                        </a>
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
