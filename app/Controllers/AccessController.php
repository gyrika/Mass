<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\AuthorizationService;

class AccessController extends Controller
{
    public function analytics(Request $request): void
    {
        AuthorizationService::requirePermission('analytics.view', 'analytics_page');

        $this->view('security/analytics', [
            'title' => 'Analytics',
            'authUser' => AuthService::user(),
            'activeMenu' => 'analytics',
        ]);
    }

    public function users(Request $request): void
    {
        AuthorizationService::requirePermission('users.manage', 'user_management');

        $this->view('security/users', [
            'title' => 'User Management',
            'authUser' => AuthService::user(),
            'activeMenu' => 'users',
        ]);
    }

    public function customerExport(Request $request): void
    {
        AuthorizationService::requirePermission('customers.export', 'customer_export');
        AuthorizationService::auditAllowedAction('customers.export', 'customers.export', 'customer_export', null, 'Customer export action accessed.');

        header('Content-Type: text/plain; charset=UTF-8');
        echo "customer_name,phone,lifetime_spending\n";
        echo "Nadeesha Fernando,0711111111,12450.00\n";
        echo "Kasun Silva,0722222222,4120.00\n";
        exit;
    }

    public function createSale(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect('/pos');
        }

        AuthorizationService::requirePermission('sales.create', 'sale');
        AuthorizationService::auditAllowedAction('sales.create', 'sales.create', 'sale', null, 'Create sale action approved.');
        flash('success', 'Create sale action check passed.');
        $this->redirect('/pos');
    }

    public function voidSale(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect('/dashboard');
        }

        AuthorizationService::requirePermission('sales.void', 'sale', 1);
        AuthorizationService::auditAllowedAction('sales.void', 'sales.void', 'sale', 1, 'Void sale action approved.');
        flash('success', 'Void sale action check passed.');
        $this->redirect('/dashboard');
    }

    public function editProduct(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect('/dashboard');
        }

        AuthorizationService::requirePermission('products.edit', 'product', 1);
        AuthorizationService::auditAllowedAction('products.edit', 'products.edit', 'product', 1, 'Edit product action approved.');
        flash('success', 'Edit product action check passed.');
        $this->redirect('/dashboard');
    }

    public function stockAdjustment(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect('/dashboard');
        }

        AuthorizationService::requirePermission('inventory.adjust', 'stock_adjustment', 1);
        AuthorizationService::auditAllowedAction('inventory.adjust', 'inventory.adjust', 'stock_adjustment', 1, 'Stock adjustment action approved.');
        flash('success', 'Stock adjustment action check passed.');
        $this->redirect('/dashboard');
    }
}
