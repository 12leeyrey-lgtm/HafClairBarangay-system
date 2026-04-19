<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$table = isset($_GET['table']) ? $_GET['table'] : '';

$allowed_tables = ['organizations', 'barangay_tanod', 'lupong_tagapamayapa', 'health_workers', 'school_staff_elementary', 'school_staff_highschool'];

if(in_array($table, $allowed_tables)) {
    $result = $conn->query("SELECT * FROM $table ORDER BY id");
    $data = [];
    while($row = $result->fetch_assoc()) {
        $data[] = $row;
    }
    echo json_encode($data);
} else {
    echo json_encode(['error' => 'Invalid table']);
}

$conn->close();
?>
