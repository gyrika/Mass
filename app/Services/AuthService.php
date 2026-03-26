<?php

namespace App\Services;

use App\Core\Database;
use App\Core\Session;
use App\Models\LoginHistory;
use App\Models\User;

class AuthService
{
    public function attempt(string $identifier, string $password, string $ip, string $userAgent): bool
    {
        $user = (new User())->findByUsernameOrEmail($identifier);
        $loginHistory = new LoginHistory();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            $loginHistory->record($user['id'] ?? null, $identifier, 'failed', $ip, $userAgent);
            return false;
        }

        Session::regenerate();
        Session::put('auth_user_id', (int) $user['id']);
        Session::put('auth_permissions', PermissionService::forUser((int) $user['id']));

        $loginHistory->record((int) $user['id'], $identifier, 'success', $ip, $userAgent);

        Database::connection()
            ->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id')
            ->execute(['id' => $user['id']]);

        AuditService::log(
            (int) $user['id'],
            'login.success',
            'user',
            (int) $user['id'],
            'User logged in successfully.',
            $ip,
            $userAgent
        );

        return true;
    }

    public function logout(string $ip, string $userAgent): void
    {
        $user = self::user();

        if ($user) {
            AuditService::log(
                (int) $user['id'],
                'logout',
                'user',
                (int) $user['id'],
                'User logged out.',
                $ip,
                $userAgent
            );
        }

        Session::destroy();
    }

    public static function user(): ?array
    {
        $userId = Session::get('auth_user_id');
        if (! $userId) {
            return null;
        }

        return (new User())->find((int) $userId);
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }
}
