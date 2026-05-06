<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <a href="<?= BASE_URL ?>auditor/locations" class="btn btn-outline-secondary">&larr; Back to Locations</a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3><?= htmlspecialchars($location['location_name']) ?></h3>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <p><strong>Country:</strong> <?= htmlspecialchars($location['country']) ?></p>
                        <p><strong>Region:</strong> <?= htmlspecialchars($location['region'] ?? 'N/A') ?></p>
                    </div>
                    <div class="col-6">
                        <p><strong>Seasonal Rules:</strong></p>
                        <?php if ($location['seasonal_rules']): ?>
                            <?php $rules = json_decode($location['seasonal_rules'], true); ?>
                            <?php if (is_array($rules)): ?>
                                <ul>
                                    <?php foreach ($rules as $key => $value): ?>
                                        <li><strong><?= htmlspecialchars(ucwords(str_replace('_', ' ', $key))) ?>:</strong> <?= htmlspecialchars($value) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p><?= htmlspecialchars($location['seasonal_rules']) ?></p>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="text-muted">None defined.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><strong>Edit Seasonal Rules</strong></div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>auditor/updateSeasonalRules/<?= $location['location_id'] ?>" method="POST">
                    <?php
                    $rules = json_decode($location['seasonal_rules'] ?? '{}', true);
                    $bestSeason = $rules['best_season'] ?? '';
                    $rainySeason = $rules['rainy_season'] ?? '';
                    ?>
                    <div class="mb-3">
                        <label class="form-label">Best Season</label>
                        <input type="text" name="best_season" class="form-control" value="<?= htmlspecialchars($bestSeason) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Rainy Season</label>
                        <input type="text" name="rainy_season" class="form-control" value="<?= htmlspecialchars($rainySeason) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Rules</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
