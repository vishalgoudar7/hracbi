<?php
session_start();
require_once 'php/config.php';
require_once 'php/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

if (!$user) {
    session_destroy();
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Human Rights & Anti-Corruption Bureau of India</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">
    <link rel="stylesheet" href="assets/css/dashboard.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <img src="assets/images/logo.png" alt="HRACBI Logo" class="logo-img">
                    <div class="logo-text">
                        <h1>Human Rights & Anti-Corruption Bureau of India</h1>
                        <p>Member Dashboard</p>
                    </div>
                </div>
                <nav class="nav">
                    <ul class="nav-menu">
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="news.html">News & Updates</a></li>
                        <li><a href="contact.html">Contact</a></li>
                        <li class="user-menu">
                            <a href="#" class="user-toggle">
                                <i class="fas fa-user"></i> <?php echo htmlspecialchars($user['first_name']); ?>
                                <i class="fas fa-chevron-down"></i>
                            </a>
                            <ul class="user-dropdown">
                                <li><a href="dashboard.php"><i class="fas fa-dashboard"></i> Dashboard</a></li>
                                <li><a href="#profile" onclick="showTab('profile');"><i class="fas fa-user-edit"></i> Profile</a></li>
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

    <!-- Dashboard Content -->
    <section class="dashboard-section">
        <div class="container">
            <div class="dashboard-header">
                <h1>Welcome back, <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>!</h1>
                <p>Member since <?php echo date('F Y', strtotime($user['created_at'])); ?></p>
            </div>

            <div class="dashboard-grid">
                <!-- Sidebar -->
                <div class="dashboard-sidebar">
                    <nav class="dashboard-nav">
                        <ul>
                            <li><a href="#overview" class="nav-link active" data-tab="overview"><i class="fas fa-dashboard"></i> Overview</a></li>
                            <li><a href="#profile" class="nav-link" data-tab="profile"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a href="#membership" class="nav-link" data-tab="membership"><i class="fas fa-id-card"></i> Membership</a></li>
                            <li><a href="#payments" class="nav-link" data-tab="payments"><i class="fas fa-credit-card"></i> Payments</a></li>
                            <li><a href="#resources" class="nav-link" data-tab="resources"><i class="fas fa-book"></i> Resources</a></li>
                            <li><a href="#events" class="nav-link" data-tab="events"><i class="fas fa-calendar"></i> Events</a></li>
                            <li><a href="#support" class="nav-link" data-tab="support"><i class="fas fa-headset"></i> Support</a></li>
                        </ul>
                    </nav>
                </div>

                <!-- Main Content -->
                <div class="dashboard-main">
                    <!-- Overview Tab -->
                    <div class="tab-content active" id="overview">
                        <div class="dashboard-cards">
                            <div class="dashboard-card">
                                <div class="card-icon">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Membership Status</h3>
                                    <p class="status <?php echo strtolower($user['membership_status']); ?>">
                                        <?php echo ucfirst($user['membership_status']); ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="dashboard-card">
                                <div class="card-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Membership Expires</h3>
                                    <p><?php echo $user['membership_expiry'] ? date('M d, Y', strtotime($user['membership_expiry'])) : 'N/A'; ?></p>
                                </div>
                            </div>
                            
                            <div class="dashboard-card">
                                <div class="card-icon">
                                    <i class="fas fa-trophy"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Member Type</h3>
                                    <p><?php echo ucfirst(str_replace('-', ' ', $user['membership_type'])); ?></p>
                                </div>
                            </div>
                            
                            <div class="dashboard-card">
                                <div class="card-icon">
                                    <i class="fas fa-bell"></i>
                                </div>
                                <div class="card-content">
                                    <h3>Notifications</h3>
                                    <p>3 New</p>
                                </div>
                            </div>
                        </div>

                        <div class="recent-activity">
                            <h3>Recent Activity</h3>
                            <div class="activity-list">
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fas fa-user-plus"></i>
                                    </div>
                                    <div class="activity-content">
                                        <h4>Account Created</h4>
                                        <p>Welcome to HRACBI! Your membership application is being processed.</p>
                                        <span class="activity-date"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                                    </div>
                                </div>
                                
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="activity-content">
                                        <h4>Welcome Email Sent</h4>
                                        <p>Check your email for important membership information.</p>
                                        <span class="activity-date"><?php echo date('M d, Y', strtotime($user['created_at'])); ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="quick-actions">
                            <h3>Quick Actions</h3>
                            <div class="action-buttons">
                                <a href="#" class="btn btn-primary" onclick="showTab('membership')">
                                    <i class="fas fa-download"></i> Download ID Card
                                </a>
                                <a href="#" class="btn btn-secondary" onclick="showTab('payments')">
                                    <i class="fas fa-credit-card"></i> Make Payment
                                </a>
                                <a href="#" class="btn btn-outline" onclick="showTab('support')">
                                    <i class="fas fa-headset"></i> Get Support
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Profile Tab -->
                    <div class="tab-content" id="profile">
                        <div class="profile-section">
                            <h3>Personal Information</h3>
                            <form id="profileForm" class="profile-form">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="firstName">First Name</label>
                                        <input type="text" id="firstName" name="firstName" value="<?php echo htmlspecialchars($user['first_name']); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="lastName">Last Name</label>
                                        <input type="text" id="lastName" name="lastName" value="<?php echo htmlspecialchars($user['last_name']); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="email">Email Address</label>
                                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone Number</label>
                                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="dateOfBirth">Date of Birth</label>
                                        <input type="date" id="dateOfBirth" name="dateOfBirth" value="<?php echo $user['date_of_birth']; ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="gender">Gender</label>
                                        <select id="gender" name="gender">
                                            <option value="male" <?php echo $user['gender'] == 'male' ? 'selected' : ''; ?>>Male</option>
                                            <option value="female" <?php echo $user['gender'] == 'female' ? 'selected' : ''; ?>>Female</option>
                                            <option value="other" <?php echo $user['gender'] == 'other' ? 'selected' : ''; ?>>Other</option>
                                            <option value="prefer-not-to-say" <?php echo $user['gender'] == 'prefer-not-to-say' ? 'selected' : ''; ?>>Prefer not to say</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                    <label for="address">Address</label>
                                    <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="city">City</label>
                                        <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($user['city']); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="state">State</label>
                                        <input type="text" id="state" name="state" value="<?php echo htmlspecialchars($user['state']); ?>">
                                    </div>
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="pincode">PIN Code</label>
                                        <input type="text" id="pincode" name="pincode" value="<?php echo htmlspecialchars($user['pincode']); ?>">
                                    </div>
                                    <div class="form-group">
                                        <label for="occupation">Occupation</label>
                                        <input type="text" id="occupation" name="occupation" value="<?php echo htmlspecialchars($user['occupation']); ?>">
                                    </div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">Update Profile</button>
                            </form>
                        </div>
                    </div>

                    <!-- Membership Tab -->
                    <div class="tab-content" id="membership">
                        <div class="membership-section">
                            <h3>Membership Details</h3>
                            
                            <div class="membership-card">
                                <div class="membership-header">
                                    <h4>Digital Member ID Card</h4>
                                    <span class="membership-id">ID: HRACBI<?php echo str_pad($user['id'], 6, '0', STR_PAD_LEFT); ?></span>
                                </div>
                                
                                <div class="id-card">
                                    <div class="id-card-header">
                                        <img src="assets/images/logo.png" alt="HRACBI Logo" class="id-logo">
                                        <div class="org-info">
                                            <h5>Human Rights & Anti-Corruption Bureau of India</h5>
                                            <p>Member ID Card</p>
                                        </div>
                                    </div>
                                    
                                    <div class="id-card-body">
                                        <div class="member-photo">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="member-details">
                                            <h4><?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?></h4>
                                            <p><strong>Member ID:</strong> HRACBI<?php echo str_pad($user['id'], 6, '0', STR_PAD_LEFT); ?></p>
                                            <p><strong>Type:</strong> <?php echo ucfirst(str_replace('-', ' ', $user['membership_type'])); ?></p>
                                            <p><strong>Valid Until:</strong> <?php echo $user['membership_expiry'] ? date('M Y', strtotime($user['membership_expiry'])) : 'N/A'; ?></p>
                                            <p><strong>Status:</strong> <span class="status <?php echo strtolower($user['membership_status']); ?>"><?php echo ucfirst($user['membership_status']); ?></span></p>
                                        </div>
                                    </div>
                                    
                                    <div class="id-card-footer">
                                        <div class="qr-code">
                                            <i class="fas fa-qrcode"></i>
                                        </div>
                                        <div class="card-info">
                                            <p>Issued: <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                                            <p>www.hracbi.org</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-actions">
                                    <button class="btn btn-primary" onclick="downloadIDCard()">
                                        <i class="fas fa-download"></i> Download ID Card
                                    </button>
                                    <button class="btn btn-secondary" onclick="printIDCard()">
                                        <i class="fas fa-print"></i> Print ID Card
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payments Tab -->
                    <div class="tab-content" id="payments">
                        <div class="payments-section">
                            <h3>Payment History & Renewals</h3>
                            
                            <div class="payment-summary">
                                <div class="payment-card">
                                    <h4>Current Membership</h4>
                                    <div class="payment-details">
                                        <p><strong>Type:</strong> <?php echo ucfirst(str_replace('-', ' ', $user['membership_type'])); ?></p>
                                        <p><strong>Status:</strong> <span class="status <?php echo strtolower($user['membership_status']); ?>"><?php echo ucfirst($user['membership_status']); ?></span></p>
                                        <p><strong>Expires:</strong> <?php echo $user['membership_expiry'] ? date('M d, Y', strtotime($user['membership_expiry'])) : 'N/A'; ?></p>
                                    </div>
                                    
                                    <?php if ($user['membership_status'] == 'pending'): ?>
                                    <div class="payment-action">
                                        <p class="payment-note">Complete your membership payment to activate your account.</p>
                                        <button class="btn btn-primary" onclick="makePayment()">
                                            <i class="fas fa-credit-card"></i> Pay Now
                                        </button>
                                    </div>
                                    <?php elseif ($user['membership_expiry'] && strtotime($user['membership_expiry']) < strtotime('+30 days')): ?>
                                    <div class="payment-action">
                                        <p class="payment-note">Your membership expires soon. Renew now to continue enjoying benefits.</p>
                                        <button class="btn btn-primary" onclick="renewMembership()">
                                            <i class="fas fa-refresh"></i> Renew Membership
                                        </button>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="payment-history">
                                <h4>Payment History</h4>
                                <div class="payment-table">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Description</th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Receipt</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td colspan="5" class="no-data">No payment history available</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resources Tab -->
                    <div class="tab-content" id="resources">
                        <div class="resources-section">
                            <h3>Member Resources</h3>
                            
                            <div class="resources-grid">
                                <div class="resource-card">
                                    <div class="resource-icon">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <h4>Legal Guides</h4>
                                    <p>Access comprehensive legal guides and resources for human rights and anti-corruption matters.</p>
                                    <a href="#" class="btn btn-outline">View Guides</a>
                                </div>
                                
                                <div class="resource-card">
                                    <div class="resource-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <h4>Forms & Documents</h4>
                                    <p>Download important forms, applications, and legal documents.</p>
                                    <a href="#" class="btn btn-outline">Download Forms</a>
                                </div>
                                
                                <div class="resource-card">
                                    <div class="resource-icon">
                                        <i class="fas fa-video"></i>
                                    </div>
                                    <h4>Training Videos</h4>
                                    <p>Watch educational videos on rights awareness and legal procedures.</p>
                                    <a href="#" class="btn btn-outline">Watch Videos</a>
                                </div>
                                
                                <div class="resource-card">
                                    <div class="resource-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <h4>Emergency Contacts</h4>
                                    <p>Important contact numbers for legal aid and emergency assistance.</p>
                                    <a href="#" class="btn btn-outline">View Contacts</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Events Tab -->
                    <div class="tab-content" id="events">
                        <div class="events-section">
                            <h3>Events & Updates</h3>
                            
                            <div class="events-list">
                                <div class="event-card">
                                    <div class="event-date">
                                        <span class="day">25</span>
                                        <span class="month">Dec</span>
                                    </div>
                                    <div class="event-content">
                                        <h4>Human Rights Awareness Workshop</h4>
                                        <p><i class="fas fa-map-marker-alt"></i> Delhi Office</p>
                                        <p><i class="fas fa-clock"></i> 10:00 AM - 4:00 PM</p>
                                        <p>Join us for a comprehensive workshop on human rights awareness and legal procedures.</p>
                                        <a href="#" class="btn btn-primary btn-sm">Register</a>
                                    </div>
                                </div>
                                
                                <div class="event-card">
                                    <div class="event-date">
                                        <span class="day">30</span>
                                        <span class="month">Dec</span>
                                    </div>
                                    <div class="event-content">
                                        <h4>Anti-Corruption Campaign Launch</h4>
                                        <p><i class="fas fa-map-marker-alt"></i> Belagavi Office</p>
                                        <p><i class="fas fa-clock"></i> 2:00 PM - 6:00 PM</p>
                                        <p>Launch of our new anti-corruption awareness campaign in Karnataka region.</p>
                                        <a href="#" class="btn btn-primary btn-sm">Register</a>
                                    </div>
                                </div>
                                
                                <div class="event-card">
                                    <div class="event-date">
                                        <span class="day">05</span>
                                        <span class="month">Jan</span>
                                    </div>
                                    <div class="event-content">
                                        <h4>Legal Aid Training Program</h4>
                                        <p><i class="fas fa-globe"></i> Online Event</p>
                                        <p><i class="fas fa-clock"></i> 11:00 AM - 1:00 PM</p>
                                        <p>Online training program for volunteers interested in providing legal aid assistance.</p>
                                        <a href="#" class="btn btn-primary btn-sm">Register</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Support Tab -->
                    <div class="tab-content" id="support">
                        <div class="support-section">
                            <h3>Support & Assistance</h3>
                            
                            <div class="support-options">
                                <div class="support-card">
                                    <div class="support-icon">
                                        <i class="fas fa-headset"></i>
                                    </div>
                                    <h4>Contact Support</h4>
                                    <p>Get help with your membership, technical issues, or general inquiries.</p>
                                    <div class="support-contacts">
                                        <p><i class="fas fa-phone"></i> +91 96866 16555</p>
                                        <p><i class="fas fa-envelope"></i> info@hracbi.com</p>
                                    </div>
                                    <a href="contact.html" class="btn btn-primary">Contact Us</a>
                                </div>
                                
                                <div class="support-card">
                                    <div class="support-icon">
                                        <i class="fas fa-gavel"></i>
                                    </div>
                                    <h4>Legal Aid</h4>
                                    <p>Request legal assistance for human rights violations or corruption cases.</p>
                                    <div class="support-contacts">
                                        <p><i class="fas fa-phone"></i> +91 96866 16555 (24/7)</p>
                                        <p><i class="fas fa-envelope"></i> info@hracbi.com</p>
                                    </div>
                                    <a href="#" class="btn btn-primary">Request Legal Aid</a>
                                </div>
                                
                                <div class="support-card">
                                    <div class="support-icon">
                                        <i class="fas fa-question-circle"></i>
                                    </div>
                                    <h4>FAQ</h4>
                                    <p>Find answers to frequently asked questions about membership and services.</p>
                                    <a href="#" class="btn btn-outline">View FAQ</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
    <script src="assets/js/dashboard.js"></script>
</body>
</html>