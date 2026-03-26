<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\DashboardService;

class DashboardController extends Controller
{
    public function index(Request $request): void
    {
        $dashboard = new DashboardService();

        $this->view('dashboard/index', [
            'title' => 'Admin Dashboard',
            'authUser' => AuthService::user(),
            'stats' => $dashboard->summaryStats(),
            'salesToday' => $dashboard->salesToday(),
            'lowStockItems' => $dashboard->lowStockItems(),
            'recentLogins' => $dashboard->recentLogins(),
            'recentAudits' => $dashboard->recentAudits(),
            'activeMenu' => 'dashboard',
        ]);
    }
}
