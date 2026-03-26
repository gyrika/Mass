<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Services\AuthService;

class AuthMiddleware
{
    public static function handle(Request $request): void
    {
        if (! AuthService::check()) {
            flash('error', 'Please sign in to continue.');
            Response::redirect('/login');
        }
    }
}
