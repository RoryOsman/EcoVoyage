<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-outline-secondary">&larr; Back to Guides</a>
</div>

<h3 class="mb-4"><?= htmlspecialchars($guide['name']) ?> - Languages</h3>

<?php if (empty($languages)): ?>
    <div class="alert alert-info">No languages found for this guide.</div>
<?php else: ?>
    <?php foreach ($languages as $lang): ?>
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><?= htmlspecialchars($lang['language']) ?> - <?= htmlspecialchars($lang['proficiency_level']) ?></h5>
            </div>
            <div class="card-body">
                <p><strong>Status:</strong> <span class="badge bg-<?= $lang['status'] === 'verified' ? 'success' : ($lang['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($lang['status'] ?? 'N/A') ?></span></p>
                <?php if (!empty($lang['documents'])): ?>
                    <h6>Certificates:</h6>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Issued</th>
                                <th>Expiry</th>
                                <th>Status</th>
                                <th>File</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lang['documents'] as $doc): ?>
                                <tr>
                                    <td><?= htmlspecialchars($doc['doc_type']) ?></td>
                                    <td><?= $doc['issued_date'] ?></td>
                                    <td><?= $doc['expiry_date'] ?? 'N/A' ?></td>
                                    <td><span class="badge bg-<?= $doc['status'] === 'approved' ? 'success' : ($doc['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($doc['status']) ?></span></td>
                                    <td>
                                        <?php if ($doc['file_path']): ?>
                                            <a href="<?= BASE_URL . ltrim($doc['file_path'], '/') ?>" target="_blank">View</a>
                                        <?php else: ?>
                                            N/A
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($doc['status'] === 'pending'): ?>
                                            <a href="<?= BASE_URL ?>auditor/approveCertificate/<?= $doc['doc_id'] ?>" class="btn btn-sm btn-success">Approve</a>
                                            <a href="<?= BASE_URL ?>auditor/rejectCertificate/<?= $doc['doc_id'] ?>" class="btn btn-sm btn-danger">Reject</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No certificates uploaded.</p>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
