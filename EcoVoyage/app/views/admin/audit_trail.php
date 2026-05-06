<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>System Audit Trail</h2>
        <p class="text-muted">Complete log of all system changes for legal and financial accountability</p>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filter by Entity Type</label>
                <select name="type" class="form-select">
                    <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All Types</option>
                    <option value="tour" <?= $filter === 'tour' ? 'selected' : '' ?>>Tours</option>
                    <option value="booking" <?= $filter === 'booking' ? 'selected' : '' ?>>Bookings</option>
                    <option value="guide" <?= $filter === 'guide' ? 'selected' : '' ?>>Guides</option>
                    <option value="user" <?= $filter === 'user' ? 'selected' : '' ?>>Users</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by action, field, or user..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <a href="<?= BASE_URL ?>admin/audit_trail" class="btn btn-outline-secondary w-100">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Audit Log Entries</h5>
        <span class="badge bg-secondary"><?= count($logs) ?> entries</span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date & Time</th>
                        <th>Entity</th>
                        <th>Entity ID</th>
                        <th>Action</th>
                        <th>Field Changed</th>
                        <th>Old Value</th>
                        <th>New Value</th>
                        <th>Changed By</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($logs as $index => $log): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($log['changed_at']) ?></td>
                        <td>
                            <span class="badge bg-<?= $log['entity_type'] === 'tour' ? 'primary' : ($log['entity_type'] === 'booking' ? 'warning' : ($log['entity_type'] === 'guide' ? 'success' : 'secondary')) ?>">
                                <?= htmlspecialchars($log['entity_type']) ?>
                            </span>
                        </td>
                        <td><?= $log['entity_id'] ?></td>
                        <td>
                            <span class="badge bg-<?= $log['action'] === 'create' ? 'success' : ($log['action'] === 'update' ? 'info' : ($log['action'] === 'force_majeure' ? 'danger' : 'secondary')) ?>">
                                <?= htmlspecialchars($log['action']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($log['field_changed'] ?? '-') ?></td>
                        <td><code><?= htmlspecialchars($log['old_value'] ?? 'NULL') ?></code></td>
                        <td><code><?= htmlspecialchars($log['new_value'] ?? 'NULL') ?></code></td>
                        <td>
                            <?= htmlspecialchars($log['changed_by_name'] ?? 'System') ?>
                            <?php if (!empty($log['changed_by_role'])): ?>
                            <br><small class="text-muted"><?= htmlspecialchars($log['changed_by_role']) ?></small>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">No audit log entries found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
