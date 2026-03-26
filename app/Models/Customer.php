<?php

namespace App\Models;

class Customer extends BaseModel
{
    public function recent(int $limit = 10): array
    {
        $statement = $this->db->prepare('
            SELECT id, full_name, phone, lifetime_spending
            FROM customers
            WHERE deleted_at IS NULL AND is_active = 1
            ORDER BY id DESC
            LIMIT :limit
        ');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }
}
