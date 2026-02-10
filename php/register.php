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
<<<<<<< HEAD
$requiredFields = ['firstName', 'lastName', 'email', 'phone', 'dateOfBirth', 'gender', 'address', 'city', 'state', 'pincode', 'password', 'confirmPassword', 'membershipType'];
=======
$requiredFields = ['firstName', 'lastName', 'email', 'phone', 'dateOfBirth', 'gender', 'address', 'city', 'state', 'pincode', 'password', 'confirmPassword', 'membershipType', 'aadhaarNumber', 'panNumber'];
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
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

<<<<<<< HEAD
=======
// Validate Aadhaar (12 digits)
$aadhaarNumber = preg_replace('/\s+/', '', $userData['aadhaarNumber']);
if (!preg_match('/^[0-9]{12}$/', $aadhaarNumber)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid 12-digit Aadhaar number.']);
    exit();
}

// Validate PAN (ABCDE1234F)
$panNumber = strtoupper(preg_replace('/\s+/', '', $userData['panNumber']));
if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/', $panNumber)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid PAN number (e.g., ABCDE1234F).']);
    exit();
}

// Validate KYC files
$maxFileBytes = 2 * 1024 * 1024; // 2MB
$allowedMime = ['image/jpeg', 'image/png', 'application/pdf'];

function validateUpload($fileKey, $maxBytes, $allowedMime) {
    if (!isset($_FILES[$fileKey])) {
        return [false, 'Missing file upload.'];
    }
    $f = $_FILES[$fileKey];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return [false, 'File upload failed. Please try again.'];
    }
    if ($f['size'] > $maxBytes) {
        return [false, 'Each document must be 2MB or less.'];
    }
    // Server-side MIME check
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($f['tmp_name']);
    if (!$mime || !in_array($mime, $allowedMime, true)) {
        return [false, 'Only JPG, PNG or PDF files are allowed.'];
    }
    return [true, $mime];
}

[$okAadhaar, $aadhaarMimeOrErr] = validateUpload('aadhaarFile', $maxFileBytes, $allowedMime);
if (!$okAadhaar) {
    echo json_encode(['success' => false, 'message' => $aadhaarMimeOrErr]);
    exit();
}
[$okPan, $panMimeOrErr] = validateUpload('panFile', $maxFileBytes, $allowedMime);
if (!$okPan) {
    echo json_encode(['success' => false, 'message' => $panMimeOrErr]);
    exit();
}

>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
// Check if email already exists
try {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$userData['email']]);
    if ($stmt->fetch()) {
<<<<<<< HEAD
        echo json_encode(['success' => false, 'message' => 'This email is already registered. Please use a different email to add a new member.']);
=======
        echo json_encode(['success' => false, 'message' => 'An account with this email address already exists.']);
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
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
<<<<<<< HEAD
=======
        // Save KYC files (store on disk, save metadata in DB)
        $uploadDir = __DIR__ . '/../uploads/kyc';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        // Prevent directory listing (optional)
        if (!file_exists($uploadDir . '/index.html')) {
            file_put_contents($uploadDir . '/index.html', '');
        }

        $savedFiles = [];

        $saveOne = function($fileKey, $docType, $idNumber, $mime) use ($uploadDir, $userId, &$savedFiles) {
            $file = $_FILES[$fileKey];
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'application/pdf' => 'pdf'
            ];
            $ext = $extMap[$mime] ?? 'bin';
            $safeName = sprintf('%d_%s_%s_%s.%s',
                (int)$userId,
                $docType,
                date('YmdHis'),
                bin2hex(random_bytes(6)),
                $ext
            );

            $dest = $uploadDir . '/' . $safeName;
            if (!move_uploaded_file($file['tmp_name'], $dest)) {
                throw new Exception('Failed to save uploaded file.');
            }
            $savedFiles[] = $dest;

            // Save metadata
            $fileMeta = [
                'file_name' => 'uploads/kyc/' . $safeName,
                'original_name' => $file['name'],
                'mime_type' => $mime,
                'file_size' => (int)$file['size'],
            ];

            if (!saveUserDocument($userId, $docType, $idNumber, $fileMeta)) {
                throw new Exception('Failed to save document info.');
            }
        };

        try {
            $saveOne('aadhaarFile', 'aadhaar', $aadhaarNumber, $aadhaarMimeOrErr);
            $saveOne('panFile', 'pan', $panNumber, $panMimeOrErr);
        } catch (Exception $e) {
            // Cleanup files on failure
            foreach ($savedFiles as $p) {
                if (file_exists($p)) {
                    @unlink($p);
                }
            }
            // Rollback user if docs fail
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$userId]);
            throw $e;
        }

>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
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
<<<<<<< HEAD
?>
=======
?>
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
