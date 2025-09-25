<?php
require_once 'common/config.php';
requireLogin();

$courseId = $_GET['course_id'] ?? 0;

// Get course details
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$courseId]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    header('Location: course.php');
    exit;
}

// Check if user already purchased this course
if (hasPurchasedCourse($_SESSION['user_id'], $courseId)) {
    header('Location: watch.php?course_id=' . $courseId);
    exit;
}

$pageTitle = 'Buy Course';
$settings = getSettings();

// Get user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

<div class="p-4">
     Updated course summary with glassmorphism styling 
    <div class="card-3d rounded-2xl p-6 mb-6">
        <div class="flex items-start space-x-4">
            <div class="w-24 h-24 bg-gradient-to-br from-purple-400 to-violet-600 rounded-xl overflow-hidden flex-shrink-0">
                <img src="uploads/courses/<?php echo htmlspecialchars($course['image']); ?>" 
                     alt="<?php echo htmlspecialchars($course['title']); ?>" 
                     class="w-full h-full object-cover">
            </div>
            <div class="flex-1">
                <h1 class="text-xl font-bold text-white mb-2 drop-shadow-lg"><?php echo htmlspecialchars($course['title']); ?></h1>
                <div class="flex items-center space-x-3">
                    <span class="text-2xl font-bold text-purple-300"><?php echo formatPrice($course['price']); ?></span>
                    <?php if ($course['mrp'] > $course['price']): ?>
                        <span class="text-lg text-purple-200 line-through"><?php echo formatPrice($course['mrp']); ?></span>
                        <span class="bg-green-500/20 text-green-300 text-sm px-2 py-1 rounded-lg border border-green-400/30">
                            <?php echo getDiscountPercentage($course['mrp'], $course['price']); ?>% OFF
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

     Updated payment form with glassmorphism styling 
    <div class="card-3d rounded-2xl p-6">
        <h2 class="text-lg font-semibold text-white mb-4 flex items-center">
            <i class="fas fa-credit-card mr-3 text-purple-300"></i>
            Payment Details
        </h2>
        
        <div class="space-y-4 mb-6">
            <div class="flex justify-between">
                <span class="text-purple-100">Course Price:</span>
                <span class="font-semibold text-white"><?php echo formatPrice($course['price']); ?></span>
            </div>
            <div class="flex justify-between">
                <span class="text-purple-100">Taxes & Fees:</span>
                <span class="font-semibold text-white">₹0</span>
            </div>
            <hr class="border-white/20">
            <div class="flex justify-between text-lg">
                <span class="font-semibold text-white">Total Amount:</span>
                <span class="font-bold text-purple-300"><?php echo formatPrice($course['price']); ?></span>
            </div>
        </div>
        
        <button onclick="initiatePayment()" id="payBtn" 
                class="w-full btn-purple text-white py-4 rounded-xl font-semibold transition-all duration-300">
            Pay Now - <?php echo formatPrice($course['price']); ?>
        </button>
        
        <div class="mt-4 text-center">
            <p class="text-sm text-purple-200">Secure payment powered by Razorpay</p>
        </div>
    </div>
</div>

 Updated loading overlay with glassmorphism styling 
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center backdrop-blur-sm">
    <div class="glass p-6 rounded-2xl">
        <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-purple-400"></div>
            <span class="text-white">Processing payment...</span>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
function showLoading() {
    document.getElementById('loadingOverlay').classList.remove('hidden');
}

function hideLoading() {
    document.getElementById('loadingOverlay').classList.add('hidden');
}

function initiatePayment() {
    const payBtn = document.getElementById('payBtn');
    payBtn.disabled = true;
    payBtn.textContent = 'Creating order...';
    
    // Create order on server
    fetch('create_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            course_id: <?php echo $courseId; ?>,
            amount: <?php echo $course['price']; ?>
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Initialize Razorpay
            const options = {
                key: '<?php echo htmlspecialchars($settings['razorpay_key']); ?>',
                amount: data.amount,
                currency: 'INR',
                name: '<?php echo htmlspecialchars($settings['app_name']); ?>',
                description: '<?php echo htmlspecialchars($course['title']); ?>',
                order_id: data.order_id,
                prefill: {
                    name: '<?php echo htmlspecialchars($user['name']); ?>',
                    email: '<?php echo htmlspecialchars($user['email']); ?>',
                    contact: '<?php echo htmlspecialchars($user['phone']); ?>'
                },
                theme: {
                    color: '#8B5CF6'
                },
                handler: function(response) {
                    showLoading();
                    // Verify payment on server
                    fetch('verify_payment.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_signature: response.razorpay_signature,
                            course_id: <?php echo $courseId; ?>
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        if (data.success) {
                            alert('Payment successful! Redirecting to your courses...');
                            window.location.href = 'mycourses.php';
                        } else {
                            alert('Payment verification failed: ' + data.message);
                        }
                    })
                    .catch(error => {
                        hideLoading();
                        alert('Payment verification failed. Please contact support.');
                    });
                },
                modal: {
                    ondismiss: function() {
                        payBtn.disabled = false;
                        payBtn.textContent = 'Pay Now - <?php echo formatPrice($course['price']); ?>';
                    }
                }
            };
            
            const rzp = new Razorpay(options);
            rzp.open();
        } else {
            alert('Failed to create order: ' + data.message);
        }
    })
    .catch(error => {
        alert('Failed to create order. Please try again.');
    })
    .finally(() => {
        payBtn.disabled = false;
        payBtn.textContent = 'Pay Now - <?php echo formatPrice($course['price']); ?>';
    });
}
</script>

<?php require_once 'common/bottom.php'; ?>
