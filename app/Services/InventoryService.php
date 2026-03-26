<?php

namespace App\Services;

use App\Core\Database;
use App\Models\Category;
use App\Models\InventoryMovement;
use App\Models\Product;
use App\Models\StockAdjustment;
use App\Models\Supplier;
use InvalidArgumentException;

class InventoryService
{
    public function dashboard(): array
    {
        $productModel = new Product();
        $summary = $productModel->countsSummary();
        $lowStock = $productModel->lowStock();
        $movements = (new InventoryMovement())->recent(12);
        $adjustments = (new StockAdjustment())->recent(12);

        return [
            'summary' => $summary,
            'lowStock' => $lowStock,
            'movements' => $movements,
            'adjustments' => $adjustments,
            'products' => $productModel->allDetailed(),
            'categories' => (new Category())->all(),
            'suppliers' => (new Supplier())->all(),
        ];
    }

    public function createCategory(array $input): int
    {
        $name = trim((string) ($input['name'] ?? ''));
        $description = trim((string) ($input['description'] ?? '')) ?: null;

        if ($name === '') {
            throw new InvalidArgumentException('Category name is required.');
        }

        return (new Category())->create($name, $description);
    }

    public function createSupplier(array $input, int $userId): int
    {
        $name = trim((string) ($input['name'] ?? ''));

        if ($name === '') {
            throw new InvalidArgumentException('Supplier name is required.');
        }

        return (new Supplier())->create([
            'name' => $name,
            'contact_person' => trim((string) ($input['contact_person'] ?? '')) ?: null,
            'phone' => trim((string) ($input['phone'] ?? '')) ?: null,
            'email' => trim((string) ($input['email'] ?? '')) ?: null,
            'address' => trim((string) ($input['address'] ?? '')) ?: null,
            'notes' => trim((string) ($input['notes'] ?? '')) ?: null,
            'created_by' => $userId,
            'updated_by' => $userId,
        ]);
    }

    public function saveProduct(array $input, int $userId, ?int $productId = null): int
    {
        $name = trim((string) ($input['name'] ?? ''));
        $sku = strtoupper(trim((string) ($input['sku'] ?? '')));
        $unit = trim((string) ($input['unit'] ?? 'unit'));
        $categoryId = (int) ($input['category_id'] ?? 0);
        $supplierId = (int) ($input['supplier_id'] ?? 0);
        $costPrice = (float) ($input['cost_price'] ?? 0);
        $sellingPrice = (float) ($input['selling_price'] ?? 0);
        $reorderLevel = (float) ($input['reorder_level'] ?? 0);
        $openingStock = (float) ($input['stock_quantity'] ?? 0);
        $allowNegativeStock = (($input['allow_negative_stock'] ?? '0') === '1') ? 1 : 0;
        $isActive = (($input['is_active'] ?? '1') === '1') ? 1 : 0;

        if ($name === '' || $sku === '') {
            throw new InvalidArgumentException('Product name and SKU are required.');
        }
        if ($sellingPrice < 0 || $costPrice < 0 || $reorderLevel < 0 || $openingStock < 0) {
            throw new InvalidArgumentException('Product numeric fields cannot be negative.');
        }
        if ($sellingPrice < $costPrice) {
            throw new InvalidArgumentException('Selling price should not be lower than cost price.');
        }

        $productModel = new Product();
        if ($productModel->existsBySku($sku, $productId)) {
            throw new InvalidArgumentException('SKU already exists.');
        }

        if ($productId === null) {
            $productId = $productModel->create([
                'category_id' => $categoryId ?: null,
                'supplier_id' => $supplierId ?: null,
                'name' => $name,
                'sku' => $sku,
                'unit' => $unit,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'stock_quantity' => $openingStock,
                'reorder_level' => $reorderLevel,
                'allow_negative_stock' => $allowNegativeStock,
                'is_active' => $isActive,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            AuditService::log($userId, 'products.create', 'product', $productId, 'Created product record.', $_SERVER['REMOTE_ADDR'] ?? 'unknown', substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255), null, ['sku' => $sku]);

            if ($openingStock > 0) {
                $adjustmentId = (new StockAdjustment())->create([
                    'product_id' => $productId,
                    'adjustment_type' => 'stock_in',
                    'quantity' => $openingStock,
                    'reason' => 'Opening stock',
                    'approved_by' => $userId,
                    'created_by' => $userId,
                    'reference_note' => 'Initial setup',
                ]);

                (new InventoryMovement())->create([
                    'product_id' => $productId,
                    'reference_type' => 'stock_adjustment',
                    'reference_id' => $adjustmentId,
                    'movement_type' => 'in',
                    'quantity' => $openingStock,
                    'balance_after' => $openingStock,
                    'notes' => 'Opening stock',
                    'created_by' => $userId,
                ]);
            }

            return $productId;
        }

        $before = $productModel->find($productId);
        if (! $before) {
            throw new InvalidArgumentException('Product not found.');
        }

        $productModel->updateProduct($productId, [
            'category_id' => $categoryId ?: null,
            'supplier_id' => $supplierId ?: null,
            'name' => $name,
            'sku' => $sku,
            'unit' => $unit,
            'cost_price' => $costPrice,
            'selling_price' => $sellingPrice,
            'reorder_level' => $reorderLevel,
            'allow_negative_stock' => $allowNegativeStock,
            'is_active' => $isActive,
            'updated_by' => $userId,
        ]);

        AuditService::log($userId, 'products.edit', 'product', $productId, 'Updated product record.', $_SERVER['REMOTE_ADDR'] ?? 'unknown', substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255), $before, ['sku' => $sku, 'reorder_level' => $reorderLevel]);
        return $productId;
    }

