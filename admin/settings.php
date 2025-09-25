<?php
require_once '../common/config.php';
requireAdminLogin();

$pageTitle = 'Settings';
$success = '';
$error = '';

// Get current settings
$settings = getSettings();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appName = trim($_POST['app_name']);
    $supportEmail = trim($_POST['support_email']);
    $supportPhone = trim($_POST['support_phone']);
    $razorpayKey = trim($_POST['razorpay_key']);
    $razorpaySecret = trim($_POST['razorpay_secret']);
    
    if (empty($appName) || empty($supportEmail)) {
        $error = 'App name and support email are required';
    } elseif (!filter_var($supportEmail, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format';
    } else {
        $stmt = $pdo->prepare("UPDATE settings SET app_name = ?, support_email = ?, support_phone = ?, razorpay_key = ?, razorpay_secret = ? WHERE id = ?");
        if ($stmt->execute([$appName, $supportEmail, $supportPhone, $razorpayKey, $razorpaySecret, $settings['id']])) {
            $success = 'Settings updated successfully';
            $settings = getSettings(); // Refresh settings
        } else {
            $error = 'Failed to update settings';
        }
    }
}

require_once 'common/header.php';
?>

<div class="bg-white rounded-lg shadow-sm p-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-6">Application Settings</h2>
    
    <?php if ($success): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="space-y-6">
         App Settings 
        <div class="border-b border-gray-200 pb-6">
            <h3 class="text-md font-medium text-gray-800 mb-4">General Settings</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">App Name</label>
                    <input type="text" name="app_name" required value="<?php echo htmlspecialchars($settings['app_name']); ?>" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Support Email</label>
                    <input type="email" name="support_email" required value="<?php echo htmlspecialchars($settings['support_email']); ?>" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
                </div>
            </div>
            
            <div class="mt-4">
                <label class="block text-gray-700 text-sm font-medium mb-2">Support Phone</label>
                <input type="tel" name="support_phone" value="<?php echo htmlspecialchars($settings['support_phone']); ?>" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
            </div>
        </div>
        
         Payment Settings 
        <div>
            <h3 class="text-md font-medium text-gray-800 mb-4">Razorpay Settings</h3>
            <p class="text-sm text-gray-600 mb-4">Configure your Razorpay credentials for payment processing</p>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Razorpay Key ID</label>
                    <input type="text" name="razorpay_key" value="<?php echo htmlspecialchars($settings['razorpay_key']); ?>" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
                </div>
                
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2">Razorpay Secret</label>
                    <input type="password" name="razorpay_secret" value="<?php echo htmlspecialchars($settings['razorpay_secret']); ?>" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
                </div>
            </div>
        </div>
        
        <button type="submit" class="bg-sky-600 text-white px-6 py-3 rounded-lg hover:bg-sky-700 transition-colors">
            Save Settings
        </button>
    </form>
</div>

<?php require_once 'common/bottom.php'; ?>
