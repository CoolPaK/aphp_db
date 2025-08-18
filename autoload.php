<?php
declare(strict_types=1);

// Автозагрузка классов
spl_autoload_register(function ($className) {
    $file = __DIR__ . '/src/' . str_replace('\\', '/', $className) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Проверка реализации интерфейса
if (!interface_exists('DatabaseWrapper')) {
    die('DatabaseWrapper interface not found');
}

// Инициализация базы данных
try {
    $db = new Database\DatabaseConnection();
    $pdo = $db->getConnection();
    
    // Проверяем, что BaseModel реализует DatabaseWrapper
    if (!in_array('DatabaseWrapper', class_implements('Models\BaseModel'))) {
        die('BaseModel must implement DatabaseWrapper interface');
    }
} catch (\RuntimeException $e) {
    die(json_encode(['error' => $e->getMessage()]));
}