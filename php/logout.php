<?php
require_once 'config.php';
require_once 'functions.php';

// Log the logout activity if user is logged in
if (isset($_SESSION['user_id'])) {
    logActivity($_SESSION['user_id'], 'user_logout', 'User logged out');
}

// Clear remember me token if it exists
if (isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    
    try {
        // Remove token from database
        $stmt = $pdo->prepare("DELETE FROM remember_tokens WHERE token = ?");
        $stmt->execute([hash('sha256', $token)]);
    } catch (PDOException $e) {
        error_log("Failed to remove remember token: " . $e->getMessage());
    }
    
    // Clear the cookie
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}

// Destroy session
session_unset();
session_destroy();

// Redirect to home page
header('Location: ../index.html');
exit();
?>