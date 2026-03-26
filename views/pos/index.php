<?php use App\Core\Csrf; ?>
<section class="hero-panel">
    <div>
        <div class="section-kicker">POS Module</div>
        <h1 class="section-title">Fast Billing Shell</h1>
        <p class="section-copy">This starter shell is ready for real sale-line interactions, customer search by phone, and bill completion logic in the next pass.</p>
    </div>
</section>

<section class="pos-layout">
    <div class="panel-card">
        <h3>Product Selection</h3>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" placeholder="Search item by name or SKU">
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
                <button class="product-tile" type="button">
                    <strong><?= e($product['name']) ?></strong>
                    <span><?= e($product['sku']) ?></span>
                    <span>LKR <?= e(number_format((float) $product['selling_price'], 2)) ?></span>
                    <span>Stock: <?= e((string) $product['stock_quantity']) ?> <?= e($product['unit']) ?></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="panel-card">
        <h3>Current Bill</h3>
        <div class="form-grid">
            <div>
                <label><strong>Bill Number</strong></label>
                <input class="w3-input w3-border w3-round-large" type="text" value="AUTO-GENERATED" readonly>
            </div>
            <div>
                <label><strong>Cashier</strong></label>
                <input class="w3-input w3-border w3-round-large" type="text" value="<?= e($authUser['full_name'] ?? '') ?>" readonly>
            </div>
            <div>
                <label><strong>Customer</strong></label>
                <select class="w3-select w3-border w3-round-large">
                    <option value="">Walk-in customer</option>
                    <?php foreach ($customers as $customer): ?>
                        <option value="<?= e((string) $customer['id']) ?>"><?= e($customer['phone'] . ' - ' . $customer['full_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label><strong>Payment Method</strong></label>
                <select class="w3-select w3-border w3-round-large">
                    <?php foreach ($paymentMethods as $method): ?>
                        <option value="<?= e((string) $method['id']) ?>"><?= e($method['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <table class="w3-table-all w3-margin-top">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Discount</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td colspan="5" class="w3-center w3-text-grey">No items added yet</td>
                </tr>
            </tbody>
        </table>

        <div class="bill-summary">
            <div><span>Subtotal</span><strong>LKR 0.00</strong></div>
            <div><span>Discount</span><strong>LKR 0.00</strong></div>
            <div class="grand-total"><span>Total</span><strong>LKR 0.00</strong></div>
        </div>

        <div class="button-row">
            <button class="w3-button neutral-button" type="button">Hold Bill</button>
            <?php if (can('sales.void')): ?>
                <form action="<?= e(url('actions/sales/void')) ?>" method="POST">
                    <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                    <button class="w3-button warn-button" type="submit">Void Bill</button>
                </form>
            <?php endif; ?>
            <?php if (can('sales.create')): ?>
                <form action="<?= e(url('actions/sales/create')) ?>" method="POST">
                    <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                    <button class="w3-button action-button" type="submit">Complete Sale</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
