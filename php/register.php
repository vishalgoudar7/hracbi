<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit();
}

// Rate limiting (increased to 50 registrations per hour to prevent issues during testing)
$identifier = $_SERVER['REMOTE_ADDR'];
if (!checkRateLimit($identifier, 50, 3600)) { // 50 registrations per hour
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many registration attempts. Please try again later.']);
    exit();
}

// Validate and sanitize input
$requiredFields = ['firstName', 'lastName', 'email', 'phone', 'dateOfBirth', 'gender', 'address', 'city', 'state', 'pincode', 'password', 'confirmPassword', 'membershipType'];
$userData = [];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Please fill in all required fields."]);
        exit();
    }
    $userData[$field] = sanitizeInput($_POST[$field]);
}

// Additional validation
if (!validateEmail($userData['email'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

if (!validatePhone($userData['phone'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit();
}

if (!validatePincode($userData['pincode'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid 6-digit PIN code.']);
    exit();
}

if (strlen($userData['password']) < PASSWORD_MIN_LENGTH) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least ' . PASSWORD_MIN_LENGTH . ' characters long.']);
    exit();
}

if ($userData['password'] !== $userData['confirmPassword']) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit();
}

if (!isValidMembershipType($userData['membershipType'])) {
    echo json_encode(['success' => false, 'message' => 'Please select a valid membership type.']);
    exit();
}

// Validate age (must be at least 18)
$birthDate = new DateTime($userData['dateOfBirth']);
$today = new DateTime();
$age = $today->diff($birthDate)->y;

if ($age < 18) {
    echo json_encode(['success' => false, 'message' => 'You must be at least 18 years old to register.']);
    exit();
}

// Check if email already exists
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$userData['email']]);
    if ($stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'This email is already registered. Please use a different email to add a new member.']);
        exit();
    }
} catch (PDOException $e) {
    error_log("Email check failed: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
    exit();
}

// Process interests
$interests = $_POST['interests'] ?? [];
if (is_array($interests)) {
    $userData['interests'] = $interests;
} else {
    $userData['interests'] = [];
}

// Optional fields
$userData['occupation'] = sanitizeInput($_POST['occupation'] ?? '');

try {
    // Create user
    $userId = createUser($userData);
    
    if ($userId) {
        // Log the registration
        logActivity($userId, 'user_registered', 'New user registration completed');
        
        echo json_encode([
            'success' => true,
            'message' => 'Registration successful! Please check your email for further instructions.',
            'user_id' => $userId
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log("Registration error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred during registration. Please try again.']);
}
?>
