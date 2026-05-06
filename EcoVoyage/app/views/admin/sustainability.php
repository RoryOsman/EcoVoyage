<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h2>Global Sustainability Report</h2>
        <p class="text-muted">Aggregated environmental and social impact data</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center border-success h-100">
            <div class="card-body">
                <i class="bi bi-cloud-check fs-1 text-success mb-3"></i>
                <h3 class="card-title text-success"><?= number_format($totalCo2, 2) ?> kg</h3>
                <p class="card-text">Total CO2 Offset</p>
                <p class="text-muted small">Carbon offset from all completed bookings</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center border-primary h-100">
            <div class="card-body">
                <i class="bi bi-people fs-1 text-primary mb-3"></i>
                <h3 class="card-title text-primary"><?= $localJobs ?></h3>
                <p class="card-text">Local Jobs Supported</p>
                <p class="text-muted small">Local guides employed through eco-tours</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center border-info h-100">
            <div class="card-body">
                <i class="bi bi-leaf fs-1 text-info mb-3"></i>
                <h3 class="card-title text-info"><?= $ecoTours ?></h3>
                <p class="card-text">Eco-Friendly Tours</p>
                <p class="text-muted small">Active tours with local hiring practices</p>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Carbon Footprint Summary</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td><strong>Total Carbon Footprint</strong></td>
                            <td class="text-end"><?= number_format($totalFootprint, 2) ?> kg CO2</td>
                        </tr>
                        <tr>
                            <td><strong>Total Carbon Offset</strong></td>
                            <td class="text-success"><?= number_format($totalCo2, 2) ?> kg CO2</td>
                        </tr>
                        <tr>
                            <td><strong>Net Footprint</strong></td>
                            <td class="text-end"><?= number_format($totalFootprint - $totalCo2, 2) ?> kg CO2</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="mb-0">Active Engagement</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tbody>
                        <tr>
                            <td><strong>Active Eco-Friendly Tours</strong></td>
                            <td class="text-end"><?= $ecoTours ?></td>
                        </tr>
                        <tr>
                            <td><strong>Active Guides with Completed Tours</strong></td>
                            <td class="text-end"><?= $activeGuides ?></td>
                        </tr>
                        <tr>
                            <td><strong>Local Jobs Supported</strong></td>
                            <td class="text-end"><?= $localJobs ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Sustainability by Country</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>Country</th>
                                <th>Total CO2 Offset (kg)</th>
                                <th>Completed Bookings</th>
                                <th>Active Guides</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($byCountry as $row): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($row['country']) ?></strong></td>
                                <td class="text-success"><?= number_format($row['total_co2'], 2) ?></td>
                                <td><?= $row['completed_bookings'] ?></td>
                                <td><?= $row['active_guides'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($byCountry)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No sustainability data available.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
