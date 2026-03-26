<?php use App\Core\Csrf; use App\Services\PermissionService; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($title ?? config('app.name')) . ' | ' . config('app.name')) ?></title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="brand-shell">
    <div class="w3-bar brand-topbar w3-padding">
        <div class="w3-bar-item">
            <strong><?= e(config('app.name')) ?></strong>
            <div class="w3-small" style="opacity:0.8;">Smart Retail Management System</div>
        </div>
        <div class="w3-bar-item w3-right">
            <span class="w3-margin-right"><?= e($authUser['full_name'] ?? 'Guest') ?></span>
            <form action="<?= e(rtrim(config('app.url'), '/') . '/logout') ?>" method="POST" class="w3-bar-item" style="padding:0;">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                <button class="w3-button brand-button" type="submit">Sign Out</button>
            </form>
        </div>
    </div>

    <div class="w3-row">
        <aside class="w3-col l2 m3 s12 brand-sidebar w3-padding-large">
            <div class="w3-margin-bottom">
                <span class="brand-pill"><?= e($authUser['role_name'] ?? 'Role') ?></span>
            </div>
            <?php if (PermissionService::has('dashboard.view')): ?>
                <a class="sidebar-link <?= ($_SERVER['REQUEST_URI'] ?? '') === '/dashboard' ? 'active' : '' ?>" href="<?= e(rtrim(config('app.url'), '/') . '/dashboard') ?>">Dashboard</a>
            <?php endif; ?>
            <?php if (PermissionService::has('users.view')): ?>
                <a class="sidebar-link" href="<?= e(rtrim(config('app.url'), '/') . '/admin/users') ?>">Users</a>
            <?php endif; ?>
            <?php if (PermissionService::has('roles.view')): ?>
                <a class="sidebar-link" href="<?= e(rtrim(config('app.url'), '/') . '/admin/roles') ?>">Roles & Permissions</a>
            <?php endif; ?>
            <div class="w3-panel w3-small w3-text-brown">
                Phase 1 is active. POS, CRM, inventory, analytics, and AI modules will attach to this same shell.
            </div>
        </aside>

        <main class="w3-col l10 m9 s12 w3-padding-large">
            <?php if ($message = flash_get('success')): ?>
                <div class="w3-panel w3-pale-green w3-border w3-round-large"><?= e($message) ?></div>
            <?php endif; ?>
            <?php if ($message = flash_get('error')): ?>
                <div class="w3-panel w3-pale-red w3-border w3-round-large"><?= e($message) ?></div>
            <?php endif; ?>
            <?= $content ?>
        </main>
    </div>

    <script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
