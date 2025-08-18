<?php
declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Database\DatabaseConnection;
use Models\Shop;
use Models\Product;
use Models\Client;
use Models\Order;

header('Content-Type: application/json');

try {
    $db = new DatabaseConnection();
    $pdo = $db->getConnection();
    
    // Проверяем работу интерфейса
    $shopModel = new Shop($pdo);
    if (!($shopModel instanceof \DatabaseWrapper)) {
        throw new RuntimeException('Shop model must implement DatabaseWrapper');
    }

    // Пример использования
    $newShop = $shopModel->insert(
        ['name', 'address'],
        ['Тестовый магазин', 'ул. Примерная, 1']
    );
    
    echo json_encode([
        'status' => 'success',
        'data' => $newShop
    ]);
    
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}