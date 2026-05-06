<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-4">
    <h2>Account Settings</h2>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $error): ?>
            <p class="mb-0"><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Profile Settings</h5></div>
            <div class="card-body">
                <form action="<?= BASE_URL ?>auditor/settings" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                    </div>
                    <hr>
                    <h6>Change Password</h6>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-primary">Update Profile</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Auditor Details</h5></div>
            <div class="card-body">
                <p><strong>Assigned Region:</strong> <?= htmlspecialchars($auditor['assigned_region']) ?></p>
                <p><strong>Status:</strong> <span class="badge bg-<?= $auditor['status'] === 'active' ? 'success' : 'warning' ?>"><?= ucfirst($auditor['status']) ?></span></p>
                <?php if ($auditor['cv_path']): ?>
                    <p><strong>CV:</strong> <a href="<?= BASE_URL . ltrim($auditor['cv_path'], '/') ?>" target="_blank">View</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
