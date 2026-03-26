<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Request;
use App\Services\AuthService;
use App\Services\InventoryService;
use App\Services\PosService;
use InvalidArgumentException;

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

    public function complete(Request $request): void
    {
        if (! Csrf::verify($request->input('_token'))) {
            flash('error', 'Security token mismatch.');
            $this->redirect('/pos');
        }

        try {
            $saleId = (new InventoryService())->completeSale($request->all(), (int) AuthService::user()['id']);
            flash('success', 'Sale completed successfully. Sale ID: ' . $saleId);
        } catch (InvalidArgumentException $exception) {
            flash('error', $exception->getMessage());
        }

        $this->redirect('/pos');
    }
}
