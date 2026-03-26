<aside class="sidebar">
    <div class="sidebar-section">
        <div class="sidebar-label">Navigation</div>
        <?php if (can('dashboard.view')): ?>
            <a class="sidebar-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
        <?php endif; ?>
        <?php if (can('sales.create')): ?>
            <a class="sidebar-link <?= ($activeMenu ?? '') === 'pos' ? 'active' : '' ?>" href="<?= e(url('pos')) ?>">POS</a>
        <?php endif; ?>
        <?php if (can('inventory.view')): ?>
            <a class="sidebar-link <?= ($activeMenu ?? '') === 'inventory' ? 'active' : '' ?>" href="<?= e(url('inventory')) ?>">Inventory</a>
        <?php endif; ?>
        <?php if (can('analytics.view')): ?>
            <a class="sidebar-link <?= ($activeMenu ?? '') === 'analytics' ? 'active' : '' ?>" href="<?= e(url('analytics')) ?>">Analytics</a>
        <?php endif; ?>
        <?php if (can('users.manage')): ?>
            <a class="sidebar-link <?= ($activeMenu ?? '') === 'users' ? 'active' : '' ?>" href="<?= e(url('admin/users')) ?>">Users</a>
        <?php endif; ?>
        <?php if (can('customers.export')): ?>
            <a class="sidebar-link" href="<?= e(url('customers/export')) ?>">Export Customers</a>
        <?php endif; ?>
    </div>

    <div class="sidebar-section">
        <div class="sidebar-label">Signed In As</div>
        <div class="sidebar-card">
            <strong><?= e($authUser['role_name'] ?? 'Role') ?></strong>
            <div class="w3-small"><?= e($authUser['username'] ?? '') ?></div>
        </div>
    </div>
</aside>

<main class="content-shell">
