<?php

namespace App\Services;

use App\Core\Database;
use App\Models\UserPermission;

class PermissionService
{
    public static function forUser(int $userId): array
    {
        $statement = Database::connection()->prepare('
            SELECT p.code
            FROM users u
            INNER JOIN role_permissions rp ON rp.role_id = u.role_id
            INNER JOIN permissions p ON p.id = rp.permission_id
            WHERE u.id = :user_id
        ');
        $statement->execute(['user_id' => $userId]);

        $permissions = array_fill_keys(array_column($statement->fetchAll(), 'code'), true);
        $overrides = (new UserPermission())->overridesForUser($userId);

        foreach ($overrides as $override) {
            if ($override['effect'] === 'allow') {
                $permissions[$override['code']] = true;
            } else {
                unset($permissions[$override['code']]);
            }
        }

        return array_keys($permissions);
    }

    public static function has(string $permission): bool
    {
        $permissions = $_SESSION['auth_permissions'] ?? [];
        return in_array($permission, $permissions, true);
    }
}
