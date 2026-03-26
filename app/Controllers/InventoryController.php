<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\AuthorizationService;
use App\Services\InventoryService;
use InvalidArgumentException;

class InventoryController extends Controller
{
    public function index(Request $request): void
    {
        AuthorizationService::requirePermission('inventory.view', 'inventory_dashboard');
        $inventory = (new InventoryService())->dashboard();

        $this->view('inventory/index', [
            'title' => 'Inventory',
            'authUser' => AuthService::user(),
            'activeMenu' => 'inventory',
            'summary' => $inventory['summary'],
            'lowStockItems' => $inventory['lowStock'],
            'movements' => $inventory['movements'],
            'adjustments' => $inventory['adjustments'],
            'products' => $inventory['products'],
            'categories' => $inventory['categories'],
            'suppliers' => $inventory['suppliers'],
            'reports' => $this->sampleReports($inventory['products'], $inventory['movements']),
        ]);
    }

    public function storeProduct(Request $request): void
    {
        AuthorizationService::requirePermission('products.edit', 'product');
        $this->verifyToken($request, '/inventory');

        try {
            $productId = (new InventoryService())->saveProduct($request->all(), (int) AuthService::user()['id']);
            flash('success', 'Product saved successfully. Product ID: ' . $productId);
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/inventory');
    }

    public function storeCategory(Request $request): void
    {
        AuthorizationService::requirePermission('categories.manage', 'category');
        $this->verifyToken($request, '/inventory');

        try {
            $categoryId = (new InventoryService())->createCategory($request->all());
            AuthorizationService::auditAllowedAction('categories.manage', 'categories.manage', 'category', $categoryId, 'Created product category.');
            flash('success', 'Category created successfully.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/inventory');
    }

    public function storeSupplier(Request $request): void
    {
        AuthorizationService::requirePermission('suppliers.manage', 'supplier');
        $this->verifyToken($request, '/inventory');

        try {
            $supplierId = (new InventoryService())->createSupplier($request->all(), (int) AuthService::user()['id']);
            AuthorizationService::auditAllowedAction('suppliers.manage', 'suppliers.manage', 'supplier', $supplierId, 'Created supplier.');
            flash('success', 'Supplier created successfully.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/inventory');
    }

    public function stockIn(Request $request): void
    {
        AuthorizationService::requirePermission('inventory.stock_in', 'stock_in');
        $this->verifyToken($request, '/inventory');

        try {
            (new InventoryService())->stockIn($request->all(), (int) AuthService::user()['id']);
            flash('success', 'Stock-in recorded successfully.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/inventory');
    }

    public function adjust(Request $request): void
    {
        AuthorizationService::requirePermission('inventory.adjust', 'stock_adjustment');
        $this->verifyToken($request, '/inventory');

        try {
            (new InventoryService())->adjustStock($request->all(), (int) AuthService::user()['id']);
            flash('success', 'Stock adjustment recorded successfully.');
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/inventory');
    }

    private function verifyToken(Request $request, string $fallback): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect($fallback);
        }
    }

    private function sampleReports(array $products, array $movements): array
    {
        $highestValue = null;
        foreach ($products as $product) {
            $value = (float) $product['stock_quantity'] * (float) $product['cost_price'];
            if ($highestValue === null || $value > $highestValue['value']) {
                $highestValue = [
                    'name' => $product['name'],
                    'sku' => $product['sku'],
                    'value' => $value,
                ];
            }
        }

        return [
            'highest_stock_value' => $highestValue,
            'latest_movement_count' => count($movements),
        ];
    }
}
