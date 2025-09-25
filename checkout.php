<?php
require_once 'common/config.php';

if (!isLoggedIn()) {
    header('Location: login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

$pageTitle = 'Checkout';

// Parse cart items from URL
$items = [];
$total = 0;

if (isset($_GET['items'])) {
    $itemsParam = $_GET['items'];
    $itemPairs = explode(',', $itemsParam);
    
    foreach ($itemPairs as $pair) {
        list($courseId, $quantity) = explode(':', $pair);
        
        $stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($course) {
            $items[] = [
                'course' => $course,
                'quantity' => (int)$quantity
            ];
            $total += $course['price'] * (int)$quantity;
        }
    }
}

if (empty($items)) {
    header('Location: cart.php');
    exit;
}

require_once 'common/header.php';
?>

<div class="p-4">
    <h1 class="text-2xl font-bold text-white mb-6 drop-shadow-lg">Checkout</h1>
    
    <div class="space-y-6">
         Order Summary 
        <div class="card-3d rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Order Summary</h2>
            <div class="space-y-3">
                <?php foreach ($items as $item): ?>
                    <div class="flex justify-between items-center py-2 border-b border-white/10">
                        <div>
                            <span class="text-white"><?php echo htmlspecialchars($item['course']['title']); ?></span>
                            <span class="text-purple-300 text-sm"> x<?php echo $item['quantity']; ?></span>
                        </div>
                        <span class="text-purple-300 font-semibold">₹<?php echo $item['course']['price'] * $item['quantity']; ?></span>
                    </div>
                <?php endforeach; ?>
                <div class="flex justify-between items-center pt-4 text-lg font-bold">
                    <span class="text-white">Total:</span>
                    <span class="text-purple-300">₹<?php echo $total; ?></span>
                </div>
            </div>
        </div>
        
         Payment Form 
        <div class="card-3d rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-white mb-4">Payment Details</h2>
            <form id="checkoutForm" method="POST" action="process_order.php">
                <input type="hidden" name="items" value="<?php echo htmlspecialchars($_GET['items']); ?>">
                <input type="hidden" name="total" value="<?php echo $total; ?>">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-white mb-2">Payment Method</label>
                        <select name="payment_method" class="w-full px-4 py-3 glass rounded-xl border border-white/20 text-white bg-transparent focus:outline-none focus:border-purple-400">
                            <option value="razorpay" class="bg-purple-900">Razorpay</option>
                            <option value="paytm" class="bg-purple-900">Paytm</option>
                            <option value="upi" class="bg-purple-900">UPI</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full btn-purple text-white py-4 px-6 rounded-xl font-semibold text-lg">
                        Pay ₹<?php echo $total; ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Clear cart after successful order
    localStorage.removeItem('cart');
    updateCartBadge();
    
    // Submit form
    this.submit();
});
</script>

<?php require_once 'common/bottom.php'; ?>
