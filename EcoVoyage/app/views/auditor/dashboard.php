<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Auditor Dashboard</h2>
        <p class="text-muted">Region: <strong><?= htmlspecialchars($country) ?></strong></p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-primary"><?= $toursCount ?></h5>
                <p class="card-text">Total Tours</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-warning"><?= $pendingTours ?></h5>
                <p class="card-text">Pending Tours</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-success"><?= $guidesCount ?></h5>
                <p class="card-text">Total Guides</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title text-danger"><?= $pendingGuides ?></h5>
                <p class="card-text">Pending Guides</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Recent Tours</h5>
            </div>
            <div class="card-body">
                <a href="<?= BASE_URL ?>auditor/tours" class="btn btn-sm btn-outline-primary mb-3">View All Tours</a>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tour Name</th>
                            <th>Status</th>
                            <th>Guide</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentTours as $tour): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>auditor/tour/<?= $tour['tour_id'] ?>"><?= htmlspecialchars($tour['tour_name']) ?></a></td>
                            <td><span class="badge bg-<?= $tour['status'] === 'active' ? 'success' : ($tour['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= $tour['status'] ?></span></td>
                            <td><?= htmlspecialchars($tour['guide_name']) ?></td>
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
                <h5 class="mb-0">Recent Guides</h5>
            </div>
            <div class="card-body">
                <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-sm btn-outline-primary mb-3">View All Guides</a>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Score</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentGuides as $guide): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>auditor/guide/<?= $guide['guide_id'] ?>"><?= htmlspecialchars($guide['name']) ?></a></td>
                            <td><span class="badge bg-<?= $guide['status'] === 'active' ? 'success' : ($guide['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= $guide['status'] ?></span></td>
                            <td><?= $guide['sustainability_score'] ?? 'N/A' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title"><?= $locationsCount ?></h5>
                <p class="card-text">Locations in Region</p>
                <a href="<?= BASE_URL ?>auditor/locations" class="btn btn-primary">Manage Locations</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title"><?= $pendingDocs ?></h5>
                <p class="card-text">Pending Documents</p>
                <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-warning">Review Documents</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body text-center">
                <h5 class="card-title">Settings</h5>
                <p class="card-text">Account Settings</p>
                <a href="<?= BASE_URL ?>auditor/settings" class="btn btn-secondary">Manage Account</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
