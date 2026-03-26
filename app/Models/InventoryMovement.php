<?php

namespace App\Models;

class InventoryMovement extends BaseModel
{
    public function recent(int $limit = 30): array
    {
        $statement = $this->db->prepare('
            SELECT im.*, p.name AS product_name, p.sku, u.full_name AS created_by_name
            FROM inventory_movements im
            INNER JOIN products p ON p.id = im.product_id
            LEFT JOIN users u ON u.id = im.created_by
            ORDER BY im.created_at DESC, im.id DESC
            LIMIT :limit
        ');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('
            INSERT INTO inventory_movements (product_id, reference_type, reference_id, movement_type, quantity, balance_after, notes, created_by)
            VALUES (:product_id, :reference_type, :reference_id, :movement_type, :quantity, :balance_after, :notes, :created_by)
        ');
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }
}
