<?php
header('Content-Type: application/json');
require_once '../includes/config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$purok_id = isset($_GET['purok_id']) ? (int)$_GET['purok_id'] : 0;

switch($action) {
    case 'all':
        $data = [];
        $result = $conn->query("SELECT * FROM puroks ORDER BY id");
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode($data);
        break;
    
    case 'single':
        if($id > 0) {
            $stmt = $conn->prepare("SELECT * FROM puroks WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            echo json_encode($result->fetch_assoc());
            $stmt->close();
        }
        break;
    
    case 'officials':
        if($purok_id > 0) {
            $data = [];
            $stmt = $conn->prepare("SELECT * FROM purok_officials WHERE purok_id = ? ORDER BY FIELD(position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'Sgt. At Arms', 'P.I.O')");
            $stmt->bind_param("i", $purok_id);
            $stmt->execute();
            $result = $stmt->get_result();
            while($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            echo json_encode($data);
            $stmt->close();
        }
        break;
    
    default:
        echo json_encode(['error' => 'Invalid action']);
        break;
}

$conn->close();
?>
