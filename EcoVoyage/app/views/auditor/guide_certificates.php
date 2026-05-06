<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-outline-secondary">&larr; Back to Guides</a>
</div>

<h3 class="mb-3"><?= htmlspecialchars($guide['name']) ?> - Sustainability Certificates</h3>

<?php if (empty($certs)): ?>
    <div class="alert alert-info">No sustainability certificates found.</div>
<?php else: ?>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type</th>
                <th>Status</th>
                <th>Issued</th>
                <th>Expiry</th>
                <th>Document</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($certs as $cert): ?>
                <tr>
                    <td><?= htmlspecialchars(ucwords(str_replace('_', ' ', $cert['doc_type']))) ?></td>
                    <td><span class="badge bg-<?= $cert['status'] === 'approved' ? 'success' : ($cert['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($cert['status']) ?></span></td>
                    <td><?= $cert['issued_date'] ?? 'N/A' ?></td>
                    <td><?= $cert['expiry_date'] ?? 'N/A' ?></td>
                    <td>
                        <?php if ($cert['file_path']): ?>
                            <a href="<?= BASE_URL . ltrim($cert['file_path'], '/') ?>" target="_blank">View</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($cert['status'] === 'pending'): ?>
                            <a href="<?= BASE_URL ?>auditor/approveCertificate/<?= $cert['doc_id'] ?>" class="btn btn-sm btn-success">Approve</a>
                            <a href="<?= BASE_URL ?>auditor/rejectCertificate/<?= $cert['doc_id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
