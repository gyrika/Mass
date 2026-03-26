<div class="w3-card-4 w3-white login-card">
    <div class="w3-container w3-padding-32" style="background:#fff7dc;">
        <div class="brand-pill">Cheesy Bees</div>
        <h2 class="w3-margin-top w3-margin-bottom">Retail Control Center</h2>
        <p class="w3-text-brown">Phase 1 foundation with secure sign-in, role-based access, audit-ready data capture, and a shared-hosting-friendly PHP stack.</p>
    </div>
    <form action="<?= e(rtrim(config('app.url'), '/') . '/login') ?>" method="POST" class="w3-container w3-padding-24">
        <input type="hidden" name="_token" value="<?= e(\App\Core\Csrf::token()) ?>">
        <label class="w3-text-brown"><strong>Username or Email</strong></label>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" name="identifier" value="<?= e(old('identifier')) ?>" required>

        <label class="w3-text-brown"><strong>Password</strong></label>
        <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="password" name="password" required>

        <button class="w3-button w3-block brand-button w3-padding-large w3-margin-top" type="submit">Sign In</button>
        <p class="w3-small w3-text-brown w3-margin-top">Seed admin login: <strong>superadmin</strong> / <strong>Password@123</strong></p>
    </form>
</div>
