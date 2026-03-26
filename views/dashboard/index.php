<section class="hero-panel">
    <div class="hero-copy">
        <div class="section-kicker">Admin Dashboard</div>
        <h1 class="section-title">Today at Cheesy Bees</h1>
        <p class="section-copy">A single operational view for sales, access control, audit visibility, and low-stock attention areas.</p>
    </div>
    <div class="hero-aside">
        <div class="hero-stat-label">Inventory Units</div>
        <div class="hero-stat-value"><?= e(number_format((float) ($stats['inventory_units'] ?? 0), 3)) ?></div>
        <div class="hero-stat-note">Live units currently tracked across products.</div>
    </div>
</section>

<section class="kpi-grid">
    <div class="kpi-card tone-sales">
        <div class="kpi-label">Today's Sales</div>
        <div class="kpi-value">LKR <?= e(number_format((float) $stats['todays_sales_total'], 2)) ?></div>
        <div class="kpi-note">Completed revenue for the current day.</div>
    </div>
    <div class="kpi-card tone-bills">
        <div class="kpi-label">Bills Today</div>
        <div class="kpi-value"><?= e((string) $stats['todays_bill_count']) ?></div>
        <div class="kpi-note">Count of completed bills processed today.</div>
    </div>
    <div class="kpi-card tone-users">
        <div class="kpi-label">System Users</div>
        <div class="kpi-value"><?= e((string) $stats['user_count']) ?></div>
        <div class="kpi-note">Accounts available for day-to-day operations.</div>
    </div>
    <div class="kpi-card tone-alert">
        <div class="kpi-label">Low Stock Items</div>
        <div class="kpi-value"><?= e((string) $stats['low_stock_count']) ?></div>
        <div class="kpi-note">Items at or below their reorder threshold.</div>
    </div>
</section>

<section class="dashboard-grid">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Attention</div>
                <h3>Low Stock Alert</h3>
            </div>
            <span class="status-pill warn"><?= e((string) $stats['low_stock_count']) ?> item<?= (int) $stats['low_stock_count'] === 1 ? '' : 's' ?></span>
        </div>
        <div class="table-shell">
        <table class="w3-table-all w3-small app-table">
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
                        <td>
                            <strong><?= e($item['name']) ?></strong>
                            <div class="cell-note">Needs review or replenishment.</div>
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
                <div class="panel-kicker">Security</div>
                <h3>Recent Login Attempts</h3>
            </div>
        </div>
        <div class="table-shell">
        <table class="w3-table-all w3-small app-table">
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
                        <td>
                            <strong><?= e($entry['full_name'] ?? $entry['login_identifier']) ?></strong>
                            <div class="cell-note"><?= e($entry['ip_address']) ?></div>
                        </td>
                        <td><span class="status-pill <?= ($entry['status'] ?? '') === 'success' ? 'ok' : 'warn' ?>"><?= e($entry['status']) ?></span></td>
                        <td><?= e($entry['ip_address']) ?></td>
                        <td><?= e($entry['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>

    <div class="panel-card panel-span">
        <div class="panel-head">
            <div>
                <div class="panel-kicker">Control</div>
                <h3>Recent Audit Trail</h3>
            </div>
        </div>
        <div class="table-shell">
        <table class="w3-table-all w3-small app-table">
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
                        <td><span class="mono-pill"><?= e($entry['action']) ?></span></td>
                        <td><?= e($entry['entity_type']) ?> #<?= e((string) $entry['entity_id']) ?></td>
                        <td><?= e($entry['description']) ?></td>
                        <td><?= e($entry['created_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</section>
