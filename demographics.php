<?php
$page_title = 'Demographics - Sikatuna';
require_once 'includes/header.php';

$demo = $conn->query("SELECT * FROM demographics LIMIT 1")->fetch_assoc();
$age_dist = $conn->query("SELECT * FROM age_distribution ORDER BY id");
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($demo['total_population']); ?></h3>
            <p>Total Population</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-male"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($demo['male_population']); ?></h3>
            <p>Male Population</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-female"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($demo['female_population']); ?></h3>
            <p>Female Population</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-home"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($demo['total_households']); ?></h3>
            <p>Total Households</p>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-map"></i> Location Details</h2>
        </div>
        <div class="card-body">
            <table class="info-table">
                <tr><th>Barangay</th><td>Sikatuna</td></tr>
                <tr><th>Municipality</th><td>Guipos</td></tr>
                <tr><th>Province</th><td>Zamboanga Del Sur</td></tr>
                <tr><th>Total Land Area</th><td><?php echo $demo['total_land_area_sqkm']; ?> sq km (<?php echo $demo['total_land_area_sqkm'] * 100; ?> hectares)</td></tr>
                <tr><th>Distance from Población</th><td><?php echo $demo['distance_from_poblacion_km']; ?> km</td></tr>
            </table>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-pie"></i> Special Groups</h2>
        </div>
        <div class="card-body">
            <div class="special-groups">
                <div class="group-item">
                    <i class="fas fa-hand-holding-heart"></i>
                    <div>
                        <h4>4Ps Beneficiaries</h4>
                        <span class="count"><?php echo $demo['four_ps_beneficiaries']; ?></span>
                    </div>
                </div>
                <div class="group-item">
                    <i class="fas fa-feather-alt"></i>
                    <div>
                        <h4>Indigenous Peoples</h4>
                        <span class="count"><?php echo $demo['indigenous_peoples']; ?></span>
                    </div>
                </div>
                <div class="group-item">
                    <i class="fas fa-accessible-icon"></i>
                    <div>
                        <h4>Persons with Disabilities</h4>
                        <span class="count"><?php echo $demo['persons_with_disabilities']; ?></span>
                    </div>
                </div>
                <div class="group-item">
                    <i class="fas fa-user-clock"></i>
                    <div>
                        <h4>Senior Citizens</h4>
                        <span class="count"><?php echo $demo['senior_citizens']; ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-house-user"></i> Household Ownership</h2>
        </div>
        <div class="card-body">
            <div class="ownership-bars">
                <div class="ownership-item">
                    <span>Owned</span>
                    <div class="bar-container">
                        <div class="bar" style="width: <?php echo ($demo['households_owned'] / $demo['total_households']) * 100; ?>%"></div>
                    </div>
                    <span class="bar-value"><?php echo $demo['households_owned']; ?></span>
                </div>
                <div class="ownership-item">
                    <span>Rented</span>
                    <div class="bar-container">
                        <div class="bar rented" style="width: <?php echo ($demo['households_rented'] / $demo['total_households']) * 100; ?>%"></div>
                    </div>
                    <span class="bar-value"><?php echo $demo['households_rented']; ?></span>
                </div>
                <div class="ownership-item">
                    <span>Shared</span>
                    <div class="bar-container">
                        <div class="bar shared" style="width: <?php echo ($demo['households_shared'] / $demo['total_households']) * 100; ?>%"></div>
                    </div>
                    <span class="bar-value"><?php echo $demo['households_shared']; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-bolt"></i> Electricity Access</h2>
        </div>
        <div class="card-body">
            <div class="electricity-stats">
                <div class="elec-item">
                    <div class="elec-label">With Electricity</div>
                    <div class="elec-bar">
                        <div class="elec-fill success" style="width: <?php echo ($demo['households_with_electricity'] / $demo['total_households']) * 100; ?>%">
                            <?php echo $demo['households_with_electricity']; ?>
                        </div>
                    </div>
                </div>
                <div class="elec-item">
                    <div class="elec-label">Without Electricity</div>
                    <div class="elec-bar">
                        <div class="elec-fill danger" style="width: <?php echo ($demo['households_without_electricity'] / $demo['total_households']) * 100; ?>%">
                            <?php echo $demo['households_without_electricity']; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-home"></i> Housing Types</h2>
        </div>
        <div class="card-body">
            <div class="housing-grid">
                <div class="housing-item">
                    <i class="fas fa-building"></i>
                    <h4>Concrete Houses</h4>
                    <span class="count"><?php echo $demo['concrete_houses']; ?></span>
                </div>
                <div class="housing-item">
                    <i class="fas fa-warehouse"></i>
                    <h4>Semi Concrete</h4>
                    <span class="count"><?php echo $demo['semi_concrete_houses']; ?></span>
                </div>
                <div class="housing-item">
                    <i class="fas fa-home"></i>
                    <h4>Wooden/Lightweight</h4>
                    <span class="count"><?php echo $demo['wooden_houses']; ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-water"></i> Land & Water Forms</h2>
        </div>
        <div class="card-body">
            <div class="land-water-grid">
                <div class="lw-item"><i class="fas fa-mountain"></i> Valleys</div>
                <div class="lw-item"><i class="fas fa-tint"></i> Spring</div>
                <div class="lw-item"><i class="fas fa-cliff"></i> Cliffs</div>
                <div class="lw-item"><i class="fas fa-water"></i> Falls</div>
                <div class="lw-item"><i class="fas fa-tree"></i> Palms</div>
                <div class="lw-item"><i class="fas fa-stream"></i> Creek</div>
            </div>
        </div>
    </div>
</div>

<style>
.special-groups {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.group-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
}

.group-item i {
    font-size: 2rem;
    color: var(--primary-color);
}

.group-item h4 {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 5px;
}

.group-item .count {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--text-primary);
}

.ownership-bars {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.ownership-item {
    display: grid;
    grid-template-columns: 100px 1fr 50px;
    align-items: center;
    gap: 15px;
}

.bar-container {
    height: 30px;
    background: var(--bg-color);
    border-radius: var(--radius-sm);
    overflow: hidden;
}

.bar {
    height: 100%;
    background: var(--primary-color);
    transition: width 0.5s ease;
}

.bar.rented { background: var(--accent-color); }
.bar.shared { background: var(--purple-color); }

.bar-value {
    font-weight: 700;
    text-align: right;
}

.electricity-stats {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.elec-item {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.elec-label {
    font-weight: 500;
    color: var(--text-primary);
}

.elec-bar {
    height: 40px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    overflow: hidden;
}

.elec-fill {
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 15px;
    color: var(--text-white);
    font-weight: 600;
    transition: width 0.5s ease;
}

.elec-fill.success { background: var(--secondary-color); }
.elec-fill.danger { background: var(--danger-color); }

.housing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.housing-item {
    text-align: center;
    padding: 25px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
}

.housing-item i {
    font-size: 2.5rem;
    color: var(--primary-color);
    margin-bottom: 10px;
}

.housing-item h4 {
    font-size: 0.85rem;
    color: var(--text-secondary);
    margin-bottom: 8px;
}

.housing-item .count {
    font-size: 2rem;
    font-weight: 700;
    color: var(--text-primary);
}

.land-water-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
}

.lw-item {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 20px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    color: var(--text-secondary);
}

.lw-item i {
    color: var(--primary-color);
}

@media (max-width: 768px) {
    .special-groups,
    .housing-grid,
    .land-water-grid {
        grid-template-columns: 1fr;
    }
    
    .ownership-item {
        grid-template-columns: 1fr;
        text-align: center;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
