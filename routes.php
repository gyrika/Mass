<?php

use App\Controllers\AuthController;
use App\Controllers\AccessController;
use App\Controllers\DashboardController;
use App\Controllers\PosController;
use App\Core\Router;
use App\Middleware\AuthMiddleware;
use App\Middleware\GuestMiddleware;
use App\Middleware\PermissionMiddleware;

$router = new Router();

$router->get('/', [DashboardController::class, 'index'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('dashboard.view'),
]);

$router->get('/login', [AuthController::class, 'showLogin'], [
    [GuestMiddleware::class, 'handle'],
]);

$router->post('/login', [AuthController::class, 'login'], [
    [GuestMiddleware::class, 'handle'],
]);

$router->post('/logout', [AuthController::class, 'logout'], [
    [AuthMiddleware::class, 'handle'],
]);

$router->get('/dashboard', [DashboardController::class, 'index'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('dashboard.view'),
]);

$router->get('/pos', [PosController::class, 'index'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('sales.create'),
]);

$router->get('/analytics', [AccessController::class, 'analytics'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('analytics.view'),
]);

$router->get('/admin/users', [AccessController::class, 'users'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('users.manage'),
]);

$router->get('/customers/export', [AccessController::class, 'customerExport'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('customers.export'),
]);

$router->post('/actions/sales/create', [AccessController::class, 'createSale'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('sales.create'),
]);

$router->post('/actions/sales/void', [AccessController::class, 'voidSale'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('sales.void'),
]);

$router->post('/actions/products/edit', [AccessController::class, 'editProduct'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('products.edit'),
]);

$router->post('/actions/inventory/adjust', [AccessController::class, 'stockAdjustment'], [
    [AuthMiddleware::class, 'handle'],
    PermissionMiddleware::require('inventory.adjust'),
]);

return $router;
