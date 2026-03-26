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
<body class="login-shell w3-display-container">
    <div class="w3-display-middle w3-padding">
        <?php if ($message = flash_get('success')): ?>
            <div class="w3-panel w3-pale-green w3-border w3-round-large"><?= e($message) ?></div>
        <?php endif; ?>
        <?php if ($message = flash_get('error')): ?>
            <div class="w3-panel w3-pale-red w3-border w3-round-large"><?= e($message) ?></div>
        <?php endif; ?>
        <?= $content ?>
    </div>
</body>
</html>
