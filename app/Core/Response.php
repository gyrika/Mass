<?php

namespace App\Core;

class Response
{
    public static function redirect(string $path): void
    {
        header('Location: ' . rtrim(config('app.url'), '/') . $path);
        exit;
    }
}
