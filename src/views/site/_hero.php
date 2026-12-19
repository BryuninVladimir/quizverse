<?php

/** @var app\models\Quiz[] $slides */

use yii\helpers\Html;
use yii\helpers\Json;
use yii\helpers\Url;

$slidesData = array_map(static function ($q) {
    return [
        'img'       => $q->banner,
        'tint'      => 'rgba(139,92,246,0.45)',
        'badgeIcon' => $q->icon,
        'badgeText' => $q->difficultyLabel,
        'title'     => $q->title,
        'text'      => $q->description,
        'url'       => Url::to(['/quiz/view', 'slug' => $q->slug]),
    ];
}, $slides);

$first = $slides[0] ?? null;
?>
<section class="hero-promo" id="heroPromo"
         data-slides="<?= Html::encode(Json::encode($slidesData, JSON_UNESCAPED_UNICODE)) ?>">
    <div class="hero-backdrop">
        <img class="hero-backdrop-img active" id="bdA"
             src="<?= Html::encode($first->banner ?? '') ?>" alt="">
        <img class="hero-backdrop-img" id="bdB" src="" alt="">
        <div class="hero-backdrop-tint" id="heroTint"></div>
    </div>
    <div class="hero-visual">
        <?php foreach ($slides as $i => $slide): ?>
            <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>">
                <img src="<?= Html::encode($slide->banner) ?>" alt="">
            </div>
        <?php endforeach; ?>
    </div>
    <div class="hero-shade"></div>
    <div class="hero-content" id="heroContent">
        <div class="hero-badge" id="heroBadge">
            <i class="fas <?= Html::encode($first->icon ?? 'fa-rocket') ?>"></i>
            <?= Html::encode($first->difficultyLabel ?? 'Квиз') ?>
        </div>
        <h1 id="heroTitle"><?= Html::encode($first->title ?? 'QuizVerse') ?></h1>
        <p id="heroText"><?= Html::encode($first->description ?? '') ?></p>
        <div class="hero-actions">
            <button class="btn-primary" id="heroStartBtn"
                    data-url="<?= $first ? Url::to(['/quiz/view', 'slug' => $first->slug]) : '#' ?>">
                <i class="fas fa-play"></i> Начать квиз
            </button>
            <a href="#popular" class="btn-ghost">
                <i class="fas fa-compass"></i> Все категории
            </a>
        </div>
        <div class="hero-stats">
            <div class="hero-stat"><strong><?= count($slides) ?>+</strong><span>квизов</span></div>
            <div class="hero-stat"><strong>45K</strong><span>игроков</span></div>
            <div class="hero-stat"><strong>4.8</strong><span>средний рейтинг</span></div>
        </div>
    </div>
    <div class="hero-dots" id="heroDots"></div>
</section>