<?php
declare(strict_types=1);

namespace Models;

use PDO;

class Product extends BaseModel
{
    protected function initTable(): void
    {
        $this->table = 'products';
    }

    public function findByShop(int $shopId): array
    {
        return $this->executeQuery(
            "SELECT * FROM products WHERE shop_id = :shop_id",
            ['shop_id' => $shopId]
        );
    }
}