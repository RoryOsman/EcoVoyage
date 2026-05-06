<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>auditor/tours" class="btn btn-outline-secondary">&larr; Back to Tours</a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3><?= htmlspecialchars($tour['tour_name']) ?></h3>
                <p class="text-muted"><?= htmlspecialchars($tour['description']) ?></p>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <p><strong>Status:</strong> <span
                                class="badge bg-<?= $tour['status'] === 'active' ? 'success' : ($tour['status'] === 'pending' ? 'warning' : 'danger') ?>"><?= $tour['status'] ?></span>
                        </p>
                        <p><strong>Type:</strong> <?= $tour['tour_type'] ?></p>
                        <p><strong>Location:</strong> <?= htmlspecialchars($tour['location_name']) ?></p>
                        <p><strong>Country:</strong> <?= htmlspecialchars($tour['country']) ?></p>
                    </div>
                    <div class="col-6">
                        <p><strong>Guide:</strong> <?= htmlspecialchars($tour['guide_name']) ?></p>
                        <p><strong>Carbon Footprint:</strong> <?= $tour['carbon_footprint'] ?> kg</p>
                        <p><strong>Successful Bookings:</strong> <?= $bookingsCount ?></p>
                        <p><strong>Waste Management:</strong> <?= $tour['waste_management'] ? 'Yes' : 'No' ?></p>
                        <p><strong>Local Hiring:</strong> <?= $tour['local_hiring'] ? 'Yes' : 'No' ?></p>
                    </div>
                </div>
                <?php if ($tour['impact_tags']): ?>
                    <p><strong>Impact Tags:</strong> <?= str_replace(',', ', ', $tour['impact_tags']) ?></p>
                <?php endif; ?>
                <?php if ($tour['tour_img_path']): ?>
                    <img src="<?= BASE_URL . ltrim($tour['tour_img_path'], '/') ?>"
                        alt="<?= htmlspecialchars($tour['tour_name']) ?>" class="img-fluid mt-3" style="max-height:300px;">
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card mb-3">
            <div class="card-header"><strong>Tour Actions</strong></div>
            <div class="card-body">
                <?php if ($tour['status'] === 'pending'): ?>
                    <form action="<?= BASE_URL ?>auditor/approveTour/<?= $tour['tour_id'] ?>" method="POST" class="mb-2">
                        <button type="submit" class="btn btn-success btn-sm w-100">Approve Tour</button>
                    </form>
                    <form action="<?= BASE_URL ?>auditor/rejectTour/<?= $tour['tour_id'] ?>" method="POST">
                        <button type="submit" class="btn btn-danger btn-sm w-100">Disapprove Tour</button>
                    </form>
                <?php else: ?>
                    <p class="text-muted mb-0">Tour is already <?= $tour['status'] ?>.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($consentDoc): ?>
            <div class="card">
                <div class="card-header"><strong>Consent Status</strong></div>
                <div class="card-body">
                    <p><strong>Status:</strong> <span
                            class="badge bg-<?= $consentDoc['status'] === 'approved' ? 'success' : ($consentDoc['status'] === 'rejected' ? 'danger' : 'warning') ?>"><?= $consentDoc['status'] ?></span>
                    </p>
                    <?php if ($consentDoc['file_path']): ?>
                        <a href="<?= BASE_URL . ltrim($consentDoc['file_path'], '/') ?>" target="_blank"
                            class="btn btn-sm btn-outline-primary w-100 mb-2">View Document</a>
                    <?php endif; ?>
                    <?php if ($consentDoc['status'] === 'pending'): ?>
                        <form action="<?= BASE_URL ?>auditor/approveConsent/<?= $tour['tour_id'] ?>" method="POST" class="mb-2">
                            <button type="submit" class="btn btn-success btn-sm w-100">Approve Consent</button>
                        </form>
                        <form action="<?= BASE_URL ?>auditor/rejectConsent/<?= $tour['tour_id'] ?>" method="POST">
                            <button type="submit" class="btn btn-danger btn-sm w-100">Reject Consent</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if ($consentDoc): ?>
    <div class="card mb-4">
        <div class="card-header"><strong>Indigenous Community Consent Document</strong></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Document Type:</strong> <?= htmlspecialchars($consentDoc['doc_type']) ?></p>
                    <p><strong>Status:</strong> <span
                            class="badge bg-<?= $consentDoc['status'] === 'approved' ? 'success' : ($consentDoc['status'] === 'rejected' ? 'danger' : 'warning') ?>"><?= $consentDoc['status'] ?></span>
                    </p>
                    <p><strong>Issued Date:</strong> <?= date('M d, Y', strtotime($consentDoc['issued_date'])) ?></p>
                    <?php if ($consentDoc['expiry_date']): ?>
                        <p><strong>Expiry Date:</strong> <?= date('M d, Y', strtotime($consentDoc['expiry_date'])) ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-md-6 text-end">
                    <?php if ($consentDoc['file_path']): ?>
                        <a href="<?= BASE_URL . ltrim($consentDoc['file_path'], '/') ?>" target="_blank"
                            class="btn btn-outline-primary">View Full Document</a>
                    <?php endif; ?>
                    <?php if ($consentDoc['status'] === 'pending'): ?>
                        <div class="mt-2">
                            <form action="<?= BASE_URL ?>auditor/approveConsent/<?= $tour['tour_id'] ?>" method="POST"
                                class="d-inline">
                                <button type="submit" class="btn btn-success btn-sm">Approve Consent</button>
                            </form>
                            <form action="<?= BASE_URL ?>auditor/rejectConsent/<?= $tour['tour_id'] ?>" method="POST"
                                class="d-inline">
                                <button type="submit" class="btn btn-danger btn-sm">Reject Consent</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header"><strong>Tour Versions</strong></div>
    <div class="card-body">
        <?php if (empty($versions)): ?>
            <p class="text-muted">No versions available.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($versions as $version): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5><?= htmlspecialchars($version['version_name']) ?></h5>
                                <p><strong>Price:</strong> $<?= $version['price_per_person'] ?></p>
                                <p><strong>Capacity:</strong> <?= $version['max_capacity'] ?></p>
                                <p><strong>Booking Type:</strong> <?= $version['booking_type'] ?></p>
                                <?php if ($version['itinerary_json']): ?>
                                    <p><strong>Itinerary:</strong></p>
                                    <?php $itinerary = json_decode($version['itinerary_json'], true);
                                    if (is_array($itinerary)): ?>
                                        <ul>
                                            <?php foreach ($itinerary as $day => $desc): ?>
                                                <li><?= htmlspecialchars($day) ?>: <?= htmlspecialchars($desc) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>