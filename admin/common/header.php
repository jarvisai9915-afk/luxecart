<?php
if (!isset($pdo)) {
    require_once '../common/config.php';
}
$settings = getSettings();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Admin - <?php echo htmlspecialchars($settings['app_name']); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Updated admin theme with 3D purple styling */
        /* Disable text selection */
        * {
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
            user-select: none;
        }
        
        /* Modern 3D Purple Admin Theme */
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #4c1d95 100%);
            min-height: 100vh;
        }
        
        /* Glassmorphism effect */
        .glass {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Admin card styling */
        .admin-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .admin-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }
        
        /* Custom scrollbar */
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
    </style>
</head>
<body class="min-h-screen">
    <header class="glass sticky top-0 z-50 border-b border-white/20">
        <div class="flex items-center justify-between px-4 py-4">
            <button onclick="toggleSidebar()" class="text-xl md:hidden text-white hover:text-purple-200 transition-colors">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="text-lg font-bold text-white drop-shadow-lg">Admin - <?php echo htmlspecialchars($settings['app_name']); ?></h1>
            <a href="../logout.php" class="text-xl text-white hover:text-red-300 transition-colors" title="Logout">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </header>

    <div class="flex">
        <div id="sidebar" class="fixed md:static inset-y-0 left-0 z-50 w-64 glass shadow-2xl transform -translate-x-full md:translate-x-0 transition-transform duration-300 border-r border-white/20">
            <div class="p-6 bg-gradient-to-r from-purple-600/30 to-violet-600/30 border-b border-white/20">
                <h2 class="text-lg font-bold text-white drop-shadow-lg">Admin Panel</h2>
            </div>
            
            <nav class="p-4">
                <ul class="space-y-3">
                    <li><a href="index.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-dashboard mr-3 text-purple-300"></i> Dashboard</a></li>
                    <li><a href="banner.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-image mr-3 text-purple-300"></i> Banners</a></li>
                    <li><a href="course.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-book mr-3 text-purple-300"></i> Courses</a></li>
                    <li><a href="users.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-users mr-3 text-purple-300"></i> Users</a></li>
                    <li><a href="orders.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-shopping-cart mr-3 text-purple-300"></i> Orders</a></li>
                    <li><a href="payments.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-credit-card mr-3 text-purple-300"></i> Payments</a></li>
                    <li><a href="settings.php" class="flex items-center py-3 px-4 rounded-xl text-white hover:bg-white/20 transition-all duration-300 hover:transform hover:translateX-2"><i class="fas fa-cog mr-3 text-purple-300"></i> Settings</a></li>
                </ul>
            </nav>
        </div>

        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden backdrop-blur-sm" onclick="toggleSidebar()"></div>

        <div class="flex-1 md:ml-0">
            <main class="p-6">
                <!-- Main content goes here -->
            </main>
        </div>
    </div>

    <script>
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
    </script>
</body>
</html>
