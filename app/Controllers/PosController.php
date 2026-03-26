<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\PosService;

class PosController extends Controller
{
    public function index(Request $request): void
    {
        $pos = new PosService();

        $this->view('pos/index', [
            'title' => 'POS',
            'authUser' => AuthService::user(),
            'products' => $pos->activeProducts(),
            'paymentMethods' => $pos->paymentMethods(),
            'customers' => $pos->recentCustomers(),
            'activeMenu' => 'pos',
        ]);
    }
}
