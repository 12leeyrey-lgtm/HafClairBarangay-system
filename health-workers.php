<?php
$page_title = 'Barangay Health Workers - Sikatuna';
require_once 'includes/header.php';

$health_workers = $conn->query("SELECT * FROM health_workers WHERE status = 'Active' ORDER BY purok_assigned, id");
?>

<div class="stats-grid">
    <?php
    $hw_count = $health_workers->num_rows;
    $puroks_covered = $conn->query("SELECT COUNT(DISTINCT purok_assigned) as cnt FROM health_workers WHERE purok_assigned IS NOT NULL")->fetch_assoc()['cnt'];
    $bhw_count = $conn->query("SELECT COUNT(*) as cnt FROM health_workers WHERE position = 'BHW'")->fetch_assoc()['cnt'];
    $other_count = $hw_count - $bhw_count;
    ?>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-heartbeat"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $hw_count; ?></h3>
            <p>Total Health Workers</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-user-nurse"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $bhw_count; ?></h3>
            <p>Barangay Health Workers</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-map-marked-alt"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $puroks_covered; ?></h3>
            <p>Puroks Covered</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-briefcase"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $other_count; ?></h3>
            <p>Other Positions</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-heartbeat"></i> Barangay Health Workers</h2>
    </div>
    <div class="card-body">
        <div class="hw-grid">
            <?php
            $health_workers->data_seek(0);
            while ($row = $health_workers->fetch_assoc()):
            ?>
                <div class="hw-card">
                    <div class="hw-icon">
                        <?php
                        $icon = 'fa-user-nurse';
                        if ($row['position'] === 'BNS') $icon = 'fa-stethoscope';
                        elseif ($row['position'] === 'BS1') $icon = 'fa-medkit';
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <div class="hw-info">
                        <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
                        <p class="hw-position">
                            <i class="fas fa-id-badge"></i>
                            <?php echo htmlspecialchars($row['position']); ?>
                        </p>
                        <p class="hw-purok">
                            <i class="fas fa-map-pin"></i>
                            <?php echo $row['purok_assigned'] ? htmlspecialchars($row['purok_assigned']) : 'Barangay-wide'; ?>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<style>
.hw-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.hw-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.hw-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.hw-icon {
    width: 55px;
    height: 55px;
    background: linear-gradient(135deg, #ef4444, #f97316);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-white);
    font-size: 1.3rem;
    flex-shrink: 0;
}

.hw-info {
    flex: 1;
}

.hw-info h3 {
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.hw-position,
.hw-purok {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 5px;
}

.hw-position i {
    color: #ef4444;
}

.hw-purok i {
    color: var(--primary-color);
}

@media (max-width: 768px) {
    .hw-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
