<?php

declare(strict_types=1);

defined('YII_DEBUG') or define('YII_DEBUG', true);
defined('YII_ENV') or define('YII_ENV', 'test');

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../vendor/yiisoft/yii2/Yii.php';

// Minimal app config for unit tests with in-memory SQLite
$app = new \yii\web\Application([
    'id' => 'test-app',
    'basePath' => dirname(__DIR__),
    'components' => [
        'request' => [
            'cookieValidationKey' => 'test-key',
            'scriptFile' => __DIR__ . '/index.php',
            'scriptUrl' => '/index.php',
        ],
        'db' => [
            'class' => 'yii\db\Connection',
            'dsn' => 'sqlite::memory:',
        ],
    ],
]);

// Create minimal table schemas so ActiveRecord models can be instantiated
$db = Yii::$app->db;
$db->createCommand('CREATE TABLE IF NOT EXISTS customer (id INTEGER PRIMARY KEY, name TEXT)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS "user" (id INTEGER PRIMARY KEY, username TEXT, status INTEGER)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS history (id INTEGER PRIMARY KEY, ins_ts TEXT, customer_id INTEGER, event TEXT, object TEXT, object_id INTEGER, message TEXT, detail TEXT, user_id INTEGER)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS call (id INTEGER PRIMARY KEY, ins_ts TEXT, direction INTEGER, user_id INTEGER, customer_id INTEGER, status INTEGER, phone_from TEXT, phone_to TEXT, comment TEXT)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS sms (id INTEGER PRIMARY KEY, user_id INTEGER, customer_id INTEGER, status INTEGER, phone_from TEXT, message TEXT, ins_ts TEXT, direction INTEGER, phone_to TEXT, type INTEGER, formatted_message TEXT)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS task (id INTEGER PRIMARY KEY, user_id INTEGER, customer_id INTEGER, status INTEGER, title TEXT, text TEXT, due_date TEXT, priority INTEGER, ins_ts TEXT)')->execute();
$db->createCommand('CREATE TABLE IF NOT EXISTS fax (id INTEGER PRIMARY KEY, user_id INTEGER, direction INTEGER, type INTEGER, ins_ts TEXT)')->execute();
