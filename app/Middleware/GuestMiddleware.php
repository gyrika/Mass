<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class GuestMiddleware
{
    public static function handle(Request $request): void
    {
        if (AuthService::check()) {
            Response::redirect('/dashboard');
        }
    }
}
