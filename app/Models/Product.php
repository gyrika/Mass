<?php

namespace App\Models;

class Product extends BaseModel
{
    public function activeForPos(): array
    {
        $sql = 'SELECT id, name, sku, selling_price, stock_quantity, unit
                FROM products
                WHERE is_active = 1 AND deleted_at IS NULL
                ORDER BY name ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function lowStock(): array
    {
        $sql = 'SELECT name, sku, stock_quantity, reorder_level
                FROM products
                WHERE is_active = 1
                  AND deleted_at IS NULL
                  AND stock_quantity <= reorder_level
                ORDER BY stock_quantity ASC, name ASC
                LIMIT 10';

        return $this->db->query($sql)->fetchAll();
    }
}
