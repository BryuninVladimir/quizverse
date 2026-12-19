<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => 'mysql:host=' . (getenv('MYSQL_HOST') ?: 'db') . ';port=3306;dbname=' . (getenv('MYSQL_DATABASE') ?: 'quizverse') . ';charset=utf8mb4',
    'username' => getenv('MYSQL_USER') ?: 'quizverse_user',
    'password' => getenv('MYSQL_PASSWORD') ?: 'quizverse_pass',
    'charset' => 'utf8mb4',
    'enableSchemaCache' => true,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
