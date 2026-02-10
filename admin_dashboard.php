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

// Check if user exists and has admin role
if (!$user || $user['role'] !== 'admin') {
    // Redirect non-admin users
    header('Location: dashboard.php'); // Redirect to member dashboard or login
    exit();
}

// Admin user is logged in and has the 'admin' role
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - HRACBI</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/dashboard.css"> <!-- Reusing dashboard styles for consistency -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Admin specific styles */
        .admin-sidebar .dashboard-nav ul li a.admin-users { background-color: #e0e7ff; color: #3f51b5; }
        .admin-sidebar .dashboard-nav ul li a.admin-users i { color: #3f51b5; }
        .admin-main .tab-content { padding: 20px; background-color: #fff; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .admin-main h3 { margin-bottom: 20px; color: #333; }
        .user-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .user-table th, .user-table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .user-table th { background-color: #f2f2f2; }
        .user-table tr:nth-child(even) { background-color: #f9f9f9; }
        .user-table .action-buttons button { margin-right: 5px; padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; }
        .user-table .action-buttons .edit-btn { background-color: #4CAF50; color: white; }
        .user-table .action-buttons .delete-btn { background-color: #f44336; color: white; }
        .user-table .action-buttons .view-btn { background-color: #2196F3; color: white; }
        .user-search-filter { display: flex; gap: 10px; margin-bottom: 20px; }
        .user-search-filter input, .user-search-filter select { padding: 8px; border: 1px solid #ddd; border-radius: 5px; }
        .pagination { margin-top: 20px; display: flex; justify-content: center; gap: 10px; }
        .pagination button { padding: 8px 15px; border: 1px solid #ddd; background-color: #f9f9f9; border-radius: 5px; cursor: pointer; }
        .pagination button.active { background-color: #1e40af; color: white; border-color: #1e40af; }
        .modal {
            display: none; /* Hidden by default */
            position: fixed; /* Stay in place */
            z-index: 1; /* Sit on top */
            left: 0;
            top: 0;
            width: 100%; /* Full width */
            height: 100%; /* Full height */
            overflow: auto; /* Enable scroll if needed */
            background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
        }
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto; /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 80%; /* Could be more or less, depending on screen size */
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
            width: calc(100% - 22px); /* Account for padding and border */
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box; /* Include padding and border in the element's total width and height */
        }
        .form-group button {
            padding: 10px 20px;
            background-color: #1e40af;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-group button:hover {
            background-color: #1a368a;
        }
<<<<<<< HEAD
=======

        /* KYC preview */
        .kyc-box { margin-top: 20px; padding: 15px; border: 1px solid #eee; border-radius: 10px; background: #fafafa; }
        .kyc-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .kyc-card { background: #fff; border: 1px solid #eee; border-radius: 10px; padding: 12px; }
        .kyc-card h4 { margin: 0 0 8px 0; font-size: 14px; }
        .kyc-meta { font-size: 12px; color: #555; margin: 6px 0 10px 0; }
        .kyc-thumb { width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px; border: 1px solid #eaeaea; }
        .kyc-actions a { display: inline-block; margin-right: 10px; font-size: 12px; }
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="HRACBI Logo" class="logo-img">
                    <div class="logo-text">
                        <h1>HRACBI Admin Panel</h1>
                        <p>Human Rights & Anti-Corruption Bureau of India</p>
                    </div>
                </div>
                <nav class="nav">
                    <ul class="nav-menu">
                        <li><a href="index.html">Home</a></li>
                        <li class="user-menu">
                            <a href="#" class="user-toggle">
                                <i class="fas fa-user-shield"></i> <?php echo htmlspecialchars($user['first_name']); ?> (Admin)
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="user-dropdown">
                                <li><a href="admin_dashboard.php"><i class="fas fa-cogs"></i> Admin Dashboard</a></li>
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

    <!-- Admin Dashboard Content -->
    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <h1>Admin Panel</h1>
                <p>Manage users, content, and settings.</p>
            </div>

            <div class="dashboard-grid">
                <!-- Admin Sidebar -->
                <div class="dashboard-sidebar admin-sidebar">
                    <nav class="dashboard-nav">
                        <ul>
                            <li><a href="#overview" class="nav-link active" data-tab="admin-overview"><i class="fas fa-tachometer-alt"></i> Overview</a></li>
                            <li><a href="#users" class="nav-link" data-tab="admin-users"><i class="fas fa-users"></i> Users</a></li>
                            <li><a href="#contact-messages" class="nav-link" data-tab="admin-contact-messages"><i class="fas fa-envelope"></i> Contact Messages</a></li>
                            <li><a href="#payments" class="nav-link" data-tab="admin-payments"><i class="fas fa-credit-card"></i> Payments</a></li>
                            <li><a href="#events" class="nav-link" data-tab="admin-events"><i class="fas fa-calendar-alt"></i> Events</a></li>
                            <li><a href="#resources" class="nav-link" data-tab="admin-resources"><i class="fas fa-book-open"></i> Resources</a></li>
                            <li><a href="#news" class="nav-link" data-tab="admin-news"><i class="fas fa-newspaper"></i> News</a></li>
                            <li><a href="#settings" class="nav-link" data-tab="admin-settings"><i class="fas fa-cog"></i> Settings</a></li>
                        </ul>
                    </nav>
                </div>

                <!-- Admin Main Content -->
                <div class="dashboard-main admin-main">
                    <!-- Admin Overview Tab -->
                    <div class="tab-content active" id="admin-overview">
                        <h3>Admin Overview</h3>
                        <p>Welcome to the Admin Panel. Use the sidebar to navigate and manage different aspects of the HRACBI platform.</p>
                        <!-- Quick stats or summary for admin -->
                        <div class="dashboard-cards">
                            <div class="dashboard-card">
                                <div class="card-icon"><i class="fas fa-users"></i></div>
                                <div class="card-content">
                                    <h3>Total Users</h3>
                                    <p id="totalUsersCount">Loading...</p>
                                </div>
                            </div>
                            <div class="dashboard-card">
                                <div class="card-icon"><i class="fas fa-user-check"></i></div>
                                <div class="card-content">
                                    <h3>Active Members</h3>
                                    <p id="activeMembersCount">Loading...</p>
                                </div>
                            </div>
                            <div class="dashboard-card">
                                <div class="card-icon"><i class="fas fa-hourglass-half"></i></div>
                                <div class="card-content">
                                    <h3>Pending Memberships</h3>
                                    <p id="pendingMembershipsCount">Loading...</p>
                                </div>
                            </div>
                            <div class="dashboard-card">
                                <div class="card-icon"><i class="fas fa-envelope-open-text"></i></div>
                                <div class="card-content">
                                    <h3>New Contact Messages</h3>
                                    <p id="newContactMessagesCount">Loading...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Tab -->
                    <div class="tab-content" id="admin-users">
                        <h3>Manage Users</h3>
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
                                <!-- User data will be loaded here by JavaScript -->
                                <tr><td colspan="7">Loading users...</td></tr>
                            </tbody>
                        </table>
                        <div class="pagination" id="userPagination">
                            <!-- Pagination buttons will be loaded here by JavaScript -->
                        </div>
                    </div>

                    <!-- Contact Messages Tab -->
                    <div class="tab-content" id="admin-contact-messages">
                        <h3>Manage Contact Messages</h3>
                        <p>Content for managing contact messages will go here.</p>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-content" id="admin-payments">
                        <h3>Manage Payments</h3>
                        <p>Content for managing payments will go here.</p>
                    </div>

                    <!-- Events Tab -->
                    <div class="tab-content" id="admin-events">
                        <h3>Manage Events</h3>
                        <p>Content for managing events will go here.</p>
                    </div>

                    <!-- Resources Tab -->
                    <div class="tab-content" id="admin-resources">
                        <h3>Manage Resources</h3>
                        <p>Content for managing resources will go here.</p>
                    </div>

                    <!-- News Tab -->
                    <div class="tab-content" id="admin-news">
                        <h3>Manage News</h3>
                        <p>Content for managing news will go here.</p>
                    </div>

                    <!-- Settings Tab -->
                    <div class="tab-content" id="admin-settings">
                        <h3>Site Settings</h3>
                        <p>Content for managing site settings will go here.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- User Details Modal -->
    <div id="userDetailsModal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h3>User Details</h3>
            <form id="editUserForm">
                <input type="hidden" id="editUserId" name="id">
                <div class="form-row">
                    <div class="form-group">
                        <label for="editFirstName">First Name</label>
                        <input type="text" id="editFirstName" name="firstName">
                    </div>
                    <div class="form-group">
                        <label for="editLastName">Last Name</label>
                        <input type="text" id="editLastName" name="lastName">
                    </div>
                </div>
                <div class="form-group">
                    <label for="editEmail">Email</label>
                    <input type="email" id="editEmail" name="email" readonly>
                </div>
                <div class="form-group">
                    <label for="editPhone">Phone</label>
                    <input type="tel" id="editPhone" name="phone">
                </div>
                <div class="form-group">
                    <label for="editDob">Date of Birth</label>
                    <input type="date" id="editDob" name="dateOfBirth">
                </div>
                <div class="form-group">
                    <label for="editGender">Gender</label>
                    <select id="editGender" name="gender">
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                        <option value="prefer-not-to-say">Prefer not to say</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editAddress">Address</label>
                    <textarea id="editAddress" name="address" rows="3"></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editCity">City</label>
                        <input type="text" id="editCity" name="city">
                    </div>
                    <div class="form-group">
                        <label for="editState">State</label>
                        <input type="text" id="editState" name="state">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="editPincode">PIN Code</label>
                        <input type="text" id="editPincode" name="pincode">
                    </div>
                    <div class="form-group">
                        <label for="editOccupation">Occupation</label>
                        <input type="text" id="editOccupation" name="occupation">
                    </div>
                </div>
                <div class="form-group">
                    <label for="editRole">Role</label>
                    <select id="editRole" name="role">
                        <option value="member">Member</option>
                        <option value="admin">Admin</option>
                        <option value="moderator">Moderator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editStatus">Account Status</label>
                    <select id="editStatus" name="status">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipType">Membership Type</label>
                    <select id="editMembershipType" name="membershipType">
                        <option value="individual">Individual</option>
                        <option value="student">Student</option>
                        <option value="senior">Senior</option>
                        <option value="organization">Organization</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipStatus">Membership Status</label>
                    <select id="editMembershipStatus" name="membershipStatus">
                        <option value="pending">Pending</option>
                        <option value="active">Active</option>
                        <option value="expired">Expired</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="editMembershipExpiry">Membership Expiry</label>
                    <input type="date" id="editMembershipExpiry" name="membershipExpiry">
                </div>
<<<<<<< HEAD
=======

                <!-- KYC Documents Preview (Aadhaar / PAN) -->
                <div class="kyc-box">
                    <h3 style="margin:0 0 10px 0;">KYC Documents</h3>
                    <div id="kycDocsContainer" class="kyc-grid">
                        <div class="kyc-card">Loading documents...</div>
                    </div>
                </div>
>>>>>>> 5d9bad6a39989c042e1fae4cd274158f508e9672
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Footer -->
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
    <script src="assets/js/admin_dashboard.js"></script>
</body>
</html>