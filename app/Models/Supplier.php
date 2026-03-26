<?php

namespace App\Models;

class Supplier extends BaseModel
{
    public function allActive(): array
    {
        return $this->db->query('SELECT * FROM suppliers WHERE deleted_at IS NULL AND is_active = 1 ORDER BY name ASC')->fetchAll();
    }

    public function all(): array
    {
        return $this->db->query('SELECT * FROM suppliers WHERE deleted_at IS NULL ORDER BY name ASC')->fetchAll();
    }

    public function create(array $data): int
    {
        $statement = $this->db->prepare('
            INSERT INTO suppliers (name, contact_person, phone, email, address, notes, is_active, created_by, updated_by)
            VALUES (:name, :contact_person, :phone, :email, :address, :notes, 1, :created_by, :updated_by)
        ');
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }
}
