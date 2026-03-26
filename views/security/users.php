<?php use App\Core\Csrf; ?>
<section class="hero-panel">
    <div>
        <div class="section-kicker">Protected Page</div>
        <h1 class="section-title">User Management Access</h1>
        <p class="section-copy">Only users with <code>users.manage</code> can open this page.</p>
    </div>
</section>

<section class="panel-card">
    <div class="button-row">
        <form action="<?= e(url('actions/sales/void')) ?>" method="POST">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <button class="w3-button warn-button" type="submit">Test Void Sale Action</button>
        </form>
        <form action="<?= e(url('actions/products/edit')) ?>" method="POST">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <button class="w3-button neutral-button" type="submit">Test Edit Product Action</button>
        </form>
        <form action="<?= e(url('actions/inventory/adjust')) ?>" method="POST">
            <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
            <button class="w3-button action-button" type="submit">Test Stock Adjustment Action</button>
        </form>
    </div>
</section>
