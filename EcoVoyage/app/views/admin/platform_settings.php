<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<h2 class="fw-bold text-success mb-4">Platform Settings</h2>

<?php if (!empty($success)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?>
            <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card border-0 shadow-sm rounded-4 p-4">
    <form method="POST" action="<?= BASE_URL ?>admin/platformSettings">
        <div class="row g-4">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Platform Fee (%)</label>
                <input type="number" step="0.01" name="platform_fee_percent" class="form-control"
                    value="<?= htmlspecialchars($settings['platform_fee_percent'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Local Tax (%)</label>
                <input type="number" step="0.01" name="local_tax_percent" class="form-control"
                    value="<?= htmlspecialchars($settings['local_tax_percent'] ?? '') ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Currency</label>
                <input type="text" name="currency" class="form-control"
                    value="<?= htmlspecialchars($settings['currency'] ?? 'USD') ?>" maxlength="3" required>
            </div>
        </div>
        <button type="submit" class="btn btn-success rounded-pill mt-4">
            <i class="bi bi-save me-2"></i> Save Settings
        </button>
    </form>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>