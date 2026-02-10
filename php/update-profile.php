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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Check session timeout
if (!checkSessionTimeout()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Session expired. Please log in again.']);
    exit();
}

$userId = $_SESSION['user_id'];

// Validate and sanitize input
$requiredFields = ['firstName', 'lastName', 'phone', 'dateOfBirth', 'gender', 'address', 'city', 'state', 'pincode'];
$userData = [];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Please fill in all required fields."]);
        exit();
    }
    $userData[$field] = sanitizeInput($_POST[$field]);
}

// Optional field
$userData['occupation'] = sanitizeInput($_POST['occupation'] ?? '');

// Additional validation
if (!validatePhone($userData['phone'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit();
}

if (!validatePincode($userData['pincode'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid 6-digit PIN code.']);
    exit();
}

// Validate date of birth
$birthDate = new DateTime($userData['dateOfBirth']);
$today = new DateTime();
$age = $today->diff($birthDate)->y;

if ($age < 18) {
    echo json_encode(['success' => false, 'message' => 'Age must be at least 18 years.']);
    exit();
}

// Validate gender
$validGenders = ['male', 'female', 'other', 'prefer-not-to-say'];
if (!in_array($userData['gender'], $validGenders)) {
    echo json_encode(['success' => false, 'message' => 'Please select a valid gender.']);
    exit();
}

try {
    // Update user profile
    $result = updateUser($userId, $userData);
    
    if ($result) {
        echo json_encode([
            'success' => true,
            'message' => 'Profile updated successfully!'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update profile. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log("Profile update error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>