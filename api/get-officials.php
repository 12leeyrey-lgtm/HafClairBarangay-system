<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) {
    case 'all':
        $data['current'] = [];
        $result = $conn->query("SELECT * FROM officials WHERE status = 'Active' ORDER BY FIELD(position, 'Punong Barangay', 'Barangay Kagawad', 'SK Chairman', 'IPMR', 'Barangay Secretary', 'Barangay Treasurer')");
        while($row = $result->fetch_assoc()) {
            $data['current'][] = $row;
        }
        
        $data['previous'] = [];
        $result = $conn->query("SELECT * FROM officials WHERE status = 'Inactive' ORDER BY term_start DESC");
        while($row = $result->fetch_assoc()) {
            $data['previous'][] = $row;
        }
        
        echo json_encode($data);
        break;
        
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>
