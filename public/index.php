<?php

declare(strict_types=1);

require dirname(__DIR__) . '/bootstrap.php';

$router = require dirname(__DIR__) . '/routes.php';
$request = new \App\Core\Request();
$router->dispatch($request);

\App\Core\Session::sweepFlash();
