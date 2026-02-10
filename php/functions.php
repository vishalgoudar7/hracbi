<?php
require_once 'config.php';

// User management functions

function createUser($userData) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO users (
                first_name, last_name, email, phone, date_of_birth, gender,
                address, city, state, pincode, occupation, password_hash,
                membership_type, interests, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $interests = is_array($userData['interests']) ? implode(',', $userData['interests']) : $userData['interests'];
        
        $result = $stmt->execute([
            $userData['firstName'],
            $userData['lastName'],
            $userData['email'],
            $userData['phone'],
            $userData['dateOfBirth'],
            $userData['gender'],
            $userData['address'],
            $userData['city'],
            $userData['state'],
            $userData['pincode'],
            $userData['occupation'],
            password_hash($userData['password'], PASSWORD_DEFAULT),
            $userData['membershipType'],
            $interests
        ]);
        
        if ($result) {
            $userId = $pdo->lastInsertId();
            
            // Set membership expiry (1 year from now)
            $expiryDate = date('Y-m-d', strtotime('+1 year'));
            $stmt = $pdo->prepare("UPDATE users SET membership_expiry = ? WHERE id = ?");
            $stmt->execute([$expiryDate, $userId]);
            
            // Log activity
            logActivity($userId, 'user_registered', 'New user registration');
            
            // Send welcome email
            sendWelcomeEmail($userData['email'], $userData['firstName']);
            
            return $userId;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("User creation failed: " . $e->getMessage());
        return false;
    }
}

// Save KYC documents (Aadhaar/PAN) metadata linked to a user
function saveUserDocument($userId, $docType, $idNumber, $fileMeta) {
    global $pdo;

    $stmt = $pdo->prepare("
        INSERT INTO user_documents (
            user_id, doc_type, id_number, file_name, original_name, mime_type, file_size, created_at
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ON DUPLICATE KEY UPDATE
            id_number = VALUES(id_number),
            file_name = VALUES(file_name),
            original_name = VALUES(original_name),
            mime_type = VALUES(mime_type),
            file_size = VALUES(file_size),
            created_at = NOW()
    ");

    return $stmt->execute([
        $userId,
        $docType,
        $idNumber,
        $fileMeta['file_name'],
        $fileMeta['original_name'],
        $fileMeta['mime_type'],
        (int)$fileMeta['file_size'],
    ]);
}

function authenticateUser($email, $password) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? AND status = 'active'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password_hash'])) {
            // Update last login
            $stmt = $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            // Log activity
            logActivity($user['id'], 'user_login', 'User logged in');
            
            return $user;
        }
        
        return false;
    } catch (PDOException $e) {
        error_log("Authentication failed: " . $e->getMessage());
        return false;
    }
}

function getUserById($userId) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get user failed: " . $e->getMessage());
        return false;
    }
}

function updateUser($userId, $userData) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            UPDATE users SET 
                first_name = ?, last_name = ?, phone = ?, date_of_birth = ?,
                gender = ?, address = ?, city = ?, state = ?, pincode = ?,
                occupation = ?, updated_at = NOW()
            WHERE id = ?
        ");
        
        $result = $stmt->execute([
            $userData['firstName'],
            $userData['lastName'],
            $userData['phone'],
            $userData['dateOfBirth'],
            $userData['gender'],
            $userData['address'],
            $userData['city'],
            $userData['state'],
            $userData['pincode'],
            $userData['occupation'],
            $userId
        ]);
        
        if ($result) {
            logActivity($userId, 'profile_updated', 'User profile updated');
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("User update failed: " . $e->getMessage());
        return false;
    }
}

function changePassword($userId, $currentPassword, $newPassword) {
    global $pdo;
    
    try {
        // Verify current password
        $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            return false;
        }
        
        // Update password
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([password_hash($newPassword, PASSWORD_DEFAULT), $userId]);
        
        if ($result) {
            logActivity($userId, 'password_changed', 'User changed password');
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Password change failed: " . $e->getMessage());
        return false;
    }
}

function updateMembershipStatus($userId, $status) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("UPDATE users SET membership_status = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([$status, $userId]);
        
        if ($result) {
            logActivity($userId, 'membership_status_updated', "Status changed to: $status");
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Membership status update failed: " . $e->getMessage());
        return false;
    }
}

// Contact form functions

function saveContactMessage($data) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (
                first_name, last_name, email, phone, subject, message, ip_address, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
        ");
        
        $result = $stmt->execute([
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['phone'],
            $data['subject'],
            $data['message'],
            $_SERVER['REMOTE_ADDR']
        ]);
        
        if ($result) {
            // Send notification email to admin
            $subject = "New Contact Message: " . $data['subject'];
            $body = "
                <h3>New Contact Message</h3>
                <p><strong>Name:</strong> {$data['firstName']} {$data['lastName']}</p>
                <p><strong>Email:</strong> {$data['email']}</p>
                <p><strong>Phone:</strong> {$data['phone']}</p>
                <p><strong>Subject:</strong> {$data['subject']}</p>
                <p><strong>Message:</strong></p>
                <p>{$data['message']}</p>
            ";
            
            sendEmail(ADMIN_EMAIL, $subject, $body, true);
        }
        
        return $result;
    } catch (PDOException $e) {
        error_log("Contact message save failed: " . $e->getMessage());
        return false;
    }
}

