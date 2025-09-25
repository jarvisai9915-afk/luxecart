<?php
require_once 'common/config.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$razorpayOrderId = $input['razorpay_order_id'] ?? '';
$razorpayPaymentId = $input['razorpay_payment_id'] ?? '';
$razorpaySignature = $input['razorpay_signature'] ?? '';
$courseId = $input['course_id'] ?? 0;

// Validate input
if (empty($razorpayOrderId) || empty($razorpayPaymentId) || empty($razorpaySignature) || !$courseId) {
    echo json_encode(['success' => false, 'message' => 'Missing payment details']);
    exit;
}

// Get order from database
$stmt = $pdo->prepare("SELECT * FROM orders WHERE razorpay_order_id = ? AND user_id = ? AND course_id = ?");
$stmt->execute([$razorpayOrderId, $_SESSION['user_id'], $courseId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    echo json_encode(['success' => false, 'message' => 'Order not found']);
    exit;
}

// Get Razorpay settings
$settings = getSettings();
if (empty($settings['razorpay_secret'])) {
    echo json_encode(['success' => false, 'message' => 'Payment gateway not configured']);
    exit;
}

// Verify signature
$expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $settings['razorpay_secret']);

if (hash_equals($expectedSignature, $razorpaySignature)) {
    // Payment verified successfully
    try {
        $pdo->beginTransaction();
        
        // Update order status
        $stmt = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE id = ?");
        $stmt->execute([$order['id']]);
        
        $pdo->commit();
        
        echo json_encode(['success' => true, 'message' => 'Payment verified successfully']);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to update order status']);
    }
} else {
    // Invalid signature
    $stmt = $pdo->prepare("UPDATE orders SET status = 'failed' WHERE id = ?");
    $stmt->execute([$order['id']]);
    
    echo json_encode(['success' => false, 'message' => 'Invalid payment signature']);
}
?>
