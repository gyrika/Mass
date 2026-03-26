<?php use App\Core\Csrf; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(($title ?? config('app.name')) . ' | ' . config('app.name')) ?></title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <link rel="stylesheet" href="<?= e(asset('css/app.css')) ?>">
</head>
<body class="<?= ($layout ?? 'app') === 'guest' ? 'guest-body' : 'app-body' ?>">
<?php if (($layout ?? 'app') === 'guest'): ?>
    <div class="guest-wrapper">
        <?php require view_path('includes/alerts.php'); ?>
<?php else: ?>
    <div class="w3-top">
        <div class="w3-bar topbar">
            <div class="w3-bar-item">
                <div class="brand-title">Cheesy Bees</div>
                <div class="brand-subtitle">Smart Retail Management System</div>
            </div>
            <div class="w3-bar-item w3-right">
                <span class="user-chip"><?= e($authUser['full_name'] ?? 'User') ?></span>
                <form action="<?= e(url('logout')) ?>" method="POST" class="inline-form">
                    <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                    <button class="w3-button action-button" type="submit">Sign Out</button>
                </form>
            </div>
        </div>
    </div>
    <div class="page-shell">
        <?php require view_path('includes/alerts.php'); ?>
<?php endif; ?>
