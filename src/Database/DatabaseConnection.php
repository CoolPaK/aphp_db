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
        if (!extension_loaded('pdo_sqlite')) {
            throw new \RuntimeException('PDO SQLite extension is not loaded');
        }

        if (!file_exists(dirname(self::$dbPath))) {
            mkdir(dirname(self::$dbPath), 0755, true);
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
}