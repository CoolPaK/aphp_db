<?php
declare(strict_types=1);

define('DB_PATH', __DIR__ . '/../var/db/apph_db.sqlite');
define('APP_ROOT', __DIR__ . '/..');

// Создаем директорию для базы данных, если ее нет
if (!file_exists(dirname(DB_PATH))) {
    mkdir(dirname(DB_PATH), 0755, true);
}

require_once APP_ROOT . '/src/Database/DatabaseConnection.php';
require_once APP_ROOT . '/src/Migrations/DatabaseMigrator.php';

// Инициализация базы данных
$db = new Database\DatabaseConnection();
Database\Migrations\DatabaseMigrator::run($db->getConnection());

function getDatabaseConnection(): PDO
{
    static $db = null;
    if ($db === null) {
        $db = new Database\DatabaseConnection();
    }
    return $db->getConnection();
}