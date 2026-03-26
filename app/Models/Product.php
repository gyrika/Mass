<?php

namespace App\Models;

class Product extends BaseModel
{
    public function allDetailed(): array
    {
        $sql = 'SELECT p.*, c.name AS category_name, s.name AS supplier_name
                FROM products p
                LEFT JOIN product_categories c ON c.id = p.category_id
                LEFT JOIN suppliers s ON s.id = p.supplier_id
                WHERE p.deleted_at IS NULL
                ORDER BY p.name ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function activeForPos(): array
    {
        $sql = 'SELECT id, name, sku, selling_price, stock_quantity, unit
                FROM products
                WHERE is_active = 1 AND deleted_at IS NULL
                ORDER BY name ASC';

        return $this->db->query($sql)->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM products WHERE id = :id AND deleted_at IS NULL LIMIT 1');
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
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

    public function countsSummary(): array
    {
        $statement = $this->db->query('
            SELECT
                COUNT(*) AS total_products,
                SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) AS active_products,
                SUM(CASE WHEN stock_quantity <= reorder_level THEN 1 ELSE 0 END) AS low_stock_products,
                COALESCE(SUM(stock_quantity), 0) AS stock_units
            FROM products
            WHERE deleted_at IS NULL
        ');

        return $statement->fetch() ?: [];
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('
            INSERT INTO products (category_id, supplier_id, name, sku, unit, cost_price, selling_price, stock_quantity, reorder_level, allow_negative_stock, is_active, created_by, updated_by)
            VALUES (:category_id, :supplier_id, :name, :sku, :unit, :cost_price, :selling_price, :stock_quantity, :reorder_level, :allow_negative_stock, :is_active, :created_by, :updated_by)
        ');
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updateProduct(int $id, array $data): void
    {
        $data['id'] = $id;
        $statement = $this->db->prepare('
            UPDATE products
            SET category_id = :category_id,
                supplier_id = :supplier_id,
                name = :name,
                sku = :sku,
                unit = :unit,
                cost_price = :cost_price,
                selling_price = :selling_price,
                reorder_level = :reorder_level,
                allow_negative_stock = :allow_negative_stock,
                is_active = :is_active,
                updated_by = :updated_by,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ');
        $statement->execute($data);
    }

    public function updateStock(int $id, float $stockQuantity, int $updatedBy): void
    {
        $statement = $this->db->prepare('
            UPDATE products
            SET stock_quantity = :stock_quantity, updated_by = :updated_by, updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ');
        $statement->execute([
            'id' => $id,
            'stock_quantity' => $stockQuantity,
            'updated_by' => $updatedBy,
        ]);
    }

    public function existsBySku(string $sku, ?int $ignoreId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM products WHERE sku = :sku AND deleted_at IS NULL';
        $params = ['sku' => $sku];

        if ($ignoreId !== null) {
            $sql .= ' AND id != :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql);
        $statement->execute($params);

        return (int) $statement->fetchColumn() > 0;
    }
}
