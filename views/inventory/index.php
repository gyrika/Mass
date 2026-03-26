<?php use App\Core\Csrf; ?>
<section class="hero-panel">
    <div class="hero-copy">
        <div class="section-kicker">Inventory Module</div>
        <h1 class="section-title">Inventory Control Center</h1>
        <p class="section-copy">Manage products, categories, suppliers, stock-in, adjustments, wastage, and movement history with low-stock alerts and validation-backed controls.</p>
    </div>
    <div class="hero-aside">
        <div class="hero-stat-label">Stock Health</div>
        <div class="hero-stat-value"><?= e((string) ($summary['low_stock_products'] ?? 0)) ?></div>
        <div class="hero-stat-note">Products currently flagged by reorder thresholds.</div>
    </div>
</section>

<section class="kpi-grid">
    <div class="kpi-card tone-users">
        <div class="kpi-label">Products</div>
        <div class="kpi-value"><?= e((string) ($summary['total_products'] ?? 0)) ?></div>
        <div class="kpi-note">Total inventory records in the catalog.</div>
    </div>
    <div class="kpi-card tone-bills">
        <div class="kpi-label">Active Products</div>
        <div class="kpi-value"><?= e((string) ($summary['active_products'] ?? 0)) ?></div>
        <div class="kpi-note">Items currently available for sale or stock handling.</div>
    </div>
    <div class="kpi-card tone-alert">
        <div class="kpi-label">Low Stock Alerts</div>
        <div class="kpi-value"><?= e((string) ($summary['low_stock_products'] ?? 0)) ?></div>
        <div class="kpi-note">Products ready for replenishment follow-up.</div>
    </div>
    <div class="kpi-card tone-sales">
        <div class="kpi-label">Stock Units</div>
        <div class="kpi-value"><?= e(number_format((float) ($summary['stock_units'] ?? 0), 3)) ?></div>
        <div class="kpi-note">Tracked physical quantity across the catalog.</div>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Alert Board</div>
                <h3>Low Stock Alerts</h3>
            </div>
        </div>
        <div class="table-shell">
        <table class="w3-table-all w3-small app-table">
            <thead>
                <tr><th>Item</th><th>SKU</th><th>Stock</th><th>Reorder</th></tr>
            </thead>
            <tbody>
                <?php foreach ($lowStockItems as $item): ?>
                    <tr>
                        <td>
                            <strong><?= e($item['name']) ?></strong>
                            <div class="cell-note">Below or equal to reorder threshold.</div>
                        </td>
                        <td><span class="mono-pill"><?= e($item['sku']) ?></span></td>
                        <td><strong><?= e((string) $item['stock_quantity']) ?></strong></td>
                        <td><?= e((string) $item['reorder_level']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Reports</div>
                <h3>Sample Inventory Reports</h3>
            </div>
        </div>
        <p><strong>Highest stock value item:</strong>
            <?= e($reports['highest_stock_value']['name'] ?? 'N/A') ?>
            <?php if (! empty($reports['highest_stock_value'])): ?>
                (<?= e($reports['highest_stock_value']['sku']) ?>, LKR <?= e(number_format((float) $reports['highest_stock_value']['value'], 2)) ?>)
            <?php endif; ?>
        </p>
        <p><strong>Recent ledger entries loaded:</strong> <?= e((string) $reports['latest_movement_count']) ?></p>
        <p><strong>Validation rules:</strong> SKU must be unique, prices/quantities cannot be negative, selling price should not be below cost, stock-out cannot reduce below zero unless allowed on the product.</p>
    </div>

    <div class="panel-card panel-span">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Catalog</div>
                <h3>Products Summary</h3>
            </div>
            <span class="status-pill soft"><?= count($products) ?> records</span>
        </div>
        <div class="w3-responsive">
            <table class="w3-table-all w3-small app-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>SKU</th>
                        <th>Category</th>
                        <th>Supplier</th>
                        <th>Cost</th>
                        <th>Sell</th>
                        <th>Stock</th>
                        <th>Reorder</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <strong><?= e($product['name']) ?></strong>
                                <div class="cell-note"><?= e($product['unit']) ?></div>
                            </td>
                            <td><span class="mono-pill"><?= e($product['sku']) ?></span></td>
                            <td><?= e($product['category_name'] ?? '-') ?></td>
                            <td><?= e($product['supplier_name'] ?? '-') ?></td>
                            <td>LKR <?= e(number_format((float) $product['cost_price'], 2)) ?></td>
                            <td>LKR <?= e(number_format((float) $product['selling_price'], 2)) ?></td>
                            <td><?= e((string) $product['stock_quantity']) ?> <?= e($product['unit']) ?></td>
                            <td><?= e((string) $product['reorder_level']) ?></td>
                            <td><span class="status-pill <?= (int) $product['is_active'] === 1 ? 'ok' : 'warn' ?>"><?= (int) $product['is_active'] === 1 ? 'Active' : 'Inactive' ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="dashboard-grid inventory-forms">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Create</div>
                <h3>Create Product</h3>
            </div>
        </div>
        <form method="POST" action="<?= e(url('inventory/products')) ?>" class="stack-form">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="name" placeholder="Product name" required>
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="sku" placeholder="SKU" required>
            <select class="w3-select w3-border w3-round-large soft-input" name="category_id">
                <option value="">Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= e((string) $category['id']) ?>"><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="w3-select w3-border w3-round-large soft-input" name="supplier_id">
                <option value="">Supplier</option>
                <?php foreach ($suppliers as $supplier): ?>
                    <option value="<?= e((string) $supplier['id']) ?>"><?= e($supplier['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="form-grid">
                <input class="w3-input w3-border w3-round-large soft-input" type="text" name="unit" placeholder="Unit" value="unit">
                <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.001" min="0" name="stock_quantity" placeholder="Opening stock">
            </div>
            <div class="form-grid">
                <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.01" min="0" name="cost_price" placeholder="Cost price" required>
                <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.01" min="0" name="selling_price" placeholder="Selling price" required>
            </div>
            <div class="form-grid">
                <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.001" min="0" name="reorder_level" placeholder="Reorder level" required>
                <select class="w3-select w3-border w3-round-large soft-input" name="allow_negative_stock">
                    <option value="0">Block negative stock</option>
                    <option value="1">Allow negative stock</option>
                </select>
            </div>
            <button class="w3-button action-button" type="submit">Save Product</button>
        </form>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Setup</div>
                <h3>Categories & Suppliers</h3>
            </div>
        </div>
        <form method="POST" action="<?= e(url('inventory/categories')) ?>" class="stack-form w3-margin-bottom">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="name" placeholder="Category name" required>
            <textarea class="w3-input w3-border w3-round-large soft-input" name="description" placeholder="Category description"></textarea>
            <button class="w3-button neutral-button" type="submit">Add Category</button>
        </form>
        <form method="POST" action="<?= e(url('inventory/suppliers')) ?>" class="stack-form">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="name" placeholder="Supplier name" required>
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="contact_person" placeholder="Contact person">
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="phone" placeholder="Phone">
            <input class="w3-input w3-border w3-round-large soft-input" type="email" name="email" placeholder="Email">
            <textarea class="w3-input w3-border w3-round-large soft-input" name="address" placeholder="Address"></textarea>
            <button class="w3-button neutral-button" type="submit">Add Supplier</button>
        </form>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Receiving</div>
                <h3>Stock In</h3>
            </div>
        </div>
        <form method="POST" action="<?= e(url('inventory/stock-in')) ?>" class="stack-form">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <select class="w3-select w3-border w3-round-large soft-input" name="product_id" required>
                <option value="">Select product</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= e((string) $product['id']) ?>"><?= e($product['name'] . ' (' . $product['sku'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
            <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.001" min="0.001" name="quantity" placeholder="Quantity" required>
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="reference_note" placeholder="Reference note / PO number">
            <textarea class="w3-input w3-border w3-round-large soft-input" name="reason" placeholder="Reason" required>Supplier delivery</textarea>
            <button class="w3-button action-button" type="submit">Record Stock In</button>
        </form>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Control</div>
                <h3>Adjust / Damage / Wastage</h3>
            </div>
        </div>
        <form method="POST" action="<?= e(url('inventory/adjust')) ?>" class="stack-form">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <select class="w3-select w3-border w3-round-large soft-input" name="product_id" required>
                <option value="">Select product</option>
                <?php foreach ($products as $product): ?>
                    <option value="<?= e((string) $product['id']) ?>"><?= e($product['name'] . ' (' . $product['sku'] . ')') ?></option>
                <?php endforeach; ?>
            </select>
            <select class="w3-select w3-border w3-round-large soft-input" name="adjustment_type" required>
                <option value="decrease">Decrease</option>
                <option value="increase">Increase</option>
                <option value="damage">Damage</option>
                <option value="wastage">Wastage</option>
                <option value="correction">Correction</option>
            </select>
            <input class="w3-input w3-border w3-round-large soft-input" type="number" step="0.001" min="0.001" name="quantity" placeholder="Quantity" required>
            <input class="w3-input w3-border w3-round-large soft-input" type="text" name="reference_note" placeholder="Reference note">
            <textarea class="w3-input w3-border w3-round-large soft-input" name="reason" placeholder="Reason" required></textarea>
            <button class="w3-button warn-button" type="submit">Record Adjustment</button>
        </form>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Ledger</div>
                <h3>Inventory Movement Ledger</h3>
            </div>
        </div>
        <div class="w3-responsive">
            <table class="w3-table-all w3-small app-table">
                <thead>
                    <tr><th>Time</th><th>Item</th><th>Type</th><th>Qty</th><th>Balance</th><th>Note</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($movements as $movement): ?>
                        <tr>
                            <td><?= e($movement['created_at']) ?></td>
                            <td><strong><?= e($movement['product_name']) ?></strong><br><span class="cell-note"><?= e($movement['sku']) ?></span></td>
                            <td><span class="status-pill <?= ($movement['movement_type'] ?? '') === 'in' ? 'ok' : 'warn' ?>"><?= e($movement['movement_type']) ?></span></td>
                            <td><?= e((string) $movement['quantity']) ?></td>
                            <td><?= e((string) $movement['balance_after']) ?></td>
                            <td><?= e($movement['notes']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Audit</div>
                <h3>Inventory Audit Trail</h3>
            </div>
        </div>
        <div class="w3-responsive">
            <table class="w3-table-all w3-small app-table">
                <thead>
                    <tr><th>Time</th><th>Item</th><th>Type</th><th>Qty</th><th>Reason</th><th>By</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($adjustments as $adjustment): ?>
                        <tr>
                            <td><?= e($adjustment['created_at']) ?></td>
                            <td><strong><?= e($adjustment['product_name']) ?></strong><br><span class="cell-note"><?= e($adjustment['sku']) ?></span></td>
                            <td><span class="mono-pill"><?= e($adjustment['adjustment_type']) ?></span></td>
                            <td><?= e((string) $adjustment['quantity']) ?></td>
                            <td><?= e($adjustment['reason']) ?></td>
                            <td><?= e($adjustment['created_by_name']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
