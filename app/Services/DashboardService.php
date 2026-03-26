<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\LoginHistory;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

class DashboardService
{
    public function summaryStats(): array
    {
        $users = new User();
        $salesToday = (new Sale())->salesToday();
        $lowStockCount = count((new Product())->lowStock());
        $inventorySummary = (new Product())->countsSummary();

        return [
            'user_count' => $users->countAll(),
            'active_user_count' => $users->countActive(),
            'todays_bill_count' => (int) ($salesToday['bill_count'] ?? 0),
            'todays_sales_total' => (float) ($salesToday['total_sales'] ?? 0),
            'low_stock_count' => $lowStockCount,
            'inventory_units' => (float) ($inventorySummary['stock_units'] ?? 0),
        ];
    }

    public function salesToday(): array
    {
        return (new Sale())->salesToday();
    }

    public function lowStockItems(): array
    {
        return (new Product())->lowStock();
    }

    public function recentLogins(): array
    {
        return (new LoginHistory())->recent(8);
    }

    public function recentAudits(): array
    {
        return (new AuditLog())->recent(8);
    }
}
