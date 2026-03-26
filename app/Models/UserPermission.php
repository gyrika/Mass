<?php

namespace App\Models;

class UserPermission extends BaseModel
{
    public function overridesForUser(int $userId): array
    {
        $statement = $this->db->prepare('
            SELECT p.code, up.effect
            FROM user_permissions up
            INNER JOIN permissions p ON p.id = up.permission_id
            WHERE up.user_id = :user_id
        ');
        $statement->execute(['user_id' => $userId]);

        return $statement->fetchAll();
    }
}
