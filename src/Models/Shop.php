<?php
declare(strict_types=1);

namespace Models;

use PDO;

class Shop extends BaseModel
{
    protected function initTable(): void
    {
        $this->table = 'shops';
    }

    public function findWithProducts(int $id): array
    {
        $sql = "SELECT s.*, p.id as product_id, p.name as product_name, p.price 
                FROM shops s 
                LEFT JOIN products p ON s.id = p.shop_id 
                WHERE s.id = :id";
        
        return $this->executeQuery($sql, ['id' => $id]);
    }
}