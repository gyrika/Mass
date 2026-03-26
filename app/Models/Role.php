<?php

namespace App\Models;

class Role extends BaseModel
{
    public function all(): array
    {
        return $this->db->query('SELECT * FROM roles ORDER BY sort_order ASC, id ASC')->fetchAll();
    }

    public function permissionMatrix(): array
    {
        $sql = 'SELECT r.id AS role_id, r.name AS role_name, p.code AS permission_code
                FROM roles r
                LEFT JOIN role_permissions rp ON rp.role_id = r.id
                LEFT JOIN permissions p ON p.id = rp.permission_id
                ORDER BY r.sort_order ASC, p.code ASC';

        $rows = $this->db->query($sql)->fetchAll();
        $matrix = [];

        foreach ($rows as $row) {
            $roleId = (int) $row['role_id'];
            if (! isset($matrix[$roleId])) {
                $matrix[$roleId] = [
                    'role_name' => $row['role_name'],
                    'permissions' => [],
                ];
            }

            if (! empty($row['permission_code'])) {
                $matrix[$roleId]['permissions'][] = $row['permission_code'];
            }
        }

        return $matrix;
    }
}
