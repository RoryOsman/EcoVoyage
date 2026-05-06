<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Locations Management - <?= htmlspecialchars($country) ?></h2>
</div>

<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Add New Location</h5>
    </div>
    <div class="card-body">
        <form action="<?= BASE_URL ?>auditor/locations" method="POST">
            <div class="row">
                <div class="col-md-5 mb-3">
                    <label class="form-label">Location Name</label>
                    <input type="text" name="location_name" class="form-control" required>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Region</label>
                    <input type="text" name="region" class="form-control" required>
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-success w-100">Add Location</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php if (empty($locations)): ?>
    <div class="alert alert-info">No locations found in this region.</div>
<?php else: ?>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Location Name</th>
                <th>Region</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($locations as $location): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>auditor/location/<?= $location['location_id'] ?>"><?= htmlspecialchars($location['location_name']) ?></a></td>
                    <td><?= htmlspecialchars($location['region']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>auditor/location/<?= $location['location_id'] ?>" class="btn btn-sm btn-primary">Edit Seasonal Rules</a>
                        <a href="<?= BASE_URL ?>auditor/deleteLocation/<?= $location['location_id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this location?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