// Email functions

function sendWelcomeEmail($email, $firstName) {
    $subject = "Welcome to HRACBI - Registration Successful";
    $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>Welcome to HRACBI</h1>
            </div>
            <div class='content'>
                <h2>Dear $firstName,</h2>
                <p>Thank you for registering with the Human Rights And Anticorruption Bureau of India (HRACBI).</p>
                <p>Your membership application has been received and is currently being processed. You will receive another email once your membership is approved.</p>
                <p><strong>What's Next?</strong></p>
                <ul>
                    <li>Your membership will be reviewed within 2-3 business days</li>
                    <li>You will receive payment instructions once approved</li>
                    <li>After payment, you'll get access to your digital member ID card</li>
                </ul>
                <p>If you have any questions, please contact us at support@hracbi.org or call +91 98765 43210.</p>
                <p>Best regards,<br>HRACBI Team</p>
            </div>
            <div class='footer'>
                <p>Human Rights And Anticorruption Bureau of India<br>
                Delhi Office: Lakshmi Park, Delhi | Belagavi Office: Belagavi, Karnataka</p>
            </div>
        </body>
        </html>
    ";
    
    return sendEmail($email, $subject, $body, true);
}

function sendPasswordResetEmail($email, $resetToken) {
    $resetLink = SITE_URL . "/reset-password.php?token=" . $resetToken;
    $subject = "Password Reset Request - HRACBI";
    $body = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .header { background: #1e40af; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .button { background: #1e40af; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 20px 0; }
                .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h1>Password Reset Request</h1>
            </div>
            <div class='content'>
                <p>You have requested to reset your password for your HRACBI account.</p>
                <p>Click the button below to reset your password:</p>
                <a href='$resetLink' class='button'>Reset Password</a>
                <p>If the button doesn't work, copy and paste this link into your browser:</p>
                <p>$resetLink</p>
                <p>This link will expire in 1 hour for security reasons.</p>
                <p>If you didn't request this password reset, please ignore this email.</p>
            </div>
            <div class='footer'>
                <p>Human Rights And Anticorruption Bureau of India</p>
            </div>
        </body>
        </html>
    ";
    
    return sendEmail($email, $subject, $body, true);
}

// Utility functions

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.html');
        exit();
    }
}

function checkSessionTimeout() {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
        session_unset();
        session_destroy();
        return false;
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function generateRandomToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function formatMembershipType($type) {
    return ucfirst(str_replace('-', ' ', $type));
}

function getMembershipFee($type) {
    $fees = MEMBERSHIP_FEES;
    return isset($fees[$type]) ? $fees[$type] : 0;
}

function isValidMembershipType($type) {
    return array_key_exists($type, MEMBERSHIP_FEES);
}

// File upload functions

function uploadFile($file, $allowedTypes = null, $maxSize = null) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    $allowedTypes = $allowedTypes ?: ALLOWED_IMAGE_TYPES;
    $maxSize = $maxSize ?: UPLOAD_MAX_SIZE;
    
    // Check file size
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    // Check file type
    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExtension, $allowedTypes)) {
        return false;
    }
    
    // Generate unique filename
    $filename = uniqid() . '.' . $fileExtension;
    $uploadPath = UPLOAD_PATH . $filename;
    
    // Create upload directory if it doesn't exist
    if (!is_dir(UPLOAD_PATH)) {
        mkdir(UPLOAD_PATH, 0755, true);
    }
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        return $filename;
    }
    
    return false;
}

// Statistics functions

function getDashboardStats() {
    global $pdo;
    
    try {
        $stats = [];
        
        // Total members
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'active'");
        $stats['total_members'] = $stmt->fetchColumn();
        
        // Active memberships
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE membership_status = 'active' AND membership_expiry > NOW()");
        $stats['active_memberships'] = $stmt->fetchColumn();
        
        // Pending applications
        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE membership_status = 'pending'");
        $stats['pending_applications'] = $stmt->fetchColumn();
        
        // Contact messages this month
        $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 MONTH)");
        $stats['monthly_contacts'] = $stmt->fetchColumn();
        
        return $stats;
    } catch (PDOException $e) {
        error_log("Dashboard stats failed: " . $e->getMessage());
        return [];
    }
}

// News and content functions

function getLatestNews($limit = 10) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE status = 'published' ORDER BY created_at DESC LIMIT ?");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Get news failed: " . $e->getMessage());
        return [];
    }
}

function getNewsById($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM news WHERE id = ? AND status = 'published'");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Get news by ID failed: " . $e->getMessage());
        return false;
    }
}
?>