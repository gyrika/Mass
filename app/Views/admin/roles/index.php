<div class="w3-row-padding">
    <div class="w3-col l4 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>System Roles</h3>
            <?php foreach ($roles as $role): ?>
                <div class="w3-panel w3-border w3-round-large">
                    <strong><?= e($role['name']) ?></strong><br>
                    <span class="w3-small w3-text-brown"><?= e($role['description']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="w3-col l8 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>Permission Matrix</h3>
            <div class="w3-responsive">
                <table class="w3-table-all brand-table">
                    <thead>
                        <tr>
                            <th>Permission</th>
                            <?php foreach ($roles as $role): ?>
                                <th><?= e($role['name']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($permissions as $permission): ?>
                            <tr>
                                <td><?= e($permission['code']) ?><br><span class="w3-small"><?= e($permission['module']) ?></span></td>
                                <?php foreach ($roles as $role): ?>
                                    <?php $allowed = in_array($permission['code'], $matrix[$role['id']]['permissions'] ?? [], true); ?>
                                    <td class="<?= $allowed ? 'w3-pale-green' : 'w3-pale-red' ?>"><?= $allowed ? 'Yes' : 'No' ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
