-- HRACBI Database Schema
-- Human Rights And Anticorruption Bureau of India

-- Create database
CREATE DATABASE IF NOT EXISTS hracbi_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hracbi_db;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20) NOT NULL,
    date_of_birth DATE NOT NULL,
    gender ENUM('male', 'female', 'other', 'prefer-not-to-say') NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    occupation VARCHAR(100),
    password_hash VARCHAR(255) NOT NULL,
    membership_type ENUM('individual', 'student', 'senior', 'organization') NOT NULL,
    membership_status ENUM('pending', 'active', 'expired', 'suspended') DEFAULT 'pending',
    membership_expiry DATE,
    interests TEXT,
    profile_image VARCHAR(255),
    status ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    role ENUM('member', 'admin', 'moderator') DEFAULT 'member',
    email_verified BOOLEAN DEFAULT FALSE,
    email_verification_token VARCHAR(255),
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_email (email),
    INDEX idx_membership_status (membership_status),
    INDEX idx_membership_expiry (membership_expiry),
    INDEX idx_created_at (created_at)
);

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject ENUM('general', 'complaint', 'legal-aid', 'membership', 'volunteer', 'media', 'other') NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new', 'in-progress', 'resolved', 'closed') DEFAULT 'new',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    assigned_to INT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_email (email),
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL
);

