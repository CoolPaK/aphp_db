<?php
declare(strict_types=1);

require_once __DIR__ . '/../autoload.php';

use Database\DatabaseConnection;
use Models\Shop;
use Models\Product;
use Models\Client;
use Models\Order;

header('Content-Type: application/json');

// Инициализация подключения
try {
    $db = new DatabaseConnection();
    $pdo = $db->getConnection();
} catch (RuntimeException $e) {
    http_response_code(500);
    die(json_encode(['error' => $e->getMessage()]));
}

// Инициализация моделей
$shopModel = new Shop($pdo);
$productModel = new Product($pdo);
$clientModel = new Client($pdo);
$orderModel = new Order($pdo);

// Парсинг URL
$requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Маршрутизация
switch ("$method $requestPath") {
    // Магазины
    case 'GET /shops':
        echo json_encode($shopModel->findAll());
        break;
        
    case 'POST /shops':
        $data = json_decode(file_get_contents('php://input'), true);
        echo json_encode($shopModel->insert($data));
        break;
        
    // Продукты
    case 'GET /products':
        echo json_encode($productModel->findAll());
        break;
        
    // Клиенты
    case 'GET /clients':
        echo json_encode($clientModel->findAll());
        break;
        
    // Заказы
    case 'POST /orders':
        $data = json_decode(file_get_contents('php://input'), true);
        try {
            $result = $orderModel->createOrder(
                $data['shop_id'],
                $data['client_id'],
                $data['products']
            );
            echo json_encode($result);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
        break;
        
    // Главная страница
    case 'GET /':
        echo json_encode([
            'endpoints' => [
                '/shops' => ['GET' => 'Список магазинов', 'POST' => 'Добавить магазин'],
                '/products' => ['GET' => 'Список продуктов'],
                '/clients' => ['GET' => 'Список клиентов'],
                '/orders' => ['POST' => 'Создать заказ']
            ]
        ]);
        break;
        
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint not found']);
}