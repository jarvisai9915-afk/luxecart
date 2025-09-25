<?php
// Database configuration
$host = '127.0.0.1';
$username = 'root';
$password = 'root';
$database = 'skillzup';

try {
    $pdo_check = new PDO("mysql:host=$host", $username, $password);
    $pdo_check->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Check if database exists
    $stmt = $pdo_check->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '$database'");
    $db_exists = $stmt->fetch();
    
    if (!$db_exists) {
        // Database doesn't exist, redirect to install
        if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
            header('Location: install.php');
            exit;
        }
    }
    
    // Connect to the specific database
    $pdo = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    if (basename($_SERVER['PHP_SELF']) !== 'install.php') {
        header('Location: install.php');
        exit;
    } else {
        die("Connection failed: " . $e->getMessage());
    }
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get app settings
function getSettings() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if admin is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Redirect if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Redirect if admin not logged in
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        header('Location: admin/login.php');
        exit;
    }
}

// Check if user has purchased a course
function hasPurchasedCourse($userId, $courseId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT id FROM orders WHERE user_id = ? AND course_id = ? AND status = 'completed'");
    $stmt->execute([$userId, $courseId]);
    return $stmt->fetch() !== false;
}

// Format price
function formatPrice($price) {
    return '₹' . number_format($price, 0);
}

// Calculate discount percentage
function getDiscountPercentage($mrp, $price) {
    if ($mrp <= $price) return 0;
    return round((($mrp - $price) / $mrp) * 100);
}
?>
