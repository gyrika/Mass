<?php

namespace App\Models;

class Permission extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM permissions ORDER BY module ASC, code ASC')->fetchAll();
    }
}
