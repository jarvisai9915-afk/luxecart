<?php
require_once '../common/config.php';
requireAdminLogin();

$pageTitle = 'Dashboard';

// Get statistics
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$courseCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'completed'")->fetchColumn();
$revenue = $pdo->query("SELECT SUM(amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;

// Recent orders
$recentOrders = $pdo->query("
    SELECT o.*, u.name as user_name, c.title as course_title 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    JOIN courses c ON o.course_id = c.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

require_once 'common/header.php';
?>

<div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-8">
    <div class="admin-card rounded-2xl p-6">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg">
                <i class="fas fa-users text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-purple-200">Total Users</p>
                <p class="text-3xl font-bold text-white"><?php echo number_format($userCount); ?></p>
            </div>
        </div>
    </div>
    
    <div class="admin-card rounded-2xl p-6">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg">
                <i class="fas fa-book text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-purple-200">Total Courses</p>
                <p class="text-3xl font-bold text-white"><?php echo number_format($courseCount); ?></p>
            </div>
        </div>
    </div>
    
    <div class="admin-card rounded-2xl p-6">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-yellow-500 to-yellow-600 text-white shadow-lg">
                <i class="fas fa-shopping-cart text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-purple-200">Total Sales</p>
                <p class="text-3xl font-bold text-white"><?php echo number_format($orderCount); ?></p>
            </div>
        </div>
    </div>
    
    <div class="admin-card rounded-2xl p-6">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg">
                <i class="fas fa-rupee-sign text-2xl"></i>
            </div>
            <div class="ml-4">
                <p class="text-sm font-medium text-purple-200">Revenue</p>
                <p class="text-3xl font-bold text-white"><?php echo formatPrice($revenue); ?></p>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <a href="course.php" class="admin-card rounded-2xl p-6 bg-gradient-to-r from-sky-500/20 to-sky-600/20 border-sky-400/30 hover:from-sky-500/30 hover:to-sky-600/30 transition-all duration-300 group">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-sky-500 to-sky-600 text-white shadow-lg group-hover:shadow-xl transition-shadow">
                <i class="fas fa-plus-circle text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-bold text-white">Add New Course</h3>
                <p class="text-sky-200">Create and publish a new course</p>
            </div>
        </div>
    </a>
    
    <a href="banner.php" class="admin-card rounded-2xl p-6 bg-gradient-to-r from-green-500/20 to-green-600/20 border-green-400/30 hover:from-green-500/30 hover:to-green-600/30 transition-all duration-300 group">
        <div class="flex items-center">
            <div class="p-4 rounded-2xl bg-gradient-to-r from-green-500 to-green-600 text-white shadow-lg group-hover:shadow-xl transition-shadow">
                <i class="fas fa-image text-2xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-xl font-bold text-white">Manage Banners</h3>
                <p class="text-green-200">Update homepage banners</p>
            </div>
        </div>
    </a>
</div>

<div class="admin-card rounded-2xl overflow-hidden">
    <div class="p-6 border-b border-white/20">
        <h2 class="text-xl font-bold text-white">Recent Orders</h2>
    </div>
    
    <?php if (empty($recentOrders)): ?>
        <div class="p-8 text-center">
            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-violet-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-shopping-cart text-2xl text-white"></i>
            </div>
            <p class="text-purple-200">No orders yet</p>
        </div>
    <?php else: ?>
        <div class="divide-y divide-white/10">
            <?php foreach ($recentOrders as $order): ?>
                <div class="p-6 hover:bg-white/5 transition-colors">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-semibold text-white mb-1"><?php echo htmlspecialchars($order['course_title']); ?></h3>
                            <p class="text-sm text-purple-200">by <?php echo htmlspecialchars($order['user_name']); ?></p>
                            <p class="text-xs text-purple-300"><?php echo date('M j, Y g:i A', strtotime($order['created_at'])); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-white text-lg"><?php echo formatPrice($order['amount']); ?></p>
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full 
                                <?php echo $order['status'] === 'completed' ? 'bg-green-500/20 text-green-300 border border-green-400/30' : 'bg-yellow-500/20 text-yellow-300 border border-yellow-400/30'; ?>">
                                <?php echo ucfirst($order['status']); ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="p-6 border-t border-white/20">
            <a href="orders.php" class="text-purple-300 hover:text-white font-semibold transition-colors">
                View all orders <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'common/bottom.php'; ?>
