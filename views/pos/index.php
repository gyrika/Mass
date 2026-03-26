<?php use App\Core\Csrf; ?>
<section class="hero-panel">
    <div class="hero-copy">
        <div class="section-kicker">POS Module</div>
        <h1 class="section-title">Fast Billing Shell</h1>
        <p class="section-copy">This starter shell is ready for real sale-line interactions, customer search by phone, and bill completion logic in the next pass.</p>
    </div>
    <div class="hero-aside">
        <div class="hero-stat-label">Cashier View</div>
        <div class="hero-stat-value">Quick Sale</div>
        <div class="hero-stat-note">Optimized for one-item fast billing with inventory validation.</div>
    </div>
</section>

<section class="pos-layout">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Catalog</div>
                <h3>Product Selection</h3>
            </div>
            <span class="status-pill soft"><?= count($products) ?> products</span>
        </div>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom soft-input" type="text" placeholder="Search item by name or SKU">
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <button class="product-tile" type="button">
                    <strong><?= e($product['name']) ?></strong>
                    <span class="mono-pill"><?= e($product['sku']) ?></span>
                    <span class="price-tag">LKR <?= e(number_format((float) $product['selling_price'], 2)) ?></span>
                    <span class="cell-note">Stock: <?= e((string) $product['stock_quantity']) ?> <?= e($product['unit']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Billing</div>
                <h3>Current Bill</h3>
            </div>
            <span class="status-pill ok">Stock protected</span>
        </div>
        <form method="POST" action="<?= e(url('pos/complete')) ?>" class="stack-form">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <div class="form-grid">
                <div>
                    <label><strong>Bill Number</strong></label>
                    <input class="w3-input w3-border w3-round-large soft-input" type="text" value="AUTO-GENERATED" readonly>
                </div>
                <div>
                    <label><strong>Cashier</strong></label>
                    <input class="w3-input w3-border w3-round-large soft-input" type="text" value="<?= e($authUser['full_name'] ?? '') ?>" readonly>
                </div>
                <div>
                    <label><strong>Product</strong></label>
                    <select class="w3-select w3-border w3-round-large soft-input" name="product_id" required>
                        <option value="">Select product</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?= e((string) $product['id']) ?>"><?= e($product['name'] . ' (' . $product['sku'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><strong>Customer</strong></label>
                    <select class="w3-select w3-border w3-round-large soft-input" name="customer_id">
                        <option value="">Walk-in customer</option>
                        <?php foreach ($customers as $customer): ?>
                            <option value="<?= e((string) $customer['id']) ?>"><?= e($customer['phone'] . ' - ' . $customer['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><strong>Payment Method</strong></label>
                    <select class="w3-select w3-border w3-round-large soft-input" name="payment_method_id" required>
                        <?php foreach ($paymentMethods as $method): ?>
                            <option value="<?= e((string) $method['id']) ?>"><?= e($method['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label><strong>Quantity</strong></label>
                    <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.001" min="0.001" name="quantity" value="1" required>
                </div>
                <div>
                    <label><strong>Discount</strong></label>
                    <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.01" min="0" name="discount_amount" value="0">
                </div>
                <div>
                    <label><strong>Notes</strong></label>
                    <input class="w3-input w3-border w3-round-large soft-input" type="text" name="notes" placeholder="Optional note">
                </div>
            </div>

            <div class="info-strip-grid">
                <div class="info-strip">
                    <span>Inventory rule</span>
                    <strong>Auto-reduce stock on completion</strong>
                </div>
                <div class="info-strip">
                    <span>Negative stock</span>
                    <strong>Blocked unless product allows it</strong>
                </div>
            </div>

            <div class="button-row">
                <button class="w3-button neutral-button" type="reset">Clear</button>
                <button class="w3-button action-button" type="submit">Complete Sale</button>
            </div>
        </form>
        <?php if (can('sales.void')): ?>
            <form action="<?= e(url('actions/sales/void')) ?>" method="POST" class="w3-margin-top">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                <button class="w3-button warn-button" type="submit">Void Last Sale Check</button>
            </form>
        <?php endif; ?>
    </div>
</section>
