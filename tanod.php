<?php
$page_title = 'Barangay Tanod - Sikatuna';
require_once 'includes/header.php';

$tanod = $conn->query("SELECT * FROM barangay_tanod WHERE status = 'Active' ORDER BY id");
?>

<div class="stats-grid">
    <?php
    $tanod_count = $tanod->num_rows;
    ?>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-shield-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $tanod_count; ?></h3>
            <p>Active Tanod Members</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <div class="stat-info">
            <h3>3</h3>
            <p>Puroks Covered</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-clock"></i>
        </div>
        <div class="stat-info">
            <h3>24/7</h3>
            <p>Security Coverage</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="stat-info">
            <h3>100%</h3>
            <p>Active Status</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-shield-alt"></i> Barangay Tanod Roster</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Badge Number</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $tanod->data_seek(0);
                    while ($row = $tanod->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td>
                                <div class="name-cell">
                                    <i class="fas fa-user-shield"></i>
                                    <?php echo htmlspecialchars($row['full_name']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="badge-number">#<?php echo $row['badge_number'] ?? str_pad($counter - 1, 3, '0', STR_PAD_LEFT); ?></span>
                            </td>
                            <td>
                                <span class="badge badge-active"><?php echo $row['status']; ?></span>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}

.name-cell i {
    color: var(--primary-color);
}

.badge-number {
    display: inline-block;
    padding: 4px 12px;
    background: var(--bg-secondary);
    border-radius: 12px;
    font-weight: 600;
    color: var(--text-primary);
    font-size: 0.85rem;
}

.badge {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 600;
}

.badge-active {
    background: #d1fae5;
    color: #065f46;
}
</style>

<?php require_once 'includes/footer.php'; ?>
