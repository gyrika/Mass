<section class="hero-panel">
    <div>
        <div class="section-kicker">Protected Page</div>
        <h1 class="section-title">Analytics Access</h1>
        <p class="section-copy">Only users with <code>analytics.view</code> can open this page.</p>
    </div>
</section>

<section class="panel-card">
    <p><strong>Role check example:</strong> <?= hasRole(['super_admin', 'admin', 'manager']) ? 'Allowed management role' : 'Restricted role' ?></p>
    <p><strong>Permission check example:</strong> <?= can('analytics.view') ? 'analytics.view granted' : 'analytics.view denied' ?></p>
</section>
