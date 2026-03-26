<?php if ($message = flash_get('success')): ?>
    <div class="w3-panel w3-pale-green w3-border w3-round-large"><?= e($message) ?></div>
<?php endif; ?>
<?php if ($message = flash_get('error')): ?>
    <div class="w3-panel w3-pale-red w3-border w3-round-large"><?= e($message) ?></div>
<?php endif; ?>
