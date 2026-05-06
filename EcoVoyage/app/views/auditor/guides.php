<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Guides Management - <?= htmlspecialchars($country) ?></h2>
</div>

<div class="mb-3">
    <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-sm btn-<?= $filter === 'all' ? 'primary' : 'outline-primary' ?>">All</a>
    <a href="<?= BASE_URL ?>auditor/guides?status=pending" class="btn btn-sm btn-<?= $filter === 'pending' ? 'warning' : 'outline-warning' ?>">Pending</a>
    <a href="<?= BASE_URL ?>auditor/guides?status=active" class="btn btn-sm btn-<?= $filter === 'active' ? 'success' : 'outline-success' ?>">Active</a>
</div>

<?php if (empty($guides)): ?>
    <div class="alert alert-info">No guides found.</div>
<?php else: ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Experience</th>
                <th>Sustainability Score</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($guides as $guide): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>auditor/guide/<?= $guide['guide_id'] ?>"><?= htmlspecialchars($guide['name']) ?></a></td>
                    <td><?= htmlspecialchars($guide['email']) ?></td>
                    <td><?= $guide['years_of_experience'] ?> years</td>
                    <td><?= $guide['sustainability_score'] ?? 'N/A' ?></td>
                    <td><span class="badge bg-<?= $guide['status'] === 'active' ? 'success' : ($guide['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($guide['status']) ?></span></td>
                    <td>
                        <a href="<?= BASE_URL ?>auditor/guide/<?= $guide['guide_id'] ?>" class="btn btn-sm btn-primary">View Details</a>
                        <a href="<?= BASE_URL ?>auditor/guideLanguages/<?= $guide['guide_id'] ?>" class="btn btn-sm btn-info">Languages</a>
                        <a href="<?= BASE_URL ?>auditor/guideCertificates/<?= $guide['guide_id'] ?>" class="btn btn-sm btn-secondary">Certificates</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
