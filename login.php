<?php
require_once 'common/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Login';
$error = '';
$success = '';

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if ($_POST['action'] === 'login') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
            exit;
        }
        
        $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            echo json_encode(['success' => true, 'message' => 'Login successful']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid email or password']);
        }
        exit;
    }
    
    if ($_POST['action'] === 'signup') {
        $name = trim($_POST['name']);
        $phone = trim($_POST['phone']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        if (empty($name) || empty($phone) || empty($email) || empty($password)) {
            echo json_encode(['success' => false, 'message' => 'Please fill all fields']);
            exit;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email format']);
            exit;
        }
        
        if (strlen($password) < 6) {
            echo json_encode(['success' => false, 'message' => 'Password must be at least 6 characters']);
            exit;
        }
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Email already registered']);
            exit;
        }
        
        // Create user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, phone, email, password) VALUES (?, ?, ?, ?)");
        
        if ($stmt->execute([$name, $phone, $email, $hashedPassword])) {
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $name;
            echo json_encode(['success' => true, 'message' => 'Account created successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Registration failed']);
        }
        exit;
    }
}

require_once 'common/header.php';
?>

<div class="min-h-screen flex items-center justify-center px-4 py-8">
    <div class="max-w-md w-full card-3d rounded-2xl p-8 float-animation">
        <div class="flex mb-8 bg-white/10 rounded-xl p-1">
            <button onclick="switchTab('login')" id="loginTab" class="flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-white bg-gradient-to-r from-purple-500 to-violet-500">
                Login
            </button>
            <button onclick="switchTab('signup')" id="signupTab" class="flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-purple-200 hover:text-white">
                Sign Up
            </button>
        </div>

        <div id="loginForm">
            <form onsubmit="handleLogin(event)">
                <div class="mb-6">
                    <label class="block text-white text-sm font-semibold mb-3">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <div class="mb-8">
                    <label class="block text-white text-sm font-semibold mb-3">Password</label>
                    <input type="password" name="password" required class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <button type="submit" id="loginBtn" class="w-full btn-purple text-white py-4 rounded-xl font-semibold text-lg">
                    Login
                </button>
            </form>
        </div>

        <div id="signupForm" class="hidden">
            <form onsubmit="handleSignup(event)">
                <div class="mb-4">
                    <label class="block text-white text-sm font-semibold mb-3">Full Name</label>
                    <input type="text" name="name" required class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-white text-sm font-semibold mb-3">Phone</label>
                    <input type="tel" name="phone" required class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <div class="mb-4">
                    <label class="block text-white text-sm font-semibold mb-3">Email</label>
                    <input type="email" name="email" required class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <div class="mb-8">
                    <label class="block text-white text-sm font-semibold mb-3">Password</label>
                    <input type="password" name="password" required minlength="6" class="w-full px-4 py-4 bg-white/10 border border-white/20 rounded-xl text-white placeholder-purple-200 focus:outline-none focus:border-purple-400 focus:bg-white/20 transition-all duration-300 backdrop-blur-sm">
                </div>
                <button type="submit" id="signupBtn" class="w-full btn-purple text-white py-4 rounded-xl font-semibold text-lg">
                    Sign Up
                </button>
            </form>
        </div>

        <div id="message" class="mt-6 p-4 rounded-xl hidden backdrop-blur-sm"></div>
    </div>
</div>

<script>
function switchTab(tab) {
    const loginTab = document.getElementById('loginTab');
    const signupTab = document.getElementById('signupTab');
    const loginForm = document.getElementById('loginForm');
    const signupForm = document.getElementById('signupForm');
    
    if (tab === 'login') {
        loginTab.className = 'flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-white bg-gradient-to-r from-purple-500 to-violet-500';
        signupTab.className = 'flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-purple-200 hover:text-white';
        loginForm.classList.remove('hidden');
        signupForm.classList.add('hidden');
    } else {
        signupTab.className = 'flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-white bg-gradient-to-r from-purple-500 to-violet-500';
        loginTab.className = 'flex-1 py-3 text-center font-semibold rounded-lg transition-all duration-300 text-purple-200 hover:text-white';
        signupForm.classList.remove('hidden');
        loginForm.classList.add('hidden');
    }
}

function showMessage(message, isError = false) {
    const messageDiv = document.getElementById('message');
    messageDiv.textContent = message;
    messageDiv.className = `mt-6 p-4 rounded-xl backdrop-blur-sm ${isError ? 'bg-red-500/20 text-red-200 border border-red-400/30' : 'bg-green-500/20 text-green-200 border border-green-400/30'}`;
    messageDiv.classList.remove('hidden');
}

function handleLogin(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('action', 'login');
    
    const btn = document.getElementById('loginBtn');
    btn.textContent = 'Logging in...';
    btn.disabled = true;
    
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message);
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1000);
        } else {
            showMessage(data.message, true);
        }
    })
    .catch(error => {
        showMessage('An error occurred. Please try again.', true);
    })
    .finally(() => {
        btn.textContent = 'Login';
        btn.disabled = false;
    });
}

function handleSignup(event) {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    formData.append('action', 'signup');
    
    const btn = document.getElementById('signupBtn');
    btn.textContent = 'Creating Account...';
    btn.disabled = true;
    
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showMessage(data.message);
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 1000);
        } else {
            showMessage(data.message, true);
        }
    })
    .catch(error => {
        showMessage('An error occurred. Please try again.', true);
    })
    .finally(() => {
        btn.textContent = 'Sign Up';
        btn.disabled = false;
    });
}
</script>

<?php require_once 'common/bottom.php'; ?>
