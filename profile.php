<?php
require_once 'common/config.php';
requireLogin();

$pageTitle = 'Profile';
$success = '';
$error = '';

// Get user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    
    if (empty($name) || empty($phone) || empty($email)) {
        $error = 'Please fill all required fields';
    } else {
        // Check if email is already taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $_SESSION['user_id']]);
        if ($stmt->fetch()) {
            $error = 'Email is already taken by another user';
        } else {
            // Update basic info
            $updateQuery = "UPDATE users SET name = ?, phone = ?, email = ? WHERE id = ?";
            $updateParams = [$name, $phone, $email, $_SESSION['user_id']];
            
            // If password change is requested
            if (!empty($newPassword)) {
                if (empty($currentPassword)) {
                    $error = 'Current password is required to change password';
                } elseif (!password_verify($currentPassword, $user['password'])) {
                    $error = 'Current password is incorrect';
                } elseif (strlen($newPassword) < 6) {
                    $error = 'New password must be at least 6 characters';
                } else {
                    $updateQuery = "UPDATE users SET name = ?, phone = ?, email = ?, password = ? WHERE id = ?";
                    $updateParams = [$name, $phone, $email, password_hash($newPassword, PASSWORD_DEFAULT), $_SESSION['user_id']];
                }
            }
            
            if (empty($error)) {
                $stmt = $pdo->prepare($updateQuery);
                if ($stmt->execute($updateParams)) {
                    $success = 'Profile updated successfully';
                    $_SESSION['user_name'] = $name;
                    // Refresh user data
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$_SESSION['user_id']]);
                    $user = $stmt->fetch(PDO::FETCH_ASSOC);
                } else {
                    $error = 'Failed to update profile';
                }
            }
        }
    }
}

require_once 'common/header.php';
?>

<div class="p-4 pb-20">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Profile</h1>
    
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
    
    <form method="POST" class="space-y-4">
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Full Name</label>
            <input type="text" name="name" required value="<?php echo htmlspecialchars($user['name']); ?>" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Phone</label>
            <input type="tel" name="phone" required value="<?php echo htmlspecialchars($user['phone']); ?>" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Email</label>
            <input type="email" name="email" required value="<?php echo htmlspecialchars($user['email']); ?>" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <hr class="my-6">
        
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Change Password</h3>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">Current Password</label>
            <input type="password" name="current_password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <div>
            <label class="block text-gray-700 text-sm font-medium mb-2">New Password</label>
            <input type="password" name="new_password" minlength="6" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-sky-600">
        </div>
        
        <button type="submit" class="w-full bg-sky-600 text-white py-3 rounded-lg font-medium hover:bg-sky-700 transition-colors">
            Update Profile
        </button>
    </form>
    
    <div class="mt-8 pt-6 border-t">
        <a href="logout.php" class="block w-full bg-red-600 text-white text-center py-3 rounded-lg font-medium hover:bg-red-700 transition-colors">
            Logout
        </a>
    </div>
</div>

<?php require_once 'common/bottom.php'; ?>
