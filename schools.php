<?php
$page_title = 'Schools - Sikatuna';
require_once 'includes/header.php';

$elementary = $conn->query("SELECT * FROM school_staff_elementary WHERE status = 'Active' ORDER BY
    FIELD(position, 'School Head', 'Kinder Adviser', 'Grade 1-2 Adviser', 'Grade 3-4 Adviser', 'Grade 5-6 Adviser', 'Subject Teacher'), id");

$highschool = $conn->query("SELECT * FROM school_staff_highschool WHERE status = 'Active' ORDER BY
    FIELD(position, 'Principal', 'Grade 7 Adviser', 'Grade 8 Adviser', 'Grade 9 Adviser', 'Grade 10 Adviser', 'Subject Teacher'), id");

$elem_count = $elementary->num_rows;
$hs_count = $highschool->num_rows;
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <i class="fas fa-school"></i>
        </div>
        <div class="stat-info">
            <h3>2</h3>
            <p>Total Schools</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <i class="fas fa-chalkboard-teacher"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $elem_count; ?></h3>
            <p>Elementary Staff</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $hs_count; ?></h3>
            <p>High School Staff</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $elem_count + $hs_count; ?></h3>
            <p>Total Teaching Staff</p>
        </div>
    </div>
</div>

<!-- Elementary School -->
<div class="card mb-20">
    <div class="card-header">
        <h2><i class="fas fa-book-reader"></i> Sikatuna Elementary School</h2>
        <span class="school-badge">
            <i class="fas fa-users"></i>
            <?php echo $elem_count; ?> Staff Members
        </span>
    </div>
    <div class="card-body">
        <div class="staff-grid">
            <?php
            $elementary->data_seek(0);
            while ($row = $elementary->fetch_assoc()):
            ?>
                <div class="staff-card">
                    <div class="staff-icon elementary">
                        <?php
                        $icon = 'fa-chalkboard-teacher';
                        if ($row['position'] === 'School Head') $icon = 'fa-user-tie';
                        elseif (strpos($row['position'], 'Adviser') !== false) $icon = 'fa-book-open';
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <div class="staff-info">
                        <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
                        <p class="staff-position"><?php echo htmlspecialchars($row['position']); ?></p>
                        <span class="school-tag elementary-tag">Elementary</span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<!-- High School -->
<div class="card">
    <div class="card-header">
        <h2><i class="fas fa-graduation-cap"></i> Sikatuna National High School</h2>
        <span class="school-badge">
            <i class="fas fa-users"></i>
            <?php echo $hs_count; ?> Staff Members
        </span>
    </div>
    <div class="card-body">
        <div class="staff-grid">
            <?php
            $highschool->data_seek(0);
            while ($row = $highschool->fetch_assoc()):
            ?>
                <div class="staff-card">
                    <div class="staff-icon highschool">
                        <?php
                        $icon = 'fa-chalkboard-teacher';
                        if ($row['position'] === 'Principal') $icon = 'fa-user-tie';
                        elseif (strpos($row['position'], 'Adviser') !== false) $icon = 'fa-book-open';
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                    </div>
                    <div class="staff-info">
                        <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
                        <p class="staff-position"><?php echo htmlspecialchars($row['position']); ?></p>
                        <span class="school-tag highschool-tag">High School</span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<style>
.school-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    background: var(--bg-secondary);
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--text-primary);
}

.staff-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

.staff-card {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px;
    background: var(--bg-color);
    border-radius: var(--radius-md);
    transition: all 0.3s ease;
}

.staff-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
}

.staff-icon {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-white);
    font-size: 1.25rem;
    flex-shrink: 0;
}

.staff-icon.elementary {
    background: linear-gradient(135deg, #10b981, #059669);
}

.staff-icon.highschool {
    background: linear-gradient(135deg, #6366f1, #4f46e5);
}

.staff-info {
    flex: 1;
}

.staff-info h3 {
    font-size: 1rem;
    color: var(--text-primary);
    margin-bottom: 5px;
}

.staff-position {
    color: var(--text-secondary);
    font-size: 0.85rem;
    margin-bottom: 8px;
}

.school-tag {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 10px;
    font-size: 0.7rem;
    font-weight: 600;
}

.elementary-tag {
    background: #d1fae5;
    color: #065f46;
}

.highschool-tag {
    background: #e0e7ff;
    color: #3730a3;
}

@media (max-width: 768px) {
    .staff-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
