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
if (!checkRateLimit($identifier, 5, 3600)) { // 5 messages per hour
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many messages sent. Please try again later.']);
    exit();
}

// Validate and sanitize input
$requiredFields = ['firstName', 'lastName', 'email', 'subject', 'message'];
$contactData = [];

foreach ($requiredFields as $field) {
    if (empty($_POST[$field])) {
        echo json_encode(['success' => false, 'message' => "Please fill in all required fields."]);
        exit();
    }
    $contactData[$field] = sanitizeInput($_POST[$field]);
}

// Optional phone field
$contactData['phone'] = sanitizeInput($_POST['phone'] ?? '');

// Additional validation
if (!validateEmail($contactData['email'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit();
}

if (!empty($contactData['phone']) && !validatePhone($contactData['phone'])) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid phone number.']);
    exit();
}

if (strlen($contactData['message']) < 10) {
    echo json_encode(['success' => false, 'message' => 'Message must be at least 10 characters long.']);
    exit();
}

// Validate subject
$validSubjects = ['general', 'complaint', 'legal-aid', 'membership', 'volunteer', 'media', 'other'];
if (!in_array($contactData['subject'], $validSubjects)) {
    echo json_encode(['success' => false, 'message' => 'Please select a valid subject.']);
    exit();
}

// Check for spam (basic check)
$spamWords = ['viagra', 'casino', 'lottery', 'winner', 'congratulations', 'click here', 'free money'];
$messageText = strtolower($contactData['message']);
foreach ($spamWords as $word) {
    if (strpos($messageText, $word) !== false) {
        echo json_encode(['success' => false, 'message' => 'Message appears to be spam.']);
        exit();
    }
}

try {
    // Save contact message
    $result = saveContactMessage($contactData);
    
    if ($result) {
        // Send auto-reply to user
        $subject = "Thank you for contacting HRACBI";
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
                    <h1>Thank You for Contacting Us</h1>
                </div>
                <div class='content'>
                    <h2>Dear {$contactData['firstName']},</h2>
                    <p>Thank you for reaching out to the Human Rights And Anti-Corruption Bureau of India (HRACBI).</p>
                    <p>We have received your message regarding: <strong>" . ucfirst(str_replace('-', ' ', $contactData['subject'])) . "</strong></p>
                    <p>Our team will review your message and respond within 2-3 business days. For urgent matters, please call our helpline at +91 96866 16555.</p>
                    <p><strong>Your Message:</strong></p>
                    <p style='background: #f8f9fa; padding: 15px; border-left: 4px solid #1e40af;'>{$contactData['message']}</p>
                    <p>Best regards,<br>HRACBI Support Team</p>
                </div>
                <div class='footer'>
                    <p>Human Rights And Anti-Corruption Bureau of India<br>
                    Delhi Office: Lakshmi Park, Delhi | Belagavi Office: Belagavi, Karnataka<br>
                    Email: info@hracbi.com | Phone: +91 96866 16555</p>
                </div>
            </body>
            </html>
        ";
        
        sendEmail($contactData['email'], $subject, $body, true);
        
        echo json_encode([
            'success' => true,
            'message' => 'Thank you for your message! We will get back to you within 2-3 business days.'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to send message. Please try again.']);
    }
    
} catch (Exception $e) {
    error_log("Contact form error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'An error occurred. Please try again.']);
}
?>