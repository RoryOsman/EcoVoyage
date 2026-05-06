<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">System-wide overview and controls</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center border-success">
            <div class="card-body">
                <h5 class="card-title text-success"><?= number_format($totalCo2, 2) ?> kg</h5>
                <p class="card-text">Total CO2 Offset</p>
                <a href="<?= BASE_URL ?>admin/sustainability" class="btn btn-sm btn-outline-success">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-primary">
            <div class="card-body">
                <h5 class="card-title text-primary"><?= $localJobs ?></h5>
                <p class="card-text">Local Jobs Supported</p>
                <a href="<?= BASE_URL ?>admin/sustainability" class="btn btn-sm btn-outline-primary">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-info">
            <div class="card-body">
                <h5 class="card-title text-info"><?= $totalTours ?></h5>
                <p class="card-text">Active Tours</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-secondary">
            <div class="card-body">
                <h5 class="card-title text-secondary"><?= $totalUsers ?></h5>
                <p class="card-text">Total Users</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center border-warning">
            <div class="card-body">
                <h5 class="card-title text-warning"><?= $totalBookings ?></h5>
                <p class="card-text">Total Bookings</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-danger">
            <div class="card-body">
                <h5 class="card-title text-danger"><?= $forceMajeureCount ?></h5>
                <p class="card-text">Force Majeure Events</p>
                <a href="<?= BASE_URL ?>admin/refunds" class="btn btn-sm btn-outline-danger">Manage Refunds</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center border-dark">
            <div class="card-body">
                <h5 class="card-title text-dark"><?= $totalAuditLogs ?></h5>
                <p class="card-text">Audit Log Entries</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Settings</h5>
                <p class="card-text">Account Settings</p>
                <a href="<?= BASE_URL ?>admin/settings" class="btn btn-secondary">Manage Account</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Tours</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tour Name</th>
                            <th>Guide</th>
                            <th>Location</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTours as $tour): ?>
                        <tr>
                            <td><?= htmlspecialchars($tour['name']) ?></td>
                            <td><?= htmlspecialchars($tour['guide_name']) ?></td>
                            <td><?= htmlspecialchars($tour['location']) ?></td>
                            <td>$<?= number_format($tour['price'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Audit Log</h5>
            </div>
            <div class="card-body">
                <a href="<?= BASE_URL ?>admin/audit_trail" class="btn btn-sm btn-outline-primary mb-3">View Full Audit Trail</a>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Entity</th>
                            <th>Action</th>
                            <th>Changed By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentAuditLogs as $log): ?>
                        <tr>
                            <td><span class="badge bg-secondary"><?= htmlspecialchars($log['entity_type']) ?></span></td>
                            <td><?= htmlspecialchars($log['action']) ?></td>
                            <td><?= htmlspecialchars($log['changed_by_name'] ?? 'System') ?></td>
                            <td><?= $log['changed_at'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
