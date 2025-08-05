<?php
declare(strict_types=1);

namespace Models;

class Client extends BaseModel
{
    protected function initTable(): void
    {
        $this->table = 'clients';
    }

    public function findByPhone(string $phone): array
    {
        return $this->executeQuery(
            "SELECT * FROM clients WHERE phone = :phone LIMIT 1",
            ['phone' => $phone]
        )[0] ?? [];
    }
}