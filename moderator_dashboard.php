<?php
session_start();
require_once 'php/config.php';
require_once 'php/functions.php'; // Contains getUserById

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

if (!$user) {
    header('Location: login.html');
    exit();
}

// Only moderators can access this dashboard
if ($user['role'] === 'admin') {
    header('Location: admin_dashboard.php');
    exit();
}
if ($user['role'] !== 'moderator') {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Moderator Dashboard - HRACBI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .moderator-sidebar .dashboard-nav ul li a.moderator-users { background-color: #e0e7ff; color: #3f51b5; }
        .moderator-sidebar .dashboard-nav ul li a.moderator-users i { color: #3f51b5; }
        .moderator-main .tab-content { padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .moderator-main h3 { margin-bottom: 20px; color: #333; }
        .user-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .user-table th, .user-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .user-table th { background-color: #f2f2f2; }
        .user-table tr:nth-child(even) { background-color: #f9f9f9; }
        .user-table .action-buttons button { margin-right: 5px; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .user-table .action-buttons .view-btn { background-color: #2196F3; color: white; }
        .user-search-filter { display: flex; gap: 10px; margin-bottom: 20px; }
        .user-search-filter input, .user-search-filter select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .pagination { margin-top: 20px; display: flex; justify-content: center; gap: 10px; }
        .pagination button { padding: 8px 15px; border: 1px solid #ddd; background-color: #f9f9f9; border-radius: 5px; cursor: pointer; }
        .pagination button.active { background-color: #1e40af; color: white; border-color: #1e40af; }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
            position: relative;
        }
        .close-button {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close-button:hover,
        .close-button:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group input[type="date"],
        .form-group select,
        .form-group textarea {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }
        .form-group textarea { resize: vertical; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .view-only-note { font-size: 12px; color: #666; margin-top: -10px; }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="HRACBI Logo" class="logo-img">
                    <div class="logo-text">
                        <h1>HRACBI Moderator Panel</h1>
                        <p>Human Rights & Anti-Corruption Bureau of India</p>
                    </div>
                </div>
                <nav class="nav">
                    <ul class="nav-menu">
                        <li><a href="index.html">Home</a></li>
                        <li class="user-menu">
                            <a href="#" class="user-toggle">
                                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($user['first_name']); ?> (Moderator)
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="user-dropdown">
                                <li><a href="moderator_dashboard.php"><i class="fas fa-eye"></i> Moderator Dashboard</a></li>
                                <li><a href="dashboard.php"><i class="fas fa-dashboard"></i> Member Dashboard</a></li>
                                <li><a href="php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <h1>Moderator Panel</h1>
                <p>View users and their details.</p>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-sidebar moderator-sidebar">
                    <nav class="dashboard-nav">
                        <ul>
                            <li><a href="#users" class="nav-link active moderator-users" data-tab="moderator-users"><i class="fas fa-users"></i> Users</a></li>
                        </ul>
                    </nav>
                </div>

                <div class="dashboard-main moderator-main">
                    <div class="tab-content active" id="moderator-users">
                        <h3>Users</h3>
                        <p class="view-only-note">View-only access for user details.</p>
                        <div class="user-search-filter">
                            <input type="text" id="userSearch" placeholder="Search by name or email...">
                            <select id="userRoleFilter">
                                <option value="">All Roles</option>
                                <option value="admin">Admin</option>
                                <option value="member">Member</option>
                                <option value="moderator">Moderator</option>
                            </select>
                            <select id="userStatusFilter">
                                <option value="">All Statuses</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="suspended">Suspended</option>
                            </select>
                            <select id="userMembershipStatusFilter">
                                <option value="">All Membership Statuses</option>
                                <option value="active">Active</option>
                                <option value="pending">Pending</option>
                                <option value="expired">Expired</option>
                                <option value="suspended">Suspended</option>
                            </select>
                        </div>
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Membership</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="userTableBody">
                                <tr><td colspan="7">Loading users...</td></tr>
                            </tbody>
                        </table>
                        <div class="pagination" id="userPagination"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div id="userDetailsModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>User Details</h3>
            <form id="viewUserForm">
                <input type="hidden" id="editUserId" name="id">
                <div class="form-row">
                    <div class="form-group">
                        <label for="editFirstName">First Name</label>
                        <input type="text" id="editFirstName" name="firstName" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editLastName">Last Name</label>
                        <input type="text" id="editLastName" name="lastName" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" id="editEmail" name="email" readonly>
                </div>
                <div class="form-group">
                    <label for="editPhone">Phone</label>
                    <input type="tel" id="editPhone" name="phone" readonly>
                </div>
                <div class="form-group">
                    <label for="editDob">Date of Birth</label>
                    <input type="date" id="editDob" name="dateOfBirth" readonly>
                </div>
                <div class="form-group">
                    <label for="editGender">Gender</label>
                    <select id="editGender" name="gender" disabled>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                        <option value="prefer-not-to-say">Prefer not to say</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editAddress">Address</label>
                    <textarea id="editAddress" name="address" rows="3" readonly></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editCity">City</label>
                        <input type="text" id="editCity" name="city" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editState">State</label>
                        <input type="text" id="editState" name="state" readonly>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editPincode">PIN Code</label>
                        <input type="text" id="editPincode" name="pincode" readonly>
                    </div>
                    <div class="form-group">
                        <label for="editOccupation">Occupation</label>
                        <input type="text" id="editOccupation" name="occupation" readonly>
                    </div>
                </div>
                <div class="form-group">
                    <label for="editRole">Role</label>
                    <select id="editRole" name="role" disabled>
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                        <option value="moderator">Moderator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editStatus">Account Status</label>
                    <select id="editStatus" name="status" disabled>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipType">Membership Type</label>
                    <select id="editMembershipType" name="membershipType" disabled>
                        <option value="individual">Individual</option>
                        <option value="student">Student</option>
                        <option value="senior">Senior</option>
                        <option value="organization">Organization</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipStatus">Membership Status</label>
                    <select id="editMembershipStatus" name="membershipStatus" disabled>
                        <option value="pending">Pending</option>
                        <option value="active">Active</option>
                        <option value="expired">Expired</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipExpiry">Membership Expiry</label>
                    <input type="date" id="editMembershipExpiry" name="membershipExpiry" readonly>
                </div>
            </form>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="assets/images/logo.png" alt="HRACBI Logo">
                        <h3>HRACBI</h3>
                    </div>
                    <p>Fighting for justice, transparency, and human rights across India since 2024.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="news.html">News & Updates</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Our Services</h4>
                    <ul>
                        <li><a href="#">Human Rights</a></li>
                        <li><a href="#">Anti-Corruption</a></li>
                        <li><a href="#">Legal Aid</a></li>
                        <li><a href="#">Advocacy</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Delhi Office: Lakshmi Park, Delhi</p>
                        <p><i class="fas fa-map-marker-alt"></i> Belagavi Office, Karnataka</p>
                        <p><i class="fas fa-phone"></i> +91 96866 16555</p>
                        <p><i class="fas fa-envelope"></i> info@hracbi.com</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Human Rights & Anti-Corruption Bureau of India. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/main.js"></script>
    <script src="assets/js/moderator_dashboard.js"></script>
</body>
</html>
