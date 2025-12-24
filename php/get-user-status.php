<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

// Check if user is logged in
if (!isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Please log in to continue.']);
    exit();
}

// Check session timeout
if (!checkSessionTimeout()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Session expired. Please log in again.']);
    exit();
}

$userId = $_SESSION['user_id'];

try {
    // Get current user data
    $user = getUserById($userId);
    
    if ($user) {
        echo json_encode([
            'success' => true,
            'status' => $user['membership_status'],
            'expiry' => $user['membership_expiry'],
            'type' => $user['membership_type']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'User not found.']);
    }
    
} catch (Exception $e) {
    error_log("Get user status error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred.']);
}
?>