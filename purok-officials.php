<?php
$page_title = 'Purok Officials - Sikatuna';
require_once 'includes/header.php';

$purok_id = isset($_GET['id']) ? (int)$_GET['id'] : 1;
$stmt = $conn->prepare("SELECT * FROM puroks WHERE id = ?");
$stmt->bind_param("i", $purok_id);
$stmt->execute();
$purok = $stmt->get_result()->fetch_assoc();

$officials = $conn->query("SELECT * FROM purok_officials WHERE purok_id = $purok_id ORDER BY 
    FIELD(position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'Sgt. At Arms', 'P.I.O')");
?>

<div class="page-header">
    <a href="puroks.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Back to Puroks
    </a>
    <h2><?php echo htmlspecialchars($purok['purok_name']); ?> Officials</h2>
</div>

<div class="card">
    <div class="card-body">
        <div class="officials-grid">
            <?php while ($official = $officials->fetch_assoc()): ?>
                <div class="official-detail-card">
                    <div class="official-icon-large">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="official-details">
                        <h3><?php echo htmlspecialchars($official['full_name']); ?></h3>
                        <p class="position-badge"><?php echo htmlspecialchars($official['position']); ?></p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<style>
.page-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.page-header h2 {
    font-size: 1.75rem;
    color: var(--text-primary);
}

.btn-secondary {
    background: var(--text-secondary);
    color: var(--text-white);
}

.btn-secondary:hover {
    background: var(--text-primary);
}

.officials-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.official-detail-card {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 25px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.official-detail-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.official-icon-large {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, var(--primary-color), var(--purple-color));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-white);
    font-size: 1.75rem;
}

.official-details h3 {
    font-size: 1.1rem;
    color: var(--text-primary);
    margin-bottom: 8px;
}

.position-badge {
    display: inline-block;
    padding: 6px 15px;
    background: var(--primary-color);
    color: var(--text-white);
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
}
</style>

<?php require_once 'includes/footer.php'; ?>
