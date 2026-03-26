<?php

namespace App\Services;

class AuthorizationService
{
    public static function hasRole(string|array $roles): bool
    {
        $roles = (array) $roles;
        $user = AuthService::user();

        if (! $user) {
            return false;
        }

        return in_array($user['role_code'] ?? '', $roles, true);
    }

    public static function can(string $permission): bool
    {
        return PermissionService::has($permission);
    }

    public static function requirePermission(string $permission, string $entityType = 'system', ?int $entityId = null): void
    {
        if (self::can($permission)) {
            return;
        }

        $user = AuthService::user();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255);

        AuditService::log(
            $user['id'] ?? null,
            'permission.denied',
            $entityType,
            $entityId,
            'Permission denied for ' . $permission,
            $ip,
            $userAgent,
            null,
            ['required_permission' => $permission]
        );

        http_response_code(403);
        \App\Core\View::render('errors/403', ['title' => 'Access Denied']);
        exit;
    }

    public static function auditAllowedAction(string $action, string $permission, string $entityType, ?int $entityId, string $description): void
    {
        $user = AuthService::user();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $userAgent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255);

        AuditService::log(
            $user['id'] ?? null,
            $action,
            $entityType,
            $entityId,
            $description,
            $ip,
            $userAgent,
            null,
            ['permission' => $permission]
        );
    }
}
