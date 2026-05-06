<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Audit Reports</h2>
        <p class="text-muted">Regional summary for <strong><?= htmlspecialchars($country) ?></strong></p>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Tours & Guides Status</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">View all tours and guides in your region from the dashboard.</p>
                <a href="<?= BASE_URL ?>auditor/dashboard" class="btn btn-primary">Go to Dashboard</a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Document Approvals</h5>
            </div>
            <div class="card-body">
                <p class="text-muted">Review and manage pending guide certifications and language documents.</p>
                <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-primary">Review Guides</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
