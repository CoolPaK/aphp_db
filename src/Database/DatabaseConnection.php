<?php
declare(strict_types=1);

namespace Database;

use PDO;
use PDOException;

class DatabaseConnection
{
    private PDO $connection;
    private static string $dbPath = __DIR__ . '/../../var/db/apph_db.sqlite';

    public function __construct()
    {
        // Проверяем наличие директории для БД
        if (!file_exists(dirname(self::$dbPath))) {
            mkdir(dirname(self::$dbPath), 0755, true);
        }

        // Проверяем драйвер SQLite
        if (!in_array('sqlite', PDO::getAvailableDrivers())) {
            throw new \RuntimeException('PDO_SQLITE driver is not available');
        }

        try {
            $this->connection = new PDO('sqlite:' . self::$dbPath);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->exec('PRAGMA foreign_keys = ON');
        } catch (PDOException $e) {
            throw new \RuntimeException("Database connection failed: " . $e->getMessage());
        }
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    public static function getDbPath(): string
    {
        return self::$dbPath;
    }
}