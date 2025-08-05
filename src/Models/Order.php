<?php
declare(strict_types=1);

namespace Models;

class Order extends BaseModel
{
    protected function initTable(): void
    {
        $this->table = 'orders';
    }

    public function createOrder(int $shopId, int $clientId, array $products): array
    {
        try {
            $this->connection->beginTransaction();

            // Создаем заказ
            $orderId = $this->insert([
                'shop_id' => $shopId,
                'client_id' => $clientId,
                'status' => 'new'
            ])['id'];

            // Добавляем товары в заказ
            $orderProductModel = new OrderProduct($this->connection);
            foreach ($products as $product) {
                $orderProductModel->insert([
                    'order_id' => $orderId,
                    'product_id' => $product['id'],
                    'shop_id' => $shopId,
                    'quantity' => $product['quantity'],
                    'price_at_order' => $product['price']
                ]);
            }

            $this->connection->commit();
            return $this->find($orderId);
        } catch (\Exception $e) {
            $this->connection->rollBack();
            throw $e;
        }
    }
}