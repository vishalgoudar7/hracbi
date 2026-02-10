<?php
// Database configuration

// --- Producton DATABASE SETTINGS ---
// Uncomment these lines for local development with XAMPP
define('DB_HOST', 'localhost');
define('DB_NAME', 'u427429853_hracbi_db'); // Change to your local DB name
define('DB_USER', 'u427429853_hracbi');
define('DB_PASS', 'hr@cbI2025'); // XAMPP default has no password

// --- local DATABASE SETTINGS ---
// Comment these lines when working locally
// define('DB_HOST', 'localhost');
// define('DB_NAME', 'hracbi_db');
// define('DB_USER', 'root');
// define('DB_PASS', '');

// Site configuration
define('SITE_URL', 'https://hracbi.com');
define('SITE_NAME', 'Human Rights And Anticorruption Bureau of India');
define('ADMIN_EMAIL', 'admin@hracbi.org');

// Security settings
define('SESSION_TIMEOUT', 3600); // 1 hour
define('PASSWORD_MIN_LENGTH', 8);
define('MAX_LOGIN_ATTEMPTS', 5);

// Email configuration (for production)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('FROM_EMAIL', 'noreply@hracbi.org');
define('FROM_NAME', 'HRACBI');

// File upload settings
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);
define('UPLOAD_PATH', '../uploads/');

// Membership fees
define('MEMBERSHIP_FEES', [
    'individual' => 500,
    'student' => 250,
    'senior' => 300,
    'organization' => 2000
]);

// Database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection failed. Please try again later.");
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');

// CSRF token generation
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function generateCSRFToken() {
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Utility functions
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[+]?[\d\s\-\(\)]{10,}$/', $phone);
}

function validatePincode($pincode) {
    return preg_match('/^\d{6}$/', $pincode);
}

function generateMemberID($userId) {
    return 'HRACBI' . str_pad($userId, 6, '0', STR_PAD_LEFT);
}

function logActivity($userId, $action, $details = '') {
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$userId, $action, $details, $_SERVER['REMOTE_ADDR']]);
    } catch (PDOException $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

function sendEmail($to, $subject, $body, $isHTML = true) {
    // Basic email function - in production, use PHPMailer or similar
    $headers = "From: " . FROM_NAME . " <" . FROM_EMAIL . ">\r\n";
    $headers .= "Reply-To: " . FROM_EMAIL . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";
    
    if ($isHTML) {
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    }
    
    // Suppress transport warnings in HTTP responses (especially JSON endpoints)
    // and rely on logs for diagnostics.
    $sent = @mail($to, $subject, $body, $headers);
    if (!$sent) {
        error_log("Email send failed for recipient: " . $to . " subject: " . $subject);
    }

    return $sent;
}

function formatCurrency($amount) {
    return '₹' . number_format($amount, 2);
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' minutes ago';
    if ($time < 86400) return floor($time/3600) . ' hours ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    if ($time < 31536000) return floor($time/2592000) . ' months ago';
    
    return floor($time/31536000) . ' years ago';
}

// Rate limiting
function checkRateLimit($identifier, $maxAttempts = 5, $timeWindow = 300) {
    global $pdo;
    
    try {
        // Clean old attempts
        $stmt = $pdo->prepare("DELETE FROM rate_limits WHERE identifier = ? AND created_at < DATE_SUB(NOW(), INTERVAL ? SECOND)");
        $stmt->execute([$identifier, $timeWindow]);
        
        // Count current attempts
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM rate_limits WHERE identifier = ?");
        $stmt->execute([$identifier]);
        $attempts = $stmt->fetchColumn();
        
        if ($attempts >= $maxAttempts) {
            return false;
        }
        
        // Record this attempt
        $stmt = $pdo->prepare("INSERT INTO rate_limits (identifier, created_at) VALUES (?, NOW())");
        $stmt->execute([$identifier]);
        
        return true;
    } catch (PDOException $e) {
        error_log("Rate limit check failed: " . $e->getMessage());
        return true; // Allow on error
    }
}
?>
