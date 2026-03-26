<?php

namespace App\Models;

class Category extends BaseModel
{
    public function allActive(): array
    {
        return $this->db->query('SELECT * FROM product_categories WHERE deleted_at IS NULL AND is_active = 1 ORDER BY name ASC')->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM product_categories WHERE deleted_at IS NULL ORDER BY name ASC')->fetchAll();
    }

    public function create(string $name, ?string $description): int
    {
        $statement = $this->db->prepare('INSERT INTO product_categories (name, description, is_active) VALUES (:name, :description, 1)');
        $statement->execute([
            'name' => $name,
            'description' => $description,
        ]);

        return (int) $this->db->lastInsertId();
    }
}
