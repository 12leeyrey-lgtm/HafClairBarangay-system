<?php
$page_title = 'Barangay Officials - Sikatuna';
require_once 'includes/header.php';

// Get officials by term
$officials_current = $conn->query("SELECT * FROM officials WHERE status = 'Active' ORDER BY 
    FIELD(position, 'Punong Barangay', 'Barangay Kagawad', 'SK Chairman', 'IPMR', 'Barangay Secretary', 'Barangay Treasurer')");

$officials_previous = $conn->query("SELECT * FROM officials WHERE status = 'Inactive' ORDER BY term_start DESC");
?>

<!-- Current Officials -->
<div class="card mb-20">
    <div class="card-header">
        <h2><i class="fas fa-users-cog"></i> Current Officials (2023-2026)</h2>
    </div>
    <div class="card-body">
        <div class="officials-grid">
            <?php while ($official = $officials_current->fetch_assoc()): ?>
                <div class="official-card">
                    <div class="official-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="official-info">
                        <h3><?php echo htmlspecialchars($official['full_name']); ?></h3>
                        <p class="official-position"><?php echo htmlspecialchars($official['position']); ?></p>
                        <span class="badge badge-active"><?php echo $official['term_start'] . '-' . $official['term_end']; ?></span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- Previous Officials -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-history"></i> Previous Officials (2019-2023)</h2>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Position</th>
                        <th>Term</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($official = $officials_previous->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($official['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($official['position']); ?></td>
                            <td><?php echo $official['term_start'] . '-' . $official['term_end']; ?></td>
                            <td><span class="badge badge-inactive"><?php echo $official['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.officials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.official-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.official-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.official-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-white);
    font-size: 1.25rem;
}

.official-info h3 {
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.official-position {
    color: var(--primary-color);
    font-weight: 500;
    font-size: 0.85rem;
    margin-bottom: 8px;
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

.badge-inactive {
    background: #fee2e2;
    color: #991b1b;
}

.table-responsive {
    overflow-x: auto;
}
</style>

<?php require_once 'includes/footer.php'; ?>