    public function stockIn(array $input, int $userId): int
    {
        return $this->recordStockChange($input, $userId, 'stock_in', 'in');
    }

    public function adjustStock(array $input, int $userId): int
    {
        $type = (string) ($input['adjustment_type'] ?? 'correction');
        $movementType = in_array($type, ['increase', 'stock_in'], true) ? 'in' : 'out';
        return $this->recordStockChange($input, $userId, $type, $movementType);
    }

    public function completeSale(array $input, int $userId): int
    {
        $productId = (int) ($input['product_id'] ?? 0);
        $paymentMethodId = (int) ($input['payment_method_id'] ?? 0);
        $customerId = (int) ($input['customer_id'] ?? 0);
        $quantity = (float) ($input['quantity'] ?? 0);
        $discountAmount = (float) ($input['discount_amount'] ?? 0);

        if ($productId <= 0 || $paymentMethodId <= 0 || $quantity <= 0) {
            throw new InvalidArgumentException('Product, quantity, and payment method are required.');
        }

        $db = Database::connection();
        $db->beginTransaction();

        try {
            $productModel = new Product();
            $product = $productModel->find($productId);

            if (! $product) {
                throw new InvalidArgumentException('Selected product not found.');
            }

            $newStock = (float) $product['stock_quantity'] - $quantity;
            if ($newStock < 0 && (int) $product['allow_negative_stock'] !== 1) {
                throw new InvalidArgumentException('Insufficient stock. Negative stock is disabled for this product.');
            }

            $subtotal = round(((float) $product['selling_price']) * $quantity, 2);
            $discountAmount = max(0, min($discountAmount, $subtotal));
            $total = $subtotal - $discountAmount;

            $billNumber = 'CB-' . date('Ymd-His') . '-' . random_int(100, 999);

            $saleStatement = $db->prepare('
                INSERT INTO sales (bill_number, customer_id, cashier_id, payment_method_id, sale_status, subtotal_amount, discount_amount, total_amount, notes, completed_at, created_by, updated_by)
                VALUES (:bill_number, :customer_id, :cashier_id, :payment_method_id, "completed", :subtotal_amount, :discount_amount, :total_amount, :notes, NOW(), :created_by, :updated_by)
            ');
            $saleStatement->execute([
                'bill_number' => $billNumber,
                'customer_id' => $customerId ?: null,
                'cashier_id' => $userId,
                'payment_method_id' => $paymentMethodId,
                'subtotal_amount' => $subtotal,
                'discount_amount' => $discountAmount,
                'total_amount' => $total,
                'notes' => trim((string) ($input['notes'] ?? '')) ?: 'Quick POS sale',
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $saleId = (int) $db->lastInsertId();

            $itemStatement = $db->prepare('
                INSERT INTO sale_items (sale_id, product_id, item_name, sku, quantity, unit_price, discount_amount, subtotal_amount, total_amount)
                VALUES (:sale_id, :product_id, :item_name, :sku, :quantity, :unit_price, :discount_amount, :subtotal_amount, :total_amount)
            ');
            $itemStatement->execute([
                'sale_id' => $saleId,
                'product_id' => $productId,
                'item_name' => $product['name'],
                'sku' => $product['sku'],
                'quantity' => $quantity,
                'unit_price' => $product['selling_price'],
                'discount_amount' => $discountAmount,
                'subtotal_amount' => $subtotal,
                'total_amount' => $total,
            ]);

            $productModel->updateStock($productId, $newStock, $userId);

            (new InventoryMovement())->create([
                'product_id' => $productId,
                'reference_type' => 'sale',
                'reference_id' => $saleId,
                'movement_type' => 'out',
                'quantity' => $quantity,
                'balance_after' => $newStock,
                'notes' => 'Auto reduction after sale completion',
                'created_by' => $userId,
            ]);

            AuditService::log($userId, 'sales.create', 'sale', $saleId, 'Completed sale and auto-reduced stock.', $_SERVER['REMOTE_ADDR'] ?? 'unknown', substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255), null, ['bill_number' => $billNumber, 'product_id' => $productId, 'quantity' => $quantity]);

            $db->commit();
            return $saleId;
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }

    private function recordStockChange(array $input, int $userId, string $adjustmentType, string $movementType): int
    {
        $productId = (int) ($input['product_id'] ?? 0);
        $quantity = (float) ($input['quantity'] ?? 0);
        $reason = trim((string) ($input['reason'] ?? ''));
        $referenceNote = trim((string) ($input['reference_note'] ?? '')) ?: null;

        if ($productId <= 0 || $quantity <= 0 || $reason === '') {
            throw new InvalidArgumentException('Product, quantity, and reason are required.');
        }

        $db = Database::connection();
        $db->beginTransaction();

        try {
            $productModel = new Product();
            $product = $productModel->find($productId);
            if (! $product) {
                throw new InvalidArgumentException('Product not found.');
            }

            $currentStock = (float) $product['stock_quantity'];
            $newStock = $movementType === 'in' ? $currentStock + $quantity : $currentStock - $quantity;

            if ($newStock < 0 && (int) $product['allow_negative_stock'] !== 1) {
                throw new InvalidArgumentException('Negative stock is not allowed for this product.');
            }

            $adjustmentId = (new StockAdjustment())->create([
                'product_id' => $productId,
                'adjustment_type' => $adjustmentType,
                'quantity' => $quantity,
                'reason' => $reason,
                'approved_by' => $userId,
                'created_by' => $userId,
                'reference_note' => $referenceNote,
            ]);

            $productModel->updateStock($productId, $newStock, $userId);

            (new InventoryMovement())->create([
                'product_id' => $productId,
                'reference_type' => 'stock_adjustment',
                'reference_id' => $adjustmentId,
                'movement_type' => $movementType,
                'quantity' => $quantity,
                'balance_after' => $newStock,
                'notes' => $reason,
                'created_by' => $userId,
            ]);

            AuditService::log($userId, 'inventory.' . $adjustmentType, 'stock_adjustment', $adjustmentId, 'Inventory adjustment recorded.', $_SERVER['REMOTE_ADDR'] ?? 'unknown', substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255), ['previous_stock' => $currentStock], ['new_stock' => $newStock, 'reason' => $reason]);

            $db->commit();
            return $adjustmentId;
        } catch (\Throwable $exception) {
            $db->rollBack();
            throw $exception;
        }
    }
}
