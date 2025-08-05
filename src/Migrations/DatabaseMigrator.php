<?php
declare(strict_types=1);

namespace Database\Migrations;

use PDO;
use PDOException;

class DatabaseMigrator
{
    public static function run(PDO $pdo): void
    {
        try {
            $pdo->beginTransaction();

            $tables = [
                'shops' => 'CREATE TABLE IF NOT EXISTS shops (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    address TEXT NOT NULL,
                    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
                )',
                
                'products' => 'CREATE TABLE IF NOT EXISTS products (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    shop_id INTEGER NOT NULL,
                    name TEXT NOT NULL,
                    price REAL NOT NULL,
                    count INTEGER NOT NULL DEFAULT 0,
                    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
                )',
                
                'clients' => 'CREATE TABLE IF NOT EXISTS clients (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    name TEXT NOT NULL,
                    surname TEXT NOT NULL,
                    phone TEXT NOT NULL UNIQUE,
                    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
                )',
                
                'orders' => 'CREATE TABLE IF NOT EXISTS orders (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    shop_id INTEGER NOT NULL,
                    client_id INTEGER NOT NULL,
                    total_amount REAL NOT NULL DEFAULT 0,
                    status TEXT NOT NULL DEFAULT "new",
                    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (shop_id) REFERENCES shops(id),
                    FOREIGN KEY (client_id) REFERENCES clients(id)
                )',
                
                'order_products' => 'CREATE TABLE IF NOT EXISTS order_products (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    order_id INTEGER NOT NULL,
                    product_id INTEGER NOT NULL,
                    shop_id INTEGER NOT NULL,
                    quantity INTEGER NOT NULL DEFAULT 1,
                    price_at_order REAL NOT NULL,
                    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
                    FOREIGN KEY (product_id) REFERENCES products(id),
                    FOREIGN KEY (shop_id) REFERENCES shops(id)
                )'
            ];

            foreach ($tables as $table => $sql) {
                $pdo->exec($sql);
            }

            self::seedInitialData($pdo);
            $pdo->commit();
        } catch (PDOException $e) {
            $pdo->rollBack();
            die("Migration failed: " . $e->getMessage());
        }
    }

    private static function seedInitialData(PDO $pdo): void
    {
        if (self::hasData($pdo, 'shops')) {
            return;
        }

        // Магазины
        $shops = [
            ['name' => 'Магнит', 'address' => 'г. Москва, ул. Юбилейная д.13'],
            ['name' => 'Пятёрочка', 'address' => 'г. Москва, ул. Свободы д.78']
        ];

        foreach ($shops as $shop) {
            $stmt = $pdo->prepare("INSERT INTO shops (name, address) VALUES (:name, :address)");
            $stmt->execute($shop);
        }

        // Клиенты
        $clients = [
            ['name' => 'Иван', 'surname' => 'Иванов', 'phone' => '+79001234567'],
            ['name' => 'Петр', 'surname' => 'Петров', 'phone' => '+79007654321']
        ];

        foreach ($clients as $client) {
            $stmt = $pdo->prepare("INSERT INTO clients (name, surname, phone) VALUES (:name, :surname, :phone)");
            $stmt->execute($client);
        }
    }

    private static function hasData(PDO $pdo, string $table): bool
    {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM {$table}");
        $stmt->execute();
        return (int)$stmt->fetchColumn() > 0;
    }
}