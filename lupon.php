<?php
$page_title = 'Lupong Tagapamayapa - Sikatuna';
require_once 'includes/header.php';

$lupon = $conn->query("SELECT * FROM lupong_tagapamayapa WHERE status = 'Active' ORDER BY
    FIELD(position, 'Chairman', 'Secretary', 'Member'), id");
?>

<div class="stats-grid">
    <?php
    $lupon_count = $lupon->num_rows;
    ?>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-balance-scale"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $lupon_count; ?></h3>
            <p>Lupon Members</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-gavel"></i>
        </div>
        <div class="stat-info">
            <h3>1</h3>
            <p>Lupon Chairman</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-handshake"></i>
        </div>
        <div class="stat-info">
            <h3>Peace & Order</h3>
            <p>Primary Function</p>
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
        <h2><i class="fas fa-balance-scale"></i> Lupong Tagapamayapa Members</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Position</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    $lupon->data_seek(0);
                    while ($row = $lupon->fetch_assoc()):
                    ?>
                        <tr>
                            <td><?php echo $counter++; ?></td>
                            <td>
                                <div class="name-cell">
                                    <i class="fas fa-user-tie"></i>
                                    <?php echo htmlspecialchars($row['full_name']); ?>
                                </div>
                            </td>
                            <td>
                                <span class="position-badge <?php echo strtolower($row['position']); ?>">
                                    <i class="fas <?php echo $row['position'] === 'Chairman' ? 'fa-star' : ($row['position'] === 'Secretary' ? 'fa-file-alt' : 'fa-user'); ?>"></i>
                                    <?php echo htmlspecialchars($row['position']); ?>
                                </span>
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

.position-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}

.position-badge.chairman {
    background: #fef3c7;
    color: #92400e;
}

.position-badge.secretary {
    background: #dbeafe;
    color: #1e40af;
}

.position-badge.member {
    background: var(--bg-secondary);
    color: var(--text-primary);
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
