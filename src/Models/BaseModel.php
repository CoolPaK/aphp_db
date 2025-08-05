<?php
declare(strict_types=1);

namespace Models;

use PDO;
use PDOException;

abstract class BaseModel
{
    protected PDO $connection;
    protected string $table;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
        $this->initTable();
    }

    abstract protected function initTable(): void;

    public function insert(array $data): array
    {
        try {
            $columns = array_keys($data);
            $columnsStr = implode(', ', $columns);
            $placeholders = ':' . implode(', :', $columns);
            
            $sql = "INSERT INTO {$this->table} ($columnsStr) VALUES ($placeholders)";
            $stmt = $this->connection->prepare($sql);
            $stmt->execute($data);
            
            $lastId = $this->connection->lastInsertId();
            return $this->find((int)$lastId);
        } catch (PDOException $e) {
            throw new \RuntimeException("Insert failed: " . $e->getMessage());
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            $setParts = [];
            foreach ($data as $key => $value) {
                $setParts[] = "$key = :$key";
            }
            
            $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts) . " WHERE id = :id";
            $stmt = $this->connection->prepare($sql);
            $data['id'] = $id;
            $stmt->execute($data);
            
            return $this->find($id);
        } catch (PDOException $e) {
            throw new \RuntimeException("Update failed: " . $e->getMessage());
        }
    }

    public function find(int $id): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        
        return $result ?: [];
    }

    public function findAll(): array
    {
        $stmt = $this->connection->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll() ?: [];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    protected function executeQuery(string $sql, array $params = []): array
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}