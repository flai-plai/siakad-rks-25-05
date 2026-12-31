<?php

$db = [
    'class' => \yii\db\Connection::class,
    'dsn' => 'mysql:host=localhost;port=3307;dbname=siakad_rbac',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    //'enableSchemaCache' => true,
    //'schemaCacheDuration' => 60,
    //'schemaCache' => 'cache',
];

$localConfig = __DIR__ . '/db-local.php';
return is_file($localConfig) ? array_replace($db, require $localConfig) : $db;
