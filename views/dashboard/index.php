<section class="hero-panel">
    <div>
        <div class="section-kicker">Admin Dashboard</div>
        <h1 class="section-title">Today at Cheesy Bees</h1>
        <p class="section-copy">A single operational view for sales, access control, audit visibility, and low-stock attention areas.</p>
    </div>
</section>

<section class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-label">Today's Sales</div>
        <div class="kpi-value">LKR <?= e(number_format((float) $stats['todays_sales_total'], 2)) ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Bills Today</div>
        <div class="kpi-value"><?= e((string) $stats['todays_bill_count']) ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">System Users</div>
        <div class="kpi-value"><?= e((string) $stats['user_count']) ?></div>
    </div>
    <div class="kpi-card">
        <div class="kpi-label">Low Stock Items</div>
        <div class="kpi-value"><?= e((string) $stats['low_stock_count']) ?></div>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel-card">
        <h3>Low Stock Alert</h3>
        <table class="w3-table-all w3-small">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>SKU</th>
                    <th>Stock</th>
                    <th>Reorder</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lowStockItems as $item): ?>
                    <tr>
                        <td><?= e($item['name']) ?></td>
                        <td><?= e($item['sku']) ?></td>
                        <td><?= e((string) $item['stock_quantity']) ?></td>
                        <td><?= e((string) $item['reorder_level']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panel-card">
        <h3>Recent Login Attempts</h3>
        <table class="w3-table-all w3-small">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Status</th>
                    <th>IP</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentLogins as $entry): ?>
                    <tr>
                        <td><?= e($entry['full_name'] ?? $entry['login_identifier']) ?></td>
                        <td><?= e($entry['status']) ?></td>
                        <td><?= e($entry['ip_address']) ?></td>
                        <td><?= e($entry['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="panel-card panel-span">
        <h3>Recent Audit Trail</h3>
        <table class="w3-table-all w3-small">
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Entity</th>
                    <th>Description</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentAudits as $entry): ?>
                    <tr>
                        <td><?= e($entry['action']) ?></td>
                        <td><?= e($entry['entity_type']) ?> #<?= e((string) $entry['entity_id']) ?></td>
                        <td><?= e($entry['description']) ?></td>
                        <td><?= e($entry['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
