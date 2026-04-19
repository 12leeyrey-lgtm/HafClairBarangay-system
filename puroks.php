<?php
$page_title = 'Purok Information - Sikatuna';
require_once 'includes/header.php';

$puroks = $conn->query("SELECT * FROM puroks ORDER BY id");
?>

<div class="puroks-container">
    <?php while ($purok = $puroks->fetch_assoc()): ?>
        <div class="purok-card">
            <div class="purok-header">
                <h2><i class="fas fa-map-pin"></i> <?php echo htmlspecialchars($purok['purok_name']); ?></h2>
                <span class="purok-households"><?php echo $purok['households']; ?> Households</span>
            </div>
            
            <div class="purok-body">
                <h3>Sanitation & Water Access</h3>
                <div class="stats-list">
                    <div class="stat-item">
                        <span class="stat-label">Safe Water Supply</span>
                        <span class="stat-value"><?php echo $purok['households_with_water']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Doubtful Water Source</span>
                        <span class="stat-value warning"><?php echo $purok['households_doubtful_water']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Basic Sanitation Facility</span>
                        <span class="stat-value success"><?php echo $purok['households_sanitation']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Unsanitary</span>
                        <span class="stat-value danger"><?php echo $purok['households_unsanitary']; ?></span>
                    </div>
                </div>
                
                <h3>Toilet Facilities</h3>
                <div class="stats-list">
                    <div class="stat-item">
                        <span class="stat-label">Pour/Flush Toilet</span>
                        <span class="stat-value"><?php echo $purok['households_flush_toilet']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Ventilated Pit Latrine</span>
                        <span class="stat-value"><?php echo $purok['households_pit_latrine']; ?></span>
                    </div>
                </div>
                
                <h3>Other Data</h3>
                <div class="stats-list">
                    <div class="stat-item">
                        <span class="stat-label">Solid Waste Management</span>
                        <span class="stat-value"><?php echo $purok['households_solid_waste']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Complete Sanitation</span>
                        <span class="stat-value success"><?php echo $purok['households_complete_sanitation']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">Government Employees</span>
                        <span class="stat-value"><?php echo $purok['government_employees']; ?></span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-label">PCA Coconut Land (hectares)</span>
                        <span class="stat-value"><?php echo $purok['pca_hectares']; ?></span>
                    </div>
                </div>
                
                <div class="view-officials-btn">
                    <a href="purok-officials.php?id=<?php echo $purok['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-users"></i> View Purok Officials
                    </a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<style>
.puroks-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
}

.purok-card {
    background: var(--card-bg);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.purok-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: var(--text-white);
    padding: 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.purok-header h2 {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 1.5rem;
}

.purok-households {
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 15px;
    border-radius: var(--radius-md);
    font-weight: 600;
}

.purok-body {
    padding: 25px;
}

.purok-body h3 {
    font-size: 1.1rem;
    color: var(--text-primary);
    margin: 20px 0 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid var(--border-color);
}

.purok-body h3:first-child {
    margin-top: 0;
}

.stats-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.stat-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px;
    background: var(--bg-color);
    border-radius: var(--radius-sm);
}

.stat-label {
    font-size: 0.85rem;
    color: var(--text-secondary);
}

.stat-value {
    font-size: 1.25rem;
    font-weight: 700;
    color: var(--text-primary);
}

.stat-value.success { color: var(--secondary-color); }
.stat-value.warning { color: var(--accent-color); }
.stat-value.danger { color: var(--danger-color); }

.view-officials-btn {
    margin-top: 20px;
    text-align: center;
}

.btn-sm {
    padding: 10px 20px;
    font-size: 0.9rem;
}

@media (max-width: 768px) {
    .puroks-container {
        grid-template-columns: 1fr;
    }
    
    .stats-list {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
