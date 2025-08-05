<?php
declare(strict_types=1);

// Автозагрузка классов
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Инициализация базы данных
try {
    $db = new Database\DatabaseConnection();
} catch (\RuntimeException $e) {
    die(json_encode([
        'error' => $e->getMessage(),
        'solution' => 'Install SQLite: sudo apt install php-sqlite3'
    ]));
}