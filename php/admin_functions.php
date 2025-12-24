<?php
session_start(); // Start session at the very beginning
require_once 'config.php';
require_once 'functions.php'; // For logActivity and other common functions

// Function to get all users with pagination, search, and filters
function getAllUsers($search = '', $roleFilter = '', $statusFilter = '', $membershipStatusFilter = '', $limit = 10, $offset = 0) {
    global $pdo;
    $sql = "SELECT id, first_name, last_name, email, phone, role, status, membership_type, membership_status, membership_expiry FROM users WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }
    if (!empty($roleFilter)) {
        $sql .= " AND role = ?";
        $params[] = $roleFilter;
    }
    if (!empty($statusFilter)) {
        $sql .= " AND status = ?";
        $params[] = $statusFilter;
    }
    if (!empty($membershipStatusFilter)) {
        $sql .= " AND membership_status = ?";
        $params[] = $membershipStatusFilter;
    }

    $sql .= " ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting all users: " . $e->getMessage());
        return [];
    }
}

// Function to get total user count for pagination
function getTotalUserCount($search = '', $roleFilter = '', $statusFilter = '', $membershipStatusFilter = '') {
    global $pdo;
    $sql = "SELECT COUNT(*) FROM users WHERE 1=1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }
    if (!empty($roleFilter)) {
        $sql .= " AND role = ?";
        $params[] = $roleFilter;
    }
    if (!empty($statusFilter)) {
        $sql .= " AND status = ?";
        $params[] = $statusFilter;
    }
    if (!empty($membershipStatusFilter)) {
        $sql .= " AND membership_status = ?";
        $params[] = $membershipStatusFilter;
    }

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log("Error getting total user count: " . $e->getMessage());
        return 0;
    }
}

// Function to get a single user's details for viewing/editing
function getFullUserDetails($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare(
            "SELECT id, first_name, last_name, email, phone, date_of_birth, gender, address, city, state, pincode,
                    occupation, role, status, membership_type, membership_status, membership_expiry
             FROM users
             WHERE id = ?"
        );
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting full user details: " . $e->getMessage());
        return false;
    }
}

function canViewUsers($user) {
    return $user && in_array($user['role'] ?? '', ['admin', 'moderator'], true);
}

function isAdminUser($user) {
    return $user && ($user['role'] ?? '') === 'admin';
}

// Fetch Aadhaar/PAN document metadata for a user
function getUserDocuments($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare(
            "SELECT id, user_id, doc_type, id_number, file_name, original_name, mime_type, file_size, created_at
             FROM user_documents
             WHERE user_id = ?
             ORDER BY doc_type ASC"
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log('Error getting user documents: ' . $e->getMessage());
        return [];
    }
}

// Function to update user details from admin panel
function adminUpdateUser($userId, $userData) {
    global $pdo;
    try {
        $sql = "UPDATE users SET ";
        $updates = [];
        $params = [];

        if (isset($userData['firstName'])) { $updates[] = "first_name = ?"; $params[] = $userData['firstName']; }
        if (isset($userData['lastName'])) { $updates[] = "last_name = ?"; $params[] = $userData['lastName']; }
        if (isset($userData['phone'])) { $updates[] = "phone = ?"; $params[] = $userData['phone']; }
        if (isset($userData['dateOfBirth'])) { $updates[] = "date_of_birth = ?"; $params[] = $userData['dateOfBirth']; }
        if (isset($userData['gender'])) { $updates[] = "gender = ?"; $params[] = $userData['gender']; }
        if (isset($userData['address'])) { $updates[] = "address = ?"; $params[] = $userData['address']; }
        if (isset($userData['city'])) { $updates[] = "city = ?"; $params[] = $userData['city']; }
        if (isset($userData['state'])) { $updates[] = "state = ?"; $params[] = $userData['state']; }
        if (isset($userData['pincode'])) { $updates[] = "pincode = ?"; $params[] = $userData['pincode']; }
        if (isset($userData['occupation'])) { $updates[] = "occupation = ?"; $params[] = $userData['occupation']; }
        if (isset($userData['role'])) { $updates[] = "role = ?"; $params[] = $userData['role']; }
        if (isset($userData['status'])) { $updates[] = "status = ?"; $params[] = $userData['status']; }
        if (isset($userData['membershipType'])) { $updates[] = "membership_type = ?"; $params[] = $userData['membershipType']; }
        if (isset($userData['membershipStatus'])) { $updates[] = "membership_status = ?"; $params[] = $userData['membershipStatus']; }
        if (isset($userData['membershipExpiry'])) { $updates[] = "membership_expiry = ?"; $params[] = $userData['membershipExpiry']; }

        if (empty($updates)) {
            return false; // No data to update
        }

        $sql .= implode(", ", $updates) . ", updated_at = NOW() WHERE id = ?";
        $params[] = $userId;

        $stmt = $pdo->prepare($sql);
        $result = $stmt->execute($params);

        if ($result) {
            logActivity($_SESSION['user_id'], 'admin_user_updated', "Admin updated user ID: $userId");
        }
        return $result;
    } catch (PDOException $e) {
        error_log("Admin user update failed: " . $e->getMessage());
        return false;
    }
}

