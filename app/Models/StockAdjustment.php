<?php

namespace App\Models;

class StockAdjustment extends BaseModel
{
    public function recent(int $limit = 30): array
    {
        $statement = $this->db->prepare('
            SELECT sa.*, p.name AS product_name, p.sku, u.full_name AS created_by_name, approver.full_name AS approved_by_name
            FROM stock_adjustments sa
            INNER JOIN products p ON p.id = sa.product_id
            INNER JOIN users u ON u.id = sa.created_by
            LEFT JOIN users approver ON approver.id = sa.approved_by
            ORDER BY sa.created_at DESC, sa.id DESC
            LIMIT :limit
        ');
        $statement->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('
            INSERT INTO stock_adjustments (product_id, adjustment_type, quantity, reason, approved_by, created_by, reference_note)
            VALUES (:product_id, :adjustment_type, :quantity, :reason, :approved_by, :created_by, :reference_note)
        ');
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }
}
