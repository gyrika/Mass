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

    public function billPreview(?int $productId, float $quantity, float $discount = 0): array
    {
        if (! $productId || $quantity <= 0) {
            return ['subtotal' => 0, 'discount' => 0, 'total' => 0];
        }

        $product = (new Product())->find($productId);
        if (! $product) {
            return ['subtotal' => 0, 'discount' => 0, 'total' => 0];
        }

        $subtotal = round((float) $product['selling_price'] * $quantity, 2);
        $discount = max(0, min($discount, $subtotal));

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $subtotal - $discount,
        ];
    }
}
