<?php

namespace App\Models;

class Sale extends BaseModel
{
    public function salesToday(): array
    {
        $statement = $this->db->prepare('
            SELECT COUNT(*) AS bill_count, COALESCE(SUM(total_amount), 0) AS total_sales
            FROM sales
            WHERE sale_status = "completed"
              AND DATE(completed_at) = CURRENT_DATE
        ');
        $statement->execute();

        return $statement->fetch() ?: ['bill_count' => 0, 'total_sales' => 0];
    }
}
