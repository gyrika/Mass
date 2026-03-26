<?php

use App\Services\AuthorizationService;

function base_path(string $path = ''): string
{
    $base = __DIR__ . '/../../';
    return $path ? $base . ltrim($path, '/') : $base;
}

function config_path(string $path = ''): string
{
    return base_path('config/' . ltrim($path, '/'));
}

function storage_path(string $path = ''): string
{
    return base_path('storage/' . ltrim($path, '/'));
}

function view_path(string $path = ''): string
{
    return base_path('views/' . ltrim($path, '/'));
}

function env(string $key, mixed $default = null): mixed
{
    return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
}

function config(string $key, mixed $default = null): mixed
{
    static $config = [];

    [$file, $nested] = array_pad(explode('.', $key, 2), 2, null);

    if (! array_key_exists($file, $config)) {
        $path = config_path($file . '.php');
        $config[$file] = file_exists($path) ? require $path : [];
    }

    if ($nested === null) {
        return $config[$file] ?? $default;
    }

    $value = $config[$file];
    foreach (explode('.', $nested) as $segment) {
        if (! is_array($value) || ! array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function asset(string $path): string
{
    return rtrim(config('app.url'), '/') . '/assets/' . ltrim($path, '/');
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function old(string $key, mixed $default = ''): mixed
{
    return $_SESSION['_old'][$key] ?? $default;
}

function flash(string $key, mixed $value): void
{
    $_SESSION['_flash'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    return $_SESSION['_flash'][$key] ?? $default;
}

function url(string $path = ''): string
{
    return rtrim(config('app.url'), '/') . '/' . ltrim($path, '/');
}

function hasRole(string|array $roles): bool
{
    return AuthorizationService::hasRole($roles);
}

function can(string $permission): bool
{
    return AuthorizationService::can($permission);
}

function requirePermission(string $permission, string $entityType = 'system', ?int $entityId = null): void
{
    AuthorizationService::requirePermission($permission, $entityType, $entityId);
}
