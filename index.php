<?php
$page_title = 'Dashboard - Barangay Sikatuna';
require_once 'includes/header.php';

// Get statistics
$stats = [];

// Population
$demo_result = $conn->query("SELECT * FROM demographics LIMIT 1");
if ($demo_result->num_rows > 0) {
    $stats['demographics'] = $demo_result->fetch_assoc();
}

// Officials count
$result = $conn->query("SELECT COUNT(*) as total FROM officials WHERE status = 'Active'");
$stats['active_officials'] = $result->fetch_assoc()['total'];

// Households by purok
$result = $conn->query("SELECT purok_name, households FROM puroks ORDER BY id");
$stats['puroks'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['puroks'][] = $row;
}

// Age distribution
$result = $conn->query("SELECT * FROM age_distribution ORDER BY id");
$stats['age_distribution'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['age_distribution'][] = $row;
}

// Organizations
$result = $conn->query("SELECT * FROM organizations ORDER BY member_count DESC");
$stats['organizations'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['organizations'][] = $row;
}

// Infrastructure
$result = $conn->query("SELECT * FROM infrastructure WHERE quantity > 0 ORDER BY facility_type");
$stats['infrastructure'] = [];
while ($row = $result->fetch_assoc()) {
    $stats['infrastructure'][] = $row;
}
?>

<!-- Statistics Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($stats['demographics']['total_population'] ?? 0); ?></h3>
            <p>Total Population</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-home"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($stats['demographics']['total_households'] ?? 0); ?></h3>
            <p>Total Households</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-users-cog"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $stats['active_officials']; ?></h3>
            <p>Active Officials</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-map"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo count($stats['puroks']); ?></h3>
            <p>Puroks</p>
        </div>
    </div>
</div>

<!-- Main Grid -->
<div class="dashboard-grid">
    <!-- Google Map -->
    <div class="card full-width">
        <div class="card-header">
            <h2><i class="fas fa-map-marked-alt"></i> Barangay Sikatuna Location</h2>
        </div>
        <div class="card-body">
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15823.5!2d123.45!3d7.75!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sBarangay+Sikatuna%2C+Guipos%2C+Zamboanga+del+Sur!5e0!3m2!1sen!2sph!4v1234567890"
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="google-map">
                </iframe>
                <div class="map-info">
                    <div class="map-details">
                        <h3><i class="fas fa-location-dot"></i> Barangay Sikatuna</h3>
                        <p>Guipos, Zamboanga Del Sur</p>
                        <div class="map-stats">
                            <span><i class="fas fa-ruler"></i> 1.98 sq km land area</span>
                            <span><i class="fas fa-road"></i> 2.55 km from Población</span>
                        </div>
                    </div>
                    <a href="https://www.google.com/maps/search/Barangay+Sikatuna+Guipos+Zamboanga+Del+Sur" target="_blank" class="btn btn-primary">
                        <i class="fas fa-external-link-alt"></i> Open in Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Barangay Info -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-info-circle"></i> Barangay Information</h2>
        </div>
        <div class="card-body">
            <table class="info-table">
                <tr>
                    <th>Barangay Name</th>
                    <td>Sikatuna</td>
                </tr>
                <tr>
                    <th>Municipality</th>
                    <td>Guipos</td>
                </tr>
                <tr>
                    <th>Province</th>
                    <td>Zamboanga Del Sur</td>
                </tr>
                <tr>
                    <th>Total Land Area</th>
                    <td><?php echo $stats['demographics']['total_land_area_sqkm'] ?? 'N/A'; ?> sq km</td>
                </tr>
                <tr>
                    <th>Distance from Población</th>
                    <td><?php echo $stats['demographics']['distance_from_poblacion_km'] ?? 'N/A'; ?> km</td>
                </tr>
            </table>
        </div>
    </div>
    
    <!-- Population by Gender -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-venus-mars"></i> Population by Gender</h2>
        </div>
        <div class="card-body">
            <div class="gender-chart">
                <div class="gender-item">
                    <div class="gender-bar" style="width: <?php echo ($stats['demographics']['male_population'] ?? 0) / 10; ?>%">
                        <span><?php echo number_format($stats['demographics']['male_population'] ?? 0); ?></span>
                    </div>
                    <p><i class="fas fa-male"></i> Male</p>
                </div>
                <div class="gender-item">
                    <div class="gender-bar female" style="width: <?php echo ($stats['demographics']['female_population'] ?? 0) / 10; ?>%">
                        <span><?php echo number_format($stats['demographics']['female_population'] ?? 0); ?></span>
                    </div>
                    <p><i class="fas fa-female"></i> Female</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Household Distribution -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-home"></i> Households by Purok</h2>
        </div>
        <div class="card-body">
            <?php foreach ($stats['puroks'] as $purok): ?>
                <div class="purok-item">
                    <div class="purok-name"><?php echo htmlspecialchars($purok['purok_name']); ?></div>
                    <div class="purok-count"><?php echo $purok['households']; ?> households</div>
                </div>
            <?php endforeach; ?>
            <div class="purok-item total">
                <div class="purok-name"><strong>Total</strong></div>
                <div class="purok-count"><strong><?php echo $stats['demographics']['total_households'] ?? 0; ?> households</strong></div>
            </div>
        </div>
    </div>
    
    <!-- Age Distribution -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-chart-bar"></i> Age Distribution</h2>
        </div>
        <div class="card-body">
            <div class="age-table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Age Range</th>
                            <th>Female</th>
                            <th>Male</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stats['age_distribution'] as $age): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($age['age_range']); ?></td>
                                <td><?php echo $age['female_count']; ?></td>
                                <td><?php echo $age['male_count']; ?></td>
                                <td><strong><?php echo $age['total_count']; ?></strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Organizations -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-people-carry"></i> Organizations</h2>
        </div>
        <div class="card-body">
            <?php foreach ($stats['organizations'] as $org): ?>
                <div class="org-item">
                    <div class="org-name"><?php echo htmlspecialchars($org['org_name']); ?></div>
                    <div class="org-members"><?php echo $org['member_count']; ?> members</div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <!-- Infrastructure -->
    <div class="card">
        <div class="card-header">
            <h2><i class="fas fa-building"></i> Infrastructure</h2>
        </div>
        <div class="card-body">
            <div class="infra-grid">
                <?php foreach ($stats['infrastructure'] as $infra): ?>
                    <div class="infra-item">
                        <i class="fas fa-<?php 
                            echo match(true) {
                                stripos($infra['facility_type'], 'court') !== false => 'basketball-ball',
                                stripos($infra['facility_type'], 'hall') !== false => 'building',
                                stripos($infra['facility_type'], 'school') !== false => 'school',
                                stripos($infra['facility_type'], 'health') !== false => 'hospital',
                                stripos($infra['facility_type'], 'church') !== false => 'church',
                                stripos($infra['facility_type'], 'evacuation') !== false => 'warehouse',
                                default => 'building'
                            };
                        ?>"></i>
                        <div>
                            <strong><?php echo htmlspecialchars($infra['facility_type']); ?></strong>
                            <span><?php echo $infra['quantity']; ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
