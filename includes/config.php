<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'barangay_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8mb4");

// Session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Helper function to require login
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit();
    }
}

// Helper function to get current user
function getCurrentUser() {
    if (isLoggedIn()) {
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'full_name' => $_SESSION['full_name'],
            'role' => $_SESSION['role']
        ];
    }
    return null;
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}

// Helper function to sanitize input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}

// Helper function to generate certificate number
function generateCertificateNumber() {
    global $conn;
    $year = date('Y');
    $result = $conn->query("SELECT COUNT(*) as total FROM certificates WHERE YEAR(date_requested) = $year");
    $row = $result->fetch_assoc();
    $number = $row['total'] + 1;
    return 'CERT-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
}

// Helper function to generate blotter number
function generateBlotterNumber() {
    global $conn;
    $year = date('Y');
    $result = $conn->query("SELECT COUNT(*) as total FROM blotters WHERE YEAR(created_at) = $year");
    $row = $result->fetch_assoc();
    $number = $row['total'] + 1;
    return 'BLOT-' . $year . '-' . str_pad($number, 4, '0', STR_PAD_LEFT);
}
?>
