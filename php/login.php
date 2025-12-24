<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Rate limiting
$identifier = $_SERVER['REMOTE_ADDR'];
if (!checkRateLimit($identifier, MAX_LOGIN_ATTEMPTS, 900)) { // 15 minutes
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many login attempts. Please try again later.']);
    exit();
}

// Validate input
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$remember = isset($_POST['remember']);

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

if (empty($password)) {
    echo json_encode(['success' => false, 'message' => 'Please enter your password.']);
    exit();
}

try {
    // Authenticate user
    $user = authenticateUser($email, $password);
    
    if ($user) {
        // Check if account is active
        if ($user['status'] !== 'active') {
            echo json_encode(['success' => false, 'message' => 'Your account is not active. Please contact support.']);
            exit();
        }
        
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
        $_SESSION['user_role'] = $user['role'] ?? '';
        $_SESSION['membership_status'] = $user['membership_status'];
        $_SESSION['last_activity'] = time();
        
        // Set remember me cookie if requested
        if ($remember) {
            $token = generateRandomToken();
            $expiry = time() + (30 * 24 * 60 * 60); // 30 days
            
            // Store token in database
            $stmt = $pdo->prepare("INSERT INTO remember_tokens (user_id, token, expires_at) VALUES (?, ?, FROM_UNIXTIME(?))");
            $stmt->execute([$user['id'], hash('sha256', $token), $expiry]);
            
            // Set cookie
            setcookie('remember_token', $token, $expiry, '/', '', false, true);
        }
        
        // Determine redirect URL based on user role/status
        $redirectUrl = 'dashboard.php';
        if ($user['role'] === 'admin') {
            $redirectUrl = 'admin_dashboard.php';
        } elseif ($user['role'] === 'moderator') {
            $redirectUrl = 'moderator_dashboard.php';
        }
        
        echo json_encode([
            'success' => true,
            'message' => 'Login successful!',
            'redirect' => $redirectUrl
        ]);
        
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    }
    
} catch (Exception $e) {
    error_log("Login error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>
