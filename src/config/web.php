<?php

$params = require __DIR__ . '/params.php';
$db     = require __DIR__ . '/db.php';

$config = [
    'id'                  => 'quizverse',
    'basePath'            => dirname(__DIR__),
    'bootstrap'           => ['log'],
    'language'            => 'ru-RU',
    'defaultRoute'        => 'site/index',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'components' => [
        'assetManager' => [
            // Обновляет URL статики при изменении файла, чтобы браузер не держал старый CSS.
            'appendTimestamp' => true,
        ],
        'request' => [
            'cookieValidationKey' => 'ВСТАВЬТЕ_СЮДА_СЛУЧАЙНУЮ_СТРОКУ',
            // для api/* отключаем CSRF отдельно в контроллерах, глобально не трогаем
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ],
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
            // на проде: 'class' => 'yii\caching\MemCache' или Redis
        ],
        'user' => [
            'identityClass'   => 'app\models\User',
            'enableAutoLogin' => true,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class'  => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,

        'urlManager' => [
            'enablePrettyUrl'     => true,
            'showScriptName'      => false,
            'enableStrictParsing' => false,
            'rules' => [
                ''                              => 'site/index',
                'quiz/<slug:[a-z0-9\-]+>'       => 'quiz/view',
                'quiz/<slug:[a-z0-9\-]+>/play'  => 'quiz/play',
                'room/<code:[A-Za-z0-9]+>'      => 'room/view',


                'GET quiz/random'          => 'quiz/random',
                'GET api/quizzes'          => 'api/quiz/index',
                'GET api/quizzes/<slug>'   => 'api/quiz/view',

                'POST api/rooms'                => 'api/room/create',
                'POST api/rooms/<code>/join'    => 'api/room/join',
                'GET  api/rooms/<code>/state'   => 'api/room/state',
                'POST api/rooms/<code>/start'   => 'api/room/start',
                'POST api/rooms/<code>/answer'  => 'api/room/answer',
                'POST api/rooms/<code>/finish'  => 'api/room/finish',

                'POST api/attempts'                 => 'api/attempt/start',
                'POST api/attempts/<id:\d+>/answer' => 'api/attempt/answer',
                'POST api/attempts/<id:\d+>/finish' => 'api/attempt/finish',

            ],
        ],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    $config['bootstrap'][]      = 'gii';
    $config['modules']['gii']   = ['class' => 'yii\gii\Module'];
    $config['bootstrap'][]      = 'debug';
    $config['modules']['debug'] = ['class' => 'yii\debug\Module'];
}

return $config;
