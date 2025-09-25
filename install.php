<?php
// SkillzUp Installation Script
// This script creates the database, tables, folders, and default admin user

$host = '127.0.0.1';
$username = 'root';
$password = 'root';
$database = 'skillzup';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $database");
    $pdo->exec("USE $database");
    
    // Create users table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Create admin table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL
        )
    ");
    
    // Create banners table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS banners (
            id INT AUTO_INCREMENT PRIMARY KEY,
            image VARCHAR(255) NOT NULL,
            link VARCHAR(255) DEFAULT NULL
        )
    ");
    
    // Create courses table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS courses (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            mrp DECIMAL(10,2) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            description TEXT,
            image VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Create chapters table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS chapters (
            id INT AUTO_INCREMENT PRIMARY KEY,
            course_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        )
    ");
    
    // Create videos table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS videos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            chapter_id INT NOT NULL,
            title VARCHAR(255) NOT NULL,
            filename VARCHAR(255) NOT NULL,
            FOREIGN KEY (chapter_id) REFERENCES chapters(id) ON DELETE CASCADE
        )
    ");
    
    // Create orders table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            course_id INT NOT NULL,
            amount DECIMAL(10,2) NOT NULL,
            status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
            razorpay_order_id VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
        )
    ");
    
    // Create settings table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS settings (
            id INT AUTO_INCREMENT PRIMARY KEY,
            app_name VARCHAR(255) DEFAULT 'SkillzUp',
            razorpay_key VARCHAR(255),
            razorpay_secret VARCHAR(255),
            support_email VARCHAR(255),
            support_phone VARCHAR(20)
        )
    ");
    
    // Insert default admin user
    $adminPassword = password_hash('123456', PASSWORD_DEFAULT);
    $pdo->exec("INSERT IGNORE INTO admin (username, password) VALUES ('admin', '$adminPassword')");
    
    // Insert default settings
    $pdo->exec("INSERT IGNORE INTO settings (app_name, support_email, support_phone) VALUES ('SkillzUp', 'support@skillzup.com', '+1234567890')");
    
    // Create upload directories
    $directories = [
        'uploads',
        'uploads/banners',
        'uploads/courses', 
        'uploads/videos'
    ];
    
    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
    }
    
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>SkillzUp Installation</title>
        <script src='https://cdn.tailwindcss.com'></script>
    </head>
    <body class='bg-gray-100 min-h-screen flex items-center justify-center'>
        <div class='bg-white p-8 rounded-lg shadow-lg max-w-md w-full mx-4'>
            <div class='text-center'>
                <div class='text-green-500 text-6xl mb-4'>✓</div>
                <h1 class='text-2xl font-bold text-gray-800 mb-4'>Installation Complete!</h1>
                <p class='text-gray-600 mb-6'>SkillzUp has been successfully installed.</p>
                <div class='bg-gray-50 p-4 rounded mb-6 text-left'>
                    <h3 class='font-semibold mb-2'>Default Admin Credentials:</h3>
                    <p><strong>Username:</strong> admin</p>
                    <p><strong>Password:</strong> 123456</p>
                </div>
                <div class='space-y-3'>
                    <a href='index.php' class='block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors'>
                        Go to Homepage
                    </a>
                    <a href='admin/login.php' class='block bg-gray-600 text-white px-6 py-3 rounded-lg hover:bg-gray-700 transition-colors'>
                        Admin Login
                    </a>
                </div>
            </div>
        </div>
    </body>
    </html>";
    
} catch (PDOException $e) {
    echo "<!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Installation Error</title>
        <script src='https://cdn.tailwindcss.com'></script>
    </head>
    <body class='bg-gray-100 min-h-screen flex items-center justify-center'>
        <div class='bg-white p-8 rounded-lg shadow-lg max-w-md w-full mx-4'>
            <div class='text-center'>
                <div class='text-red-500 text-6xl mb-4'>✗</div>
                <h1 class='text-2xl font-bold text-gray-800 mb-4'>Installation Failed</h1>
                <div class='bg-red-50 border border-red-200 p-4 rounded mb-6 text-left'>
                    <p class='text-red-700 font-semibold mb-2'>Error:</p>
                    <p class='text-red-600 text-sm'>" . $e->getMessage() . "</p>
                </div>
                <div class='bg-blue-50 border border-blue-200 p-4 rounded text-left'>
                    <p class='text-blue-700 font-semibold mb-2'>Please check:</p>
                    <ul class='text-blue-600 text-sm space-y-1'>
                        <li>• MySQL server is running</li>
                        <li>• Database credentials are correct</li>
                        <li>• User has database creation permissions</li>
                    </ul>
                </div>
            </div>
        </div>
    </body>
    </html>";
}
?>
