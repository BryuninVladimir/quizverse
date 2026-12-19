<?php

namespace app\assets;

use yii\web\AssetBundle;

class QuizAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl  = '@web';

    public $css = [
        'css/components.css',
        'css/quiz.css',
    ];

    public $js = [
        'js/hero.js',
        'js/quiz-solo.js',
        'js/room.js',
    ];

    public $depends = [
        AppAsset::class,
    ];
}