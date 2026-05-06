<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tours Management</h2>
    <div>
        <a href="<?= BASE_URL ?>auditor/tours?status=all"
            class="btn btn-sm btn-<?= $filter === 'all' ? 'primary' : 'outline-secondary' ?>">All</a>
        <a href="<?= BASE_URL ?>auditor/tours?status=pending"
            class="btn btn-sm btn-<?= $filter === 'pending' ? 'warning' : 'outline-secondary' ?>">Pending</a>
        <a href="<?= BASE_URL ?>auditor/tours?status=active"
            class="btn btn-sm btn-<?= $filter === 'active' ? 'success' : 'outline-secondary' ?>">Active</a>
        <a href="<?= BASE_URL ?>auditor/tours?status=rejected"
            class="btn btn-sm btn-<?= $filter === 'rejected' ? 'danger' : 'outline-secondary' ?>">Rejected</a>
    </div>
</div>

<div class="row">
    <?php if (empty($tours)): ?>
        <div class="col-12">
            <p class="text-muted">No tours found.</p>
        </div>
    <?php else: ?>
        <?php foreach ($tours as $tour): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100">
                    <?php if ($tour['tour_img_path']): ?>
                        <img src="<?= BASE_URL . $tour['tour_img_path'] ?>" class="card-img-top"
                            alt="<?= htmlspecialchars($tour['tour_name']) ?>" style="height:180px;object-fit:cover;">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($tour['tour_name']) ?></h5>
                        <p class="card-text text-muted"><?= htmlspecialchars($tour['location_name']) ?>,
                            <?= htmlspecialchars($tour['country']) ?></p>
                        <p><strong>Guide:</strong> <?= htmlspecialchars($tour['guide_name']) ?></p>
                        <p><strong>Bookings:</strong> <?= $tour['successful_bookings'] ?? 0 ?></p>
                        <span
                            class="badge bg-<?= $tour['status'] === 'active' ? 'success' : ($tour['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= $tour['status'] ?></span>
                    </div>
                    <div class="card-footer">
                        <a href="<?= BASE_URL ?>auditor/tour/<?= $tour['tour_id'] ?>" class="btn btn-primary btn-sm">View
                            Details</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>