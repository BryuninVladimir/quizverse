<?php

namespace app\assets;

use yii\web\AssetBundle;

class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl  = '@web';

    public $css = [
        'css/base.css',
    ];

    public $js = [
        'https://cdn.jsdelivr.net/npm/qrious@4.0.2/dist/qrious.min.js',
        'js/api.js',
        'js/main.js',
    ];

    public $depends = [
        'yii\web\YiiAsset',
        FontAsset::class,
    ];
}