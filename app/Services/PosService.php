<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\PaymentMethod;
use App\Models\Product;

class PosService
{
    public function activeProducts(): array
    {
        return (new Product())->activeForPos();
    }

    public function paymentMethods(): array
    {
        return (new PaymentMethod())->active();
    }

    public function recentCustomers(): array
    {
        return (new Customer())->recent();
    }
}
