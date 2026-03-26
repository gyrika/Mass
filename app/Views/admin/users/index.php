<?php use App\Core\Csrf; ?>
<div class="w3-row-padding">
    <div class="w3-col l5 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>Create User</h3>
            <form method="POST" action="<?= e(rtrim(config('app.url'), '/') . '/admin/users') ?>">
                <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">

                <label><strong>Full Name</strong></label>
                <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" name="full_name" required>

                <label><strong>Username</strong></label>
                <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" name="username" required>

                <label><strong>Email</strong></label>
                <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="email" name="email" required>

                <label><strong>Phone</strong></label>
                <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="text" name="phone">

                <label><strong>Password</strong></label>
                <input class="w3-input w3-border w3-round-large w3-margin-bottom" type="password" name="password" required>

                <label><strong>Role</strong></label>
                <select class="w3-select w3-border w3-round-large w3-margin-bottom" name="role_id" required>
                    <option value="">Select a role</option>
                    <?php foreach ($roles as $role): ?>
                        <option value="<?= e((string) $role['id']) ?>"><?= e($role['name']) ?></option>
                    <?php endforeach; ?>
                </select>

                <button class="w3-button brand-button w3-block" type="submit">Create User</button>
            </form>
        </div>
    </div>

    <div class="w3-col l7 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>User Directory</h3>
            <div class="w3-responsive">
                <table class="w3-table-all brand-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td><?= e($user['full_name']) ?><br><span class="w3-small"><?= e($user['email']) ?></span></td>
                                <td><?= e($user['username']) ?></td>
                                <td>
                                    <form method="POST" action="<?= e(rtrim(config('app.url'), '/') . '/admin/users/update') ?>" class="w3-row-padding">
                                        <input type="hidden" name="_token" value="<?= e(Csrf::token()) ?>">
                                        <input type="hidden" name="user_id" value="<?= e((string) $user['id']) ?>">
                                        <div class="w3-col s12">
                                            <select class="w3-select w3-border w3-round-large" name="role_id">
                                                <?php foreach ($roles as $role): ?>
                                                    <option value="<?= e((string) $role['id']) ?>" <?= (int) $role['id'] === (int) $user['role_id'] ? 'selected' : '' ?>><?= e($role['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                </td>
                                <td>
                                        <select class="w3-select w3-border w3-round-large" name="is_active">
                                            <option value="1" <?= (int) $user['is_active'] === 1 ? 'selected' : '' ?>>Active</option>
                                            <option value="0" <?= (int) $user['is_active'] === 0 ? 'selected' : '' ?>>Disabled</option>
                                        </select>
                                </td>
                                <td>
                                        <button class="w3-button brand-button" type="submit">Save</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
