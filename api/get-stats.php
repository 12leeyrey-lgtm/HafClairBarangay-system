<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'dashboard':
        $data = [];
        
        // Demographics
        $result = $conn->query("SELECT * FROM demographics LIMIT 1");
        $data['demographics'] = $result->fetch_assoc();
        
        // Active officials count
        $result = $conn->query("SELECT COUNT(*) as total FROM officials WHERE status = 'Active'");
        $data['active_officials'] = $result->fetch_assoc()['total'];
        
        // Puroks
        $result = $conn->query("SELECT purok_name, households FROM puroks ORDER BY id");
        $data['puroks'] = [];
        while($row = $result->fetch_assoc()) {
            $data['puroks'][] = $row;
        }
        
        // Age distribution
        $result = $conn->query("SELECT * FROM age_distribution ORDER BY id");
        $data['age_distribution'] = [];
        while($row = $result->fetch_assoc()) {
            $data['age_distribution'][] = $row;
        }
        
        // Organizations
        $result = $conn->query("SELECT * FROM organizations ORDER BY member_count DESC");
        $data['organizations'] = [];
        while($row = $result->fetch_assoc()) {
            $data['organizations'][] = $row;
        }
        
        // Infrastructure
        $result = $conn->query("SELECT * FROM infrastructure WHERE quantity > 0 ORDER BY facility_type");
        $data['infrastructure'] = [];
        while($row = $result->fetch_assoc()) {
            $data['infrastructure'][] = $row;
        }
        
        echo json_encode($data);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>
