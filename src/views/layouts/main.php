<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\helpers\Html;

AppAsset::register($this);
$this->beginPage();
?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>">
    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="<?= Yii::$app->request->csrfToken ?>">
        <meta name="description" content="Играй в квизы о науке, истории, искусстве и космосе. Проверь себя или позови друзей в игровую комнату на QuizVerse.">
        <meta property="og:site_name" content="QuizVerse">
        <meta property="og:type" content="website">
        <meta property="og:title" content="QuizVerse — квизы для любознательных">
        <meta property="og:description" content="Выбирай тему, отвечай на вопросы и играй с друзьями.">
        <title><?= Html::encode($this->title ?: 'QuizVerse — Исследуй знания') ?></title>
        <script>
            try { document.documentElement.dataset.theme = localStorage.getItem('quizverse-theme') || 'dark'; } catch (e) {}
        </script>
        <?php $this->head() ?>
    </head>
    <body>
    <?php $this->beginBody() ?>
    <?= $this->render('//partials/_header') ?>
    <main class="main-content" id="mainContent">
        <?= $content ?>
    </main>
    <?= $this->render('//partials/_footer') ?>
    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage() ?>
