<?php
header('Content-Type: application/json');

// Database configuration
$host = 'localhost';
$dbname = 'barangay_db';
$username = 'root';
$password = '';

try {
    // Create database connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get purok_id from query string
    $purokId = isset($_GET['purok_id']) ? intval($_GET['purok_id']) : 0;

    if ($purokId <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid purok ID'
        ]);
        exit;
    }

    // Fetch purok officials
    $stmt = $pdo->prepare("
        SELECT 
            id,
            purok_id,
            full_name,
            position,
            contact_number,
            created_at
        FROM purok_officials
        WHERE purok_id = :purok_id
        ORDER BY 
            FIELD(position, 'President', 'Vice President', 'Secretary', 'Treasurer', 'Auditor', 'P.I.O', 'Sgt. At Arms'),
            full_name
    ");
    
    $stmt->execute(['purok_id' => $purokId]);
    $officials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'officials' => $officials
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>
