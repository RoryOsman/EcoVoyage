<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Emergency Refund Management</h2>
        <p class="text-muted">Force Majeure events and refund processing</p>
    </div>
</div>

<?php if ($success): ?>
<div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="alert alert-warning">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Force Majeure:</strong> Triggering force majeure will cancel the booking, bypass all cancellation fees, and issue a full refund to the traveler.
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">All Bookings</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Tour</th>
                        <th>Traveler</th>
                        <th>Guide</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Force Majeure</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr class="<?= $booking['force_majeure'] ? 'table-danger' : '' ?>">
                        <td>#<?= $booking['booking_id'] ?></td>
                        <td><?= htmlspecialchars($booking['tour_name']) ?></td>
                        <td>
                            <?= htmlspecialchars($booking['traveler_name']) ?><br>
                            <small class="text-muted"><?= htmlspecialchars($booking['traveler_email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($booking['guide_name']) ?></td>
                        <td>$<?= number_format($booking['total_price'], 2) ?></td>
                        <td><?= $booking['start_time'] ?></td>
                        <td>
                            <?php if ($booking['force_majeure']): ?>
                                <span class="badge bg-danger">Force Majeure</span>
                            <?php else: ?>
                                <span class="badge bg-<?= $booking['status'] === 'confirmed' ? 'success' : ($booking['status'] === 'cancelled' ? 'secondary' : 'warning') ?>">
                                    <?= htmlspecialchars($booking['status']) ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($booking['force_majeure']): ?>
                                <span class="badge bg-danger">Yes</span>
                            <?php else: ?>
                                <span class="badge bg-light text-dark">No</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!$booking['force_majeure'] && $booking['status'] !== 'completed'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                <input type="hidden" name="action" value="force_majeure">
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('This will trigger a Force Majeure event, cancel the booking, and issue a full refund. Continue?')">
                                    <i class="bi bi-exclamation-triangle"></i> Force Majeure
                                </button>
                            </form>
                            <?php endif; ?>
                            <?php if ($booking['force_majeure'] && $booking['vault_status'] !== 'refunded'): ?>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="booking_id" value="<?= $booking['booking_id'] ?>">
                                <input type="hidden" name="action" value="process_refund">
                                <button type="submit" class="btn btn-sm btn-warning">
                                    <i class="bi bi-arrow-return-left"></i> Process Refund
                                </button>
                            </form>
                            <?php endif; ?>
                            <?php if ($booking['force_majeure'] && $booking['vault_status'] === 'refunded'): ?>
                                <span class="badge bg-success">Refunded</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($bookings)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">No bookings found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
