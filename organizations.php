<?php
$page_title = 'Organizations - Sikatuna';
require_once 'includes/header.php';

$organizations = $conn->query("SELECT * FROM organizations ORDER BY id");
?>

<div class="stats-grid">
    <?php
    $total_members = 0;
    $orgs_array = [];
    while ($org = $organizations->fetch_assoc()) {
        $orgs_array[] = $org;
        $total_members += $org['member_count'];
    }
    ?>
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-people-carry"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($orgs_array); ?></h3>
            <p>Total Organizations</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($total_members); ?></h3>
            <p>Total Members</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($total_members / count($orgs_array), 0); ?></h3>
            <p>Avg. Members per Org</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-trophy"></i>
        </div>
        <div class="stat-info">
            <h3><?php
                $largest = max(array_column($orgs_array, 'member_count'));
                echo number_format($largest);
            ?></h3>
            <p>Largest Organization</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-people-carry"></i> Barangay Organizations</h2>
    </div>
    <div class="card-body">
        <div class="org-grid">
            <?php foreach ($orgs_array as $org): ?>
                <div class="org-card">
                    <div class="org-icon">
                        <?php
                        $icon = 'fa-users';
                        if ($org['org_name'] === 'Senior Citizens') $icon = 'fa-user-clock';
                        elseif ($org['org_name'] === 'Kalipi') $icon = 'fa-feather-alt';
                        elseif ($org['org_name'] === '4Ps') $icon = 'fa-hand-holding-heart';
                        elseif ($org['org_name'] === 'Farmers') $icon = 'fa-tractor';
                        elseif ($org['org_name'] === 'PCA') $icon = 'fa-seedling';
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <div class="org-info">
                        <h3><?php echo htmlspecialchars($org['org_name']); ?></h3>
                        <p class="member-count">
                            <i class="fas fa-user-friends"></i>
                            <?php echo number_format($org['member_count']); ?> Members
                        </p>
                        <div class="member-bar">
                            <div class="member-fill" style="width: <?php echo ($org['member_count'] / max(array_column($orgs_array, 'member_count'))) * 100; ?>%"></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<style>
.org-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.org-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.org-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.org-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-white);
    font-size: 1.5rem;
    flex-shrink: 0;
}

.org-info {
    flex: 1;
}

.org-info h3 {
    font-size: 1.1rem;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.member-count {
    color: var(--text-secondary);
    font-size: 0.9rem;
    margin-bottom: 12px;
}

.member-count i {
    color: var(--primary-color);
    margin-right: 5px;
}

.member-bar {
    height: 8px;
    background: var(--bg-secondary);
    border-radius: 4px;
    overflow: hidden;
}

.member-fill {
    height: 100%;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
    transition: width 0.5s ease;
}

@media (max-width: 768px) {
    .org-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
