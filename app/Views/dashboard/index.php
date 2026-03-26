<div class="w3-row-padding">
    <div class="w3-col l4 m6 s12 w3-margin-bottom">
        <div class="w3-container brand-card brand-kpi w3-padding-large">
            <div class="metric-label">Total Users</div>
            <div class="metric-value"><?= e((string) $userCount) ?></div>
            <div class="w3-text-brown">Current system accounts across operations.</div>
        </div>
    </div>
    <div class="w3-col l4 m6 s12 w3-margin-bottom">
        <div class="w3-container brand-card brand-kpi w3-padding-large">
            <div class="metric-label">Active Users</div>
            <div class="metric-value"><?= e((string) $activeUserCount) ?></div>
            <div class="w3-text-brown">Enabled accounts available for daily work.</div>
        </div>
    </div>
    <div class="w3-col l4 m12 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <div class="metric-label">Phase 1 Status</div>
            <div class="metric-value brand-accent">Ready</div>
            <div class="w3-text-brown">Authentication, RBAC, audit logs, and data model are in place.</div>
        </div>
    </div>
</div>

<div class="w3-row-padding">
    <div class="w3-col l6 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>Recent Login Activity</h3>
            <div class="w3-responsive">
                <table class="w3-table-all brand-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Status</th>
                            <th>IP</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentLoginHistory as $entry): ?>
                            <tr>
                                <td><?= e($entry['full_name'] ?? $entry['login_identifier']) ?></td>
                                <td><?= e(ucfirst($entry['status'])) ?></td>
                                <td><?= e($entry['ip_address']) ?></td>
                                <td><?= e($entry['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="w3-col l6 s12 w3-margin-bottom">
        <div class="w3-container brand-card w3-padding-large">
            <h3>Recent Audit Trail</h3>
            <div class="w3-responsive">
                <table class="w3-table-all brand-table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>User</th>
                            <th>Entity</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAuditLogs as $entry): ?>
                            <tr>
                                <td><?= e($entry['action']) ?></td>
                                <td><?= e($entry['full_name'] ?? 'System') ?></td>
                                <td><?= e($entry['entity_type']) ?> #<?= e((string) $entry['entity_id']) ?></td>
                                <td><?= e($entry['created_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
