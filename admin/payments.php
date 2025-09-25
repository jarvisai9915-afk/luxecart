<?php
require_once '../common/config.php';
requireAdminLogin();

$pageTitle = 'Payments';

// Get all payments with user and course details
$payments = $pdo->query("
    SELECT o.*, u.name as user_name, u.email as user_email, c.title as course_title
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN courses c ON o.course_id = c.id 
    ORDER BY o.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Calculate statistics
$totalRevenue = $pdo->query("SELECT SUM(amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;
$successfulPayments = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
$failedPayments = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'failed'")->fetchColumn();
$pendingPayments = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

require_once 'common/header.php';
?>

 Payment Statistics 
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-green-600"><?php echo formatPrice($totalRevenue); ?></p>
            <p class="text-sm text-gray-600">Total Revenue</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-green-600"><?php echo $successfulPayments; ?></p>
            <p class="text-sm text-gray-600">Successful</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-red-600"><?php echo $failedPayments; ?></p>
            <p class="text-sm text-gray-600">Failed</p>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-4">
        <div class="text-center">
            <p class="text-2xl font-bold text-yellow-600"><?php echo $pendingPayments; ?></p>
            <p class="text-sm text-gray-600">Pending</p>
        </div>
    </div>
</div>

 Payments Table 
<div class="bg-white rounded-lg shadow-sm">
    <div class="p-6 border-b border-gray-200">
        <h2 class="text-lg font-semibold text-gray-800">All Payments</h2>
    </div>
    
    <?php if (empty($payments)): ?>
        <div class="p-6 text-center text-gray-500">
            <i class="fas fa-credit-card text-3xl mb-3"></i>
            <p>No payments yet</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Razorpay Order ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($payments as $payment): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #<?php echo $payment['id']; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($payment['user_name']); ?></div>
                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($payment['user_email']); ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900"><?php echo htmlspecialchars($payment['course_title']); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                <?php echo formatPrice($payment['amount']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                    <?php 
                                    switch($payment['status']) {
                                        case 'completed': echo 'bg-green-100 text-green-800'; break;
                                        case 'pending': echo 'bg-yellow-100 text-yellow-800'; break;
                                        case 'failed': echo 'bg-red-100 text-red-800'; break;
                                        default: echo 'bg-gray-100 text-gray-800';
                                    }
                                    ?>">
                                    <?php echo ucfirst($payment['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                                <?php echo htmlspecialchars($payment['razorpay_order_id']); ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?php echo date('M j, Y g:i A', strtotime($payment['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>
