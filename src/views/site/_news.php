<?php

/** @var app\models\News[] $news */

use yii\helpers\Html;
?>
<section id="news">
    <div class="section-header">
        <h2><i class="fas fa-newspaper"></i> Новости и обновления</h2>
    </div>
    <div class="news-grid">
        <?php foreach ($news as $item): ?>
            <div class="news-card">
                <span class="news-tag">
                    <i class="fas <?= Html::encode($item->tag_icon) ?>"></i>
                    <?= Html::encode($item->tag) ?>
                </span>
                <h4><?= Html::encode($item->title) ?></h4>
                <p><?= Html::encode($item->body) ?></p>
                <span class="news-date">
                    <i class="fas fa-calendar"></i> <?= Html::encode($item->publishedLabel) ?>
                </span>
            </div>
        <?php endforeach; ?>
    </div>
</section>
