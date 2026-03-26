<?php $layout = 'guest'; ?>
<div class="login-card w3-card-4">
    <div class="login-brand">
        <div class="brand-pill">Cheesy Bees</div>
        <h1>Retail Control Center</h1>
        <p>Secure access for POS, CRM, inventory, analytics, and AI-ready reporting.</p>
    </div>

    <form action="<?= e(url('login')) ?>" method="POST" class="w3-container w3-padding-24">
        <input type="hidden" name="_token" value="<?= e(\App\Core\Csrf::token()) ?>">

        <label><strong>Username or Email</strong></label>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" name="identifier" value="<?= e(old('identifier')) ?>" required>

        <label><strong>Password</strong></label>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="password" name="password" required>

        <button class="w3-button w3-block action-button w3-margin-top" type="submit">Sign In</button>

        <div class="w3-small w3-margin-top">
            Default login: <strong>superadmin</strong> / <strong>Password@123</strong>
        </div>
    </form>
</div>
