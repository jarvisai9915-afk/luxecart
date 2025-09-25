<?php
require_once 'common/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$courseId = $input['course_id'] ?? 0;
$amount = floatval($input['amount'] ?? 0);

// Validate input
if (!$courseId || $amount <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid course or amount']);
    exit;
}

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    echo json_encode(['success' => false, 'message' => 'Course not found']);
    exit;
}

// Check if user already purchased this course
if (hasPurchasedCourse($_SESSION['user_id'], $courseId)) {
    echo json_encode(['success' => false, 'message' => 'Course already purchased']);
    exit;
}

// Get Razorpay settings
$settings = getSettings();
if (empty($settings['razorpay_key']) || empty($settings['razorpay_secret'])) {
    echo json_encode(['success' => false, 'message' => 'Payment gateway not configured']);
    exit;
}

// Create Razorpay order
$orderData = [
    'amount' => $amount * 100, // Amount in paise
    'currency' => 'INR',
    'receipt' => 'course_' . $courseId . '_user_' . $_SESSION['user_id'] . '_' . time()
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/orders');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . base64_encode($settings['razorpay_key'] . ':' . $settings['razorpay_secret'])
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200) {
    $orderResponse = json_decode($response, true);
    
    // Store order in database
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, course_id, amount, status, razorpay_order_id) VALUES (?, ?, ?, 'pending', ?)");
    $stmt->execute([$_SESSION['user_id'], $courseId, $amount, $orderResponse['id']]);
    
    echo json_encode([
        'success' => true,
        'order_id' => $orderResponse['id'],
        'amount' => $orderResponse['amount']
    ]);
} else {
    $errorResponse = json_decode($response, true);
    echo json_encode([
        'success' => false, 
        'message' => $errorResponse['error']['description'] ?? 'Failed to create order'
    ]);
}
?>