-- News and updates table
CREATE TABLE news (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    excerpt TEXT,
    content LONGTEXT NOT NULL,
    featured_image VARCHAR(255),
    category ENUM('general', 'human-rights', 'anti-corruption', 'senior-citizens', 'employment', 'gender-equality', 'child-youth', 'legal-aid') DEFAULT 'general',
    tags TEXT,
    status ENUM('draft', 'published', 'archived') DEFAULT 'draft',
    author_id INT NOT NULL,
    views INT DEFAULT 0,
    published_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_published_at (published_at),
    INDEX idx_slug (slug),
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Activity logs table
CREATE TABLE activity_logs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    action VARCHAR(100) NOT NULL,
    details TEXT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Remember tokens table (for "Remember Me" functionality)
CREATE TABLE remember_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_token (token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Password reset tokens table
CREATE TABLE password_reset_tokens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_token (token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Rate limiting table
CREATE TABLE rate_limits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    identifier VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_identifier (identifier),
    INDEX idx_created_at (created_at)
);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency VARCHAR(3) DEFAULT 'INR',
    payment_method ENUM('online', 'bank-transfer', 'cash', 'cheque') NOT NULL,
    transaction_id VARCHAR(255),
    gateway_response TEXT,
    status ENUM('pending', 'completed', 'failed', 'refunded') DEFAULT 'pending',
    purpose ENUM('membership', 'renewal', 'donation', 'other') NOT NULL,
    description TEXT,
    receipt_number VARCHAR(100),
    processed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_transaction_id (transaction_id),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Events table
CREATE TABLE events (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    event_date DATE NOT NULL,
    event_time TIME,
    location VARCHAR(255),
    event_type ENUM('workshop', 'seminar', 'campaign', 'meeting', 'training', 'other') NOT NULL,
    max_participants INT,
    registration_required BOOLEAN DEFAULT TRUE,
    registration_deadline DATE,
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_event_date (event_date),
    INDEX idx_status (status),
    INDEX idx_event_type (event_type),
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Event registrations table
CREATE TABLE event_registrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    event_id INT NOT NULL,
    user_id INT NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    attendance_status ENUM('registered', 'attended', 'absent', 'cancelled') DEFAULT 'registered',
    notes TEXT,
    
    UNIQUE KEY unique_registration (event_id, user_id),
    INDEX idx_event_id (event_id),
    INDEX idx_user_id (user_id),
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Resources table
CREATE TABLE resources (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255),
    file_type ENUM('pdf', 'doc', 'image', 'video', 'link') NOT NULL,
    category ENUM('legal-guides', 'forms', 'training', 'policies', 'other') NOT NULL,
    access_level ENUM('public', 'members', 'admin') DEFAULT 'members',
    download_count INT DEFAULT 0,
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_access_level (access_level),
    INDEX idx_file_type (file_type),
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Settings table
CREATE TABLE settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'number', 'boolean', 'json') DEFAULT 'string',
    description TEXT,
    updated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key),
    FOREIGN KEY (updated_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Insert default admin user
INSERT INTO users (
    first_name, last_name, email, phone, date_of_birth, gender,
    address, city, state, pincode, password_hash, membership_type,
    membership_status, role, email_verified, created_at
) VALUES (
    'Admin', 'User', 'admin@hracbi.org', '+919876543210', '1980-01-01', 'prefer-not-to-say',
    'Lakshmi Park', 'Delhi', 'Delhi', '110001',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password
    'individual', 'active', 'admin', TRUE, NOW()
);

-- Insert default settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'Human Rights And Anticorruption Bureau of India', 'string', 'Website name'),
('site_description', 'Fighting for justice, transparency, and human rights across India', 'string', 'Website description'),
('contact_email', 'info@hracbi.org', 'string', 'Primary contact email'),
('contact_phone', '+91 98765 43210', 'string', 'Primary contact phone'),
('membership_approval_required', 'true', 'boolean', 'Whether membership requires manual approval'),
('email_notifications', 'true', 'boolean', 'Enable email notifications'),
('maintenance_mode', 'false', 'boolean', 'Enable maintenance mode');

-- Insert sample news
INSERT INTO news (title, slug, excerpt, content, category, status, author_id, published_at) VALUES
('New Initiative for Senior Citizens Rights', 'new-initiative-senior-citizens-rights', 
'HRACBI launches comprehensive support program for elderly citizens across Delhi and Belagavi regions.',
'<p>The Human Rights And Anticorruption Bureau of India (HRACBI) is proud to announce the launch of our comprehensive Senior Citizens Rights Initiative. This groundbreaking program aims to address the unique challenges faced by elderly citizens in our society.</p><p>The initiative includes legal aid services, healthcare support coordination, and advocacy for senior citizens\' rights. We will be working closely with local authorities to ensure that the rights and dignity of our elderly population are protected and upheld.</p><p>Key features of this initiative include:</p><ul><li>Free legal consultation for senior citizens</li><li>Healthcare advocacy and support</li><li>Assistance with pension and benefit claims</li><li>Elder abuse prevention and reporting</li><li>Community awareness programs</li></ul>',
'senior-citizens', 'published', 1, NOW()),

('Anti-Corruption Awareness Campaign Success', 'anti-corruption-awareness-campaign-success',
'Our recent campaign reached over 10,000 citizens across 25 districts, educating people about their rights.',
'<p>We are thrilled to report the tremendous success of our recent Anti-Corruption Awareness Campaign. Over the past month, our dedicated team has reached more than 10,000 citizens across 25 districts, spreading awareness about corruption prevention and citizens\' rights.</p><p>The campaign focused on educating people about:</p><ul><li>How to identify and report corruption</li><li>Citizens\' rights under the Right to Information Act</li><li>Proper channels for filing complaints</li><li>Legal protections for whistleblowers</li></ul><p>We conducted workshops, distributed educational materials, and established local support networks to continue this important work.</p>',
'anti-corruption', 'published', 1, DATE_SUB(NOW(), INTERVAL 5 DAY)),

('Youth Employment Drive Achieves Milestone', 'youth-employment-drive-milestone',
'Our employment initiative has successfully placed 200+ youth in various sectors including IT, healthcare, and manufacturing.',
'<p>We are proud to announce that our Youth Employment Drive has achieved a significant milestone by successfully placing over 200 young people in meaningful employment across various sectors.</p><p>This initiative, launched six months ago, has focused on bridging the gap between job seekers and employers while ensuring fair employment practices and workers\' rights protection.</p><p>Sectors where placements have been made include:</p><ul><li>Information Technology - 45 placements</li><li>Healthcare - 38 placements</li><li>Manufacturing - 52 placements</li><li>Education - 31 placements</li><li>Service Industry - 34 placements</li></ul><p>We continue to work with employers to create more opportunities and ensure that young people have access to fair and dignified employment.</p>',
'employment', 'published', 1, DATE_SUB(NOW(), INTERVAL 10 DAY));

-- Create indexes for better performance
CREATE INDEX idx_users_membership ON users(membership_status, membership_expiry);
CREATE INDEX idx_contact_priority ON contact_messages(priority, status);
CREATE INDEX idx_news_published ON news(status, published_at);
CREATE INDEX idx_payments_user_status ON payments(user_id, status);

-- Create views for common queries
CREATE VIEW active_members AS
SELECT 
    id, first_name, last_name, email, phone, membership_type,
    membership_status, membership_expiry, created_at
FROM users 
WHERE status = 'active' AND membership_status = 'active';

CREATE VIEW pending_contacts AS
SELECT 
    id, first_name, last_name, email, subject, priority, created_at
FROM contact_messages 
WHERE status = 'new' 
ORDER BY priority DESC, created_at ASC;

CREATE VIEW published_news AS
SELECT 
    id, title, slug, excerpt, category, published_at, views
FROM news 
WHERE status = 'published' 
ORDER BY published_at DESC;

-- Triggers for automatic updates
DELIMITER //

CREATE TRIGGER update_membership_status 
BEFORE UPDATE ON users
FOR EACH ROW
BEGIN
    -- Auto-expire memberships
    IF NEW.membership_expiry < CURDATE() AND NEW.membership_status = 'active' THEN
        SET NEW.membership_status = 'expired';
    END IF;
END//

CREATE TRIGGER log_user_changes
AFTER UPDATE ON users
FOR EACH ROW
BEGIN
    IF OLD.membership_status != NEW.membership_status THEN
        INSERT INTO activity_logs (user_id, action, details, created_at)
        VALUES (NEW.id, 'membership_status_changed', 
                CONCAT('Status changed from ', OLD.membership_status, ' to ', NEW.membership_status),
                NOW());
    END IF;
END//

DELIMITER ;

-- Clean up old data procedure
DELIMITER //

CREATE PROCEDURE CleanupOldData()
BEGIN
    -- Remove expired remember tokens
    DELETE FROM remember_tokens WHERE expires_at < NOW();
    
    -- Remove expired password reset tokens
    DELETE FROM password_reset_tokens WHERE expires_at < NOW();
    
    -- Remove old rate limit entries (older than 24 hours)
    DELETE FROM rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR);
    
    -- Remove old activity logs (older than 1 year)
    DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
END//

DELIMITER ;

-- Create event to run cleanup daily
CREATE EVENT IF NOT EXISTS daily_cleanup
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO CALL CleanupOldData();

-- Grant permissions (adjust as needed for your hosting environment)
-- GRANT SELECT, INSERT, UPDATE, DELETE ON hracbi_db.* TO 'hracbi_user'@'localhost';
-- FLUSH PRIVILEGES;