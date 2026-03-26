<?php

namespace App\Middleware;

use App\Core\Request;
use App\Services\AuthorizationService;

class PermissionMiddleware
{
    public static function require(string $permission): callable
    {
        return function (Request $request) use ($permission): void {
            AuthorizationService::requirePermission($permission, 'route_access');
        };
    }
}
