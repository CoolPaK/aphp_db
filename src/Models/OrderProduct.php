<?php
declare(strict_types=1);

namespace Models;

class OrderProduct extends BaseModel
{
    protected function initTable(): void
    {
        $this->table = 'order_products';
    }

    public function findByOrder(int $orderId): array
    {
        return $this->executeQuery(
            "SELECT op.*, p.name as product_name 
             FROM order_products op
             JOIN products p ON op.product_id = p.id
             WHERE op.order_id = :order_id",
            ['order_id' => $orderId]
        );
    }
}