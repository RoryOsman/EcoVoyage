<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>auditor/guides" class="btn btn-outline-secondary">&larr; Back to Guides</a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3><?= htmlspecialchars($guide['name']) ?></h3>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <p><strong>Status:</strong> <span
                                class="badge bg-<?= $guide['status'] === 'active' ? 'success' : ($guide['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= ucfirst($guide['status']) ?></span>
                        </p>
                        <p><strong>Country:</strong> <?= htmlspecialchars($guide['country_of_residence']) ?></p>
                        <p><strong>Experience:</strong> <?= $guide['years_of_experience'] ?> years</p>
                    </div>
                </div>
                <p><strong>Sustainability Score:</strong> <?= $guide['sustainability_score'] ?? 'N/A' ?></p>
                <p><strong>Cancellation Rate:</strong> <?= $guide['cancellation_rate'] ?? 'N/A' ?>%</p>
                <p><strong>Bio:</strong> <?= nl2br(htmlspecialchars($guide['bio'] ?? 'N/A')) ?></p>
                <?php if ($guide['identity_verification_path']): ?>
                    <p><strong>ID Verification:</strong> <a href="<?= BASE_URL . $guide['identity_verification_path'] ?>"
                            target="_blank">View Document</a></p>
                <?php endif; ?>
                <?php if ($guide['badges']): ?>
                    <p><strong>Badges:</strong> <?= htmlspecialchars($guide['badges']) ?></p>
                <?php endif; ?>
                <p><strong>Active Tours:</strong> <?= $toursCount ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><strong>Actions</strong></div>
            <div class="card-body">
                <?php if ($guide['status'] === 'pending'): ?>
                    <form action="<?= BASE_URL ?>auditor/approveGuide/<?= $guide['guide_id'] ?>" method="POST" class="mb-2">
                        <button type="submit" class="btn btn-success btn-sm w-100">Approve Guide</button>
                    </form>
                    <form action="<?= BASE_URL ?>auditor/rejectGuide/<?= $guide['guide_id'] ?>" method="POST">
                        <button type="submit" class="btn btn-danger btn-sm w-100">Disapprove Guide</button>
                    </form>
                <?php elseif ($guide['status'] === 'active'): ?>
                    <form action="<?= BASE_URL ?>auditor/rejectGuide/<?= $guide['guide_id'] ?>" method="POST">
                        <button type="submit" class="btn btn-danger btn-sm w-100">Disapprove Guide</button>
                    </form>
                <?php else: ?>
                    <form action="<?= BASE_URL ?>auditor/approveGuide/<?= $guide['guide_id'] ?>" method="POST">
                        <button type="submit" class="btn btn-success btn-sm w-100">Approve Guide</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><strong>View More</strong></div>
            <div class="card-body">
                <a href="<?= BASE_URL ?>auditor/guideLanguages/<?= $guide['guide_id'] ?>"
                    class="btn btn-outline-primary btn-sm w-100 mb-2">Languages & Certificates</a>
                <a href="<?= BASE_URL ?>auditor/guideCertificates/<?= $guide['guide_id'] ?>"
                    class="btn btn-outline-success btn-sm w-100">Sustainability Certificates</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>