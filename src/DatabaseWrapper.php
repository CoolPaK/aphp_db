<?php
declare(strict_types=1);

interface DatabaseWrapper
{
    /**
     * Вставляет новую запись в таблицу
     * @param array $tableColumns Названия колонок
     * @param array $values Значения для вставки
     * @return array Вставленная запись
     */
    public function insert(array $tableColumns, array $values): array;

    /**
     * Обновляет запись по ID
     * @param int $id ID записи
     * @param array $values Новые значения
     * @return array Обновленная запись
     */
    public function update(int $id, array $values): array;

    /**
     * Находит запись по ID
     * @param int $id ID записи
     * @return array Найденная запись или пустой массив
     */
    public function find(int $id): array;

    /**
     * Удаляет запись по ID
     * @param int $id ID записи
     * @return bool Успешность операции
     */
    public function delete(int $id): bool;
}