<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'all':
        $data = [];
        
        // Demographics
        $result = $conn->query("SELECT * FROM demographics LIMIT 1");
        $data['demographics'] = $result->fetch_assoc();
        
        // Age distribution
        $result = $conn->query("SELECT * FROM age_distribution ORDER BY id");
        $data['age_distribution'] = [];
        while($row = $result->fetch_assoc()) {
            $data['age_distribution'][] = $row;
        }
        
        echo json_encode($data);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>
