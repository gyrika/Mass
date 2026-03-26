<?php

namespace App\Models;

class PaymentMethod extends BaseModel
{
    public function active(): array
    {
        return $this->db->query('SELECT id, name, code FROM payment_methods WHERE is_active = 1 ORDER BY name ASC')->fetchAll();
    }
}