// Function to delete a user
function deleteUser($userId) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $result = $stmt->execute([$userId]);

        if ($result) {
            logActivity($_SESSION['user_id'], 'admin_user_deleted', "Admin deleted user ID: $userId");
        }
        return $result;
    } catch (PDOException $e) {
        error_log("Delete user failed: " . $e->getMessage());
        return false;
    }
}

// Function to get dashboard stats for admin overview
function getAdminDashboardStats() {
    global $pdo;
    $stats = [];
    try {
        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
        $stats['totalUsers'] = $stmt->fetchColumn();

        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE membership_status = 'active'");
        $stats['activeMembers'] = $stmt->fetchColumn();

        $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE membership_status = 'pending'");
        $stats['pendingMemberships'] = $stmt->fetchColumn();

        $stmt = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE status = 'new'");
        $stats['newContactMessages'] = $stmt->fetchColumn();

        return $stats;
    } catch (PDOException $e) {
        error_log("Error getting admin dashboard stats: " . $e->getMessage());
        return [];
    }
}

// API endpoint for fetching users
if (isset($_GET['action']) && $_GET['action'] === 'getUsers') {
    header('Content-Type: application/json');
    
    // Basic authentication check (more robust check should be in place for production)
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: User not logged in.']);
        exit();
    }
    $currentUser = getUserById($_SESSION['user_id']);
    if (!canViewUsers($currentUser)) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Insufficient permissions.']);
        exit();
    }

    $search = $_GET['search'] ?? '';
    $roleFilter = $_GET['role'] ?? '';
    $statusFilter = $_GET['status'] ?? '';
    $membershipStatusFilter = $_GET['membershipStatus'] ?? '';
    $limit = (int)($_GET['limit'] ?? 10);
    $offset = (int)($_GET['offset'] ?? 0);

    $users = getAllUsers($search, $roleFilter, $statusFilter, $membershipStatusFilter, $limit, $offset);
    $totalUsers = getTotalUserCount($search, $roleFilter, $statusFilter, $membershipStatusFilter);

    echo json_encode(['success' => true, 'users' => $users, 'total' => $totalUsers]);
    exit();
}

// API endpoint for fetching a single user's details
if (isset($_GET['action']) && $_GET['action'] === 'getUserDetails') {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: User not logged in.']);
        exit();
    }
    $currentUser = getUserById($_SESSION['user_id']);
    if (!canViewUsers($currentUser)) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Insufficient permissions.']);
        exit();
    }
    $userId = (int)($_GET['userId'] ?? 0);
    if ($userId > 0) {
        try {
            $user = getFullUserDetails($userId);
            if ($user) {
                $documents = isAdminUser($currentUser) ? getUserDocuments($userId) : [];
                echo json_encode(['success' => true, 'user' => $user, 'documents' => $documents]);
            } else {
                echo json_encode(['success' => false, 'message' => 'User not found']);
            }
        } catch (Exception $e) {
            error_log("API Error (getUserDetails): " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred while fetching user details.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
    exit();
}

// API endpoint for updating user details
if (isset($_POST['action']) && $_POST['action'] === 'updateUser') {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: User not logged in.']);
        exit();
    }
    $currentUser = getUserById($_SESSION['user_id']);
    if (!isAdminUser($currentUser)) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Not an admin user.']);
        exit();
    }
    $userId = (int)($_POST['id'] ?? 0);
    if ($userId > 0) {
        $userData = $_POST;
        unset($userData['action']); // Remove action field
        unset($userData['id']); // Remove id field
        unset($userData['email']); // Email should not be updated via this form

        try {
            if (adminUpdateUser($userId, $userData)) {
                echo json_encode(['success' => true, 'message' => 'User updated successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to update user']);
            }
        } catch (Exception $e) {
            error_log("API Error (updateUser): " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred while updating user.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
    exit();
}

// API endpoint for deleting a user
if (isset($_POST['action']) && $_POST['action'] === 'deleteUser') {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: User not logged in.']);
        exit();
    }
    $currentUser = getUserById($_SESSION['user_id']);
    if (!isAdminUser($currentUser)) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Not an admin user.']);
        exit();
    }
    $userId = (int)($_POST['userId'] ?? 0);
    if ($userId > 0) {
        try {
            if (deleteUser($userId)) {
                echo json_encode(['success' => true, 'message' => 'User deleted successfully']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete user']);
            }
        } catch (Exception $e) {
            error_log("API Error (deleteUser): " . $e->getMessage());
            echo json_encode(['success' => false, 'message' => 'An error occurred while deleting user.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid user ID']);
    }
    exit();
}

// API endpoint for fetching admin dashboard stats
if (isset($_GET['action']) && $_GET['action'] === 'getAdminStats') {
    header('Content-Type: application/json');
    if (!isset($_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: User not logged in.']);
        exit();
    }
    $currentUser = getUserById($_SESSION['user_id']);
    if (!isAdminUser($currentUser)) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized: Not an admin user.']);
        exit();
    }
    try {
        $stats = getAdminDashboardStats();
        echo json_encode(['success' => true, 'stats' => $stats]);
    } catch (Exception $e) {
        error_log("API Error (getAdminStats): " . $e->getMessage());
        echo json_encode(['success' => false, 'message' => 'An error occurred while fetching admin stats.']);
    }
    exit();
}

?>
