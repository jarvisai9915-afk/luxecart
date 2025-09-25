<?php
if (!isset($pdo)) {
    require_once 'config.php';
}
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo htmlspecialchars($settings['app_name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Disable text selection */
        * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        /* Disable zoom */
        html {
            touch-action: manipulation;
        }
        
        /* Modern 3D Purple Theme */
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* 3D Card effects */
        .card-3d {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.1);
            transform: perspective(1000px) rotateX(5deg);
            transition: all 0.3s ease;
        }
        
        .card-3d:hover {
            transform: perspective(1000px) rotateX(0deg) translateY(-10px);
            box-shadow: 0 35px 55px rgba(0, 0, 0, 0.15);
        }
        
        /* Purple gradient buttons */
        .btn-purple {
            background: linear-gradient(135deg, #8B5CF6, #A855F7);
            box-shadow: 0 10px 20px rgba(139, 92, 246, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-purple:hover {
            background: linear-gradient(135deg, #7C3AED, #9333EA);
            box-shadow: 0 15px 30px rgba(139, 92, 246, 0.4);
            transform: translateY(-2px);
        }
        
        /* Custom scrollbar with purple theme */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #8B5CF6, #A855F7);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #7C3AED, #9333EA);
        }
        
        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Glow effects */
        .glow-purple {
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.5);
        }
        
        /* Hide video controls */
        video::-webkit-media-controls {
            display: none !important;
        }
        
        video::-webkit-media-controls-enclosure {
            display: none !important;
        }
    </style>
</head>
<body class="min-h-screen">
    <header class="glass sticky top-0 z-50 border-b border-white/20">
        <div class="flex items-center justify-between px-4 py-4">
            <button onclick="toggleSidebar()" class="text-xl text-white hover:text-purple-200 transition-colors">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="text-lg font-bold text-white drop-shadow-lg"><?php echo htmlspecialchars($settings['app_name']); ?></h1>
            <div class="flex items-center space-x-4">
                <a href="cart.php" class="relative text-xl text-white hover:text-purple-200 transition-colors">
                    <i class="fas fa-shopping-cart"></i>
                    <span id="cartBadge" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center hidden">0</span>
                </a>
                <a href="profile.php" class="text-xl text-white hover:text-purple-200 transition-colors">
                    <i class="fas fa-user-circle"></i>
                </a>
            </div>
        </div>
    </header>

    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden backdrop-blur-sm" onclick="toggleSidebar()"></div>
    
    <div id="sidebar" class="fixed left-0 top-0 h-full w-80 glass z-50 transform -translate-x-full transition-all duration-300 border-r border-white/20">
        <div class="p-6 bg-gradient-to-r from-purple-600/30 to-violet-600/30 border-b border-white/20">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-white drop-shadow-lg"><?php echo htmlspecialchars($settings['app_name']); ?></h2>
                <button onclick="toggleSidebar()" class="text-xl text-white hover:text-purple-200 transition-colors">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <?php if (isLoggedIn()): ?>
                <?php
                $stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="mt-4 p-4 rounded-xl bg-white/10 backdrop-blur-sm">
                    <p class="font-semibold text-white"><?php echo htmlspecialchars($user['name']); ?></p>
                    <p class="text-sm text-purple-100"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            <?php endif; ?>
        </div>
        
        <nav class="p-4">
            <ul class="space-y-3">
                <li><a href="index.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-home mr-3 text-purple-300"></i> Home</a></li>
                <li><a href="course.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-book mr-3 text-purple-300"></i> All Courses</a></li>
                <li><a href="cart.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-shopping-cart mr-3 text-purple-300"></i> Cart</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="mycourses.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-graduation-cap mr-3 text-purple-300"></i> My Courses</a></li>
                    <li><a href="profile.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-user mr-3 text-purple-300"></i> Profile</a></li>
                <?php endif; ?>
                <li><a href="help.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-question-circle mr-3 text-purple-300"></i> Help</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="logout.php" class="flex items-center py-3 px-4 rounded-xl text-red-300 hover:bg-red-500/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-sign-out-alt mr-3"></i> Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <script>
        // Disable right-click
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });
        
        // Disable F12, Ctrl+Shift+I, Ctrl+U
        document.addEventListener('keydown', function(e) {
            if (e.key === 'F12' || 
                (e.ctrlKey && e.shiftKey && e.key === 'I') ||
                (e.ctrlKey && e.key === 'u')) {
                e.preventDefault();
            }
        });
        
        // Sidebar toggle
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
        
        // Update cart badge
        function updateCartBadge() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const badge = document.getElementById('cartBadge');
            const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
            
            if (totalItems > 0) {
                badge.textContent = totalItems;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }
        
        // Initialize cart badge on page load
        document.addEventListener('DOMContentLoaded', updateCartBadge);
    </script>
