<?php
declare(strict_types=1);

namespace Models;

use PDO;
use PDOException;

abstract class BaseModel implements \DatabaseWrapper
{
    protected PDO $connection;
    protected string $table;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
        $this->initTable();
    }

    abstract protected function initTable(): void;

    public function insert(array $tableColumns, array $values): array
    {
        if (count($tableColumns) !== count($values)) {
            throw new \InvalidArgumentException('Columns and values count must match');
        }

        $columnsStr = implode(', ', $tableColumns);
        $placeholders = ':' . implode(', :', $tableColumns);

        $sql = "INSERT INTO {$this->table} ($columnsStr) VALUES ($placeholders)";
        $stmt = $this->connection->prepare($sql);

        try {
            $stmt->execute(array_combine($tableColumns, $values));
            $lastId = (int)$this->connection->lastInsertId();
            return $this->find($lastId);
        } catch (PDOException $e) {
            throw new \RuntimeException("Insert failed: " . $e->getMessage());
        }
    }

    public function update(int $id, array $values): array
    {
        if (empty($values)) {
            throw new \InvalidArgumentException('Values cannot be empty');
        }

        $setParts = [];
        foreach (array_keys($values) as $column) {
            $setParts[] = "$column = :$column";
        }

        $sql = "UPDATE {$this->table} SET " . implode(', ', $setParts) . " WHERE id = :id";
        $stmt = $this->connection->prepare($sql);

        try {
            $stmt->execute(array_merge($values, ['id' => $id]));
            return $this->find($id);
        } catch (PDOException $e) {
            throw new \RuntimeException("Update failed: " . $e->getMessage());
        }
    }

    public function find(int $id): array
    {
        $stmt = $this->connection->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: [];
    }

    public function delete(int $id): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Дополнительный метод (не из интерфейса)
    public function findAll(): array
    {
        $stmt = $this->connection->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }
}