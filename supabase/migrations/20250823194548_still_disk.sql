-- Sample data for HRACBI database
-- This file contains sample data for testing and demonstration purposes

USE hracbi_db;

-- Insert sample users (members)
INSERT INTO users (
    first_name, last_name, email, phone, date_of_birth, gender,
    address, city, state, pincode, occupation, password_hash,
    membership_type, membership_status, membership_expiry, interests,
    email_verified, created_at
) VALUES
('Rajesh', 'Kumar', 'rajesh.kumar@email.com', '+919876543211', '1985-03-15', 'male',
 'MG Road, Sector 14', 'Gurgaon', 'Haryana', '122001', 'Software Engineer',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'individual', 'active', DATE_ADD(CURDATE(), INTERVAL 8 MONTH), 'human-rights,anti-corruption',
 TRUE, DATE_SUB(NOW(), INTERVAL 45 DAY)),

('Priya', 'Sharma', 'priya.sharma@email.com', '+919876543212', '1992-07-22', 'female',
 'Jayanagar 4th Block', 'Bangalore', 'Karnataka', '560041', 'Teacher',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'individual', 'active', DATE_ADD(CURDATE(), INTERVAL 10 MONTH), 'gender-equality,child-youth',
 TRUE, DATE_SUB(NOW(), INTERVAL 30 DAY)),

('Amit', 'Patel', 'amit.patel@email.com', '+919876543213', '1978-11-08', 'male',
 'CG Road, Navrangpura', 'Ahmedabad', 'Gujarat', '380009', 'Business Owner',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'organization', 'active', DATE_ADD(CURDATE(), INTERVAL 6 MONTH), 'employment,anti-corruption',
 TRUE, DATE_SUB(NOW(), INTERVAL 60 DAY)),

('Sunita', 'Singh', 'sunita.singh@email.com', '+919876543214', '1965-05-12', 'female',
 'Civil Lines', 'Delhi', 'Delhi', '110054', 'Retired Government Officer',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'senior', 'active', DATE_ADD(CURDATE(), INTERVAL 11 MONTH), 'senior-citizens,human-rights',
 TRUE, DATE_SUB(NOW(), INTERVAL 20 DAY)),

('Rahul', 'Verma', 'rahul.verma@email.com', '+919876543215', '1999-09-18', 'male',
 'University Area', 'Pune', 'Maharashtra', '411007', 'Student',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'student', 'pending', NULL, 'human-rights,employment',
 FALSE, DATE_SUB(NOW(), INTERVAL 5 DAY)),

('Meera', 'Nair', 'meera.nair@email.com', '+919876543216', '1988-12-03', 'female',
 'Marine Drive', 'Kochi', 'Kerala', '682031', 'Lawyer',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'individual', 'active', DATE_ADD(CURDATE(), INTERVAL 9 MONTH), 'human-rights,gender-equality',
 TRUE, DATE_SUB(NOW(), INTERVAL 25 DAY)),

('Vikram', 'Reddy', 'vikram.reddy@email.com', '+919876543217', '1982-04-25', 'male',
 'Banjara Hills', 'Hyderabad', 'Telangana', '500034', 'IT Consultant',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'individual', 'expired', DATE_SUB(CURDATE(), INTERVAL 2 MONTH), 'anti-corruption,employment',
 TRUE, DATE_SUB(NOW(), INTERVAL 400 DAY)),

('Kavita', 'Joshi', 'kavita.joshi@email.com', '+919876543218', '1975-08-14', 'female',
 'Lajpat Nagar', 'New Delhi', 'Delhi', '110024', 'Social Worker',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 'individual', 'active', DATE_ADD(CURDATE(), INTERVAL 7 MONTH), 'child-youth,specially-abled',
 TRUE, DATE_SUB(NOW(), INTERVAL 35 DAY));

-- Insert sample contact messages
INSERT INTO contact_messages (
    first_name, last_name, email, phone, subject, message, status, priority, created_at
) VALUES
('Anita', 'Gupta', 'anita.gupta@email.com', '+919876543219', 'complaint',
 'I want to report a case of corruption in the local municipal office. The officials are demanding bribes for basic services like water connection approval.',
 'new', 'high', DATE_SUB(NOW(), INTERVAL 2 DAY)),

('Ravi', 'Mehta', 'ravi.mehta@email.com', '+919876543220', 'legal-aid',
 'I need legal assistance regarding workplace harassment. My employer is discriminating against me based on my caste.',
 'in-progress', 'high', DATE_SUB(NOW(), INTERVAL 5 DAY)),

('Deepa', 'Rao', 'deepa.rao@email.com', '+919876543221', 'membership',
 'I would like to know more about the membership benefits and how I can contribute to your organization.',
 'resolved', 'medium', DATE_SUB(NOW(), INTERVAL 7 DAY)),

('Suresh', 'Agarwal', 'suresh.agarwal@email.com', '+919876543222', 'volunteer',
 'I am interested in volunteering for your anti-corruption campaigns. I have experience in community organizing.',
 'new', 'medium', DATE_SUB(NOW(), INTERVAL 1 DAY)),

('Pooja', 'Bansal', 'pooja.bansal@email.com', '+919876543223', 'general',
 'Thank you for the excellent work you are doing. I attended your workshop on RTI and found it very informative.',
 'closed', 'low', DATE_SUB(NOW(), INTERVAL 10 DAY));

-- Insert sample news articles
INSERT INTO news (
    title, slug, excerpt, content, category, tags, status, author_id, views, published_at
) VALUES
('Legal Aid Workshop for Marginalized Communities', 'legal-aid-workshop-marginalized-communities',
 'Conducted comprehensive legal aid workshops in rural areas, educating marginalized communities about their rights.',
 '<p>HRACBI successfully conducted a series of legal aid workshops across rural areas in Karnataka and Delhi regions, focusing on educating marginalized communities about their fundamental rights and available legal remedies.</p><p>The workshops covered:</p><ul><li>Understanding fundamental rights under the Indian Constitution</li><li>How to file complaints against discrimination</li><li>Accessing government schemes and benefits</li><li>Legal procedures for property disputes</li><li>Women\'s rights and domestic violence laws</li></ul><p>Over 500 participants attended these sessions across 15 villages, with many expressing gratitude for the valuable information provided.</p>',
 'legal-aid', 'legal-aid,workshops,rural,marginalized', 'published', 1, 245,
 DATE_SUB(NOW(), INTERVAL 15 DAY)),

('Women\'s Rights Advocacy Program Launch', 'womens-rights-advocacy-program-launch',
 'Launched dedicated program focusing on women\'s rights advocacy, workplace harassment prevention, and gender equality promotion.',
 '<p>HRACBI is proud to announce the launch of our comprehensive Women\'s Rights Advocacy Program, designed to address the unique challenges faced by women in various spheres of life.</p><p>The program includes:</p><ul><li>Legal support for workplace harassment cases</li><li>Awareness campaigns on women\'s rights</li><li>Self-defense training workshops</li><li>Economic empowerment initiatives</li><li>Support groups for survivors of domestic violence</li></ul><p>We have partnered with local women\'s organizations and legal experts to ensure comprehensive support for women seeking justice and equality.</p>',
 'gender-equality', 'women-rights,gender-equality,harassment,empowerment', 'published', 1, 189,
 DATE_SUB(NOW(), INTERVAL 20 DAY)),

('RTI Training Program for Citizens', 'rti-training-program-citizens',
 'Successfully conducted Right to Information training programs across both Delhi and Belagavi offices.',
 '<p>Our Right to Information (RTI) training program has been a tremendous success, empowering citizens with the knowledge and tools to access government information and promote transparency.</p><p>The training covered:</p><ul><li>Understanding the RTI Act 2005</li><li>How to file RTI applications</li><li>Dealing with rejections and appeals</li><li>Using RTI for anti-corruption efforts</li><li>Online RTI filing procedures</li></ul><p>Participants learned practical skills for using RTI as a tool for accountability and transparency in governance.</p>',
 'anti-corruption', 'rti,transparency,training,government,information', 'published', 1, 156,
 DATE_SUB(NOW(), INTERVAL 25 DAY)),

('Accessibility Rights Campaign for Specially Abled', 'accessibility-rights-campaign-specially-abled',
 'Initiated comprehensive campaign for accessibility rights of specially abled persons, focusing on infrastructure and employment.',
 '<p>HRACBI has launched an ambitious campaign to promote accessibility rights for specially abled persons, addressing both physical infrastructure and employment opportunities.</p><p>Key focus areas include:</p><ul><li>Auditing public buildings for accessibility compliance</li><li>Advocating for inclusive employment policies</li><li>Promoting assistive technology adoption</li><li>Raising awareness about disability rights</li><li>Supporting families of specially abled individuals</li></ul><p>We are working closely with disability rights organizations and government agencies to create a more inclusive society.</p>',
 'human-rights', 'accessibility,disability,inclusion,employment,infrastructure', 'published', 1, 134,
 DATE_SUB(NOW(), INTERVAL 30 DAY));

-- Insert sample activity logs
INSERT INTO activity_logs (user_id, action, details, ip_address, created_at) VALUES
(2, 'user_login', 'User logged in successfully', '192.168.1.100', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(3, 'profile_updated', 'User updated profile information', '192.168.1.101', DATE_SUB(NOW(), INTERVAL 5 HOUR)),
(4, 'user_login', 'User logged in successfully', '192.168.1.102', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 'membership_status_changed', 'Status changed from pending to active', '192.168.1.100', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(5, 'user_registered', 'New user registration completed', '192.168.1.103', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(6, 'password_changed', 'User changed password', '192.168.1.104', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(1, 'user_login', 'Admin user logged in', '192.168.1.1', DATE_SUB(NOW(), INTERVAL 3 HOUR));

-- Insert sample events
INSERT INTO events (
    title, description, event_date, event_time, location, event_type,
    max_participants, registration_required, registration_deadline, status, created_by
) VALUES
('Human Rights Awareness Workshop', 
 'Comprehensive workshop on human rights awareness and legal procedures for community members.',
 DATE_ADD(CURDATE(), INTERVAL 10 DAY), '10:00:00', 'Delhi Office, Lakshmi Park', 'workshop',
 50, TRUE, DATE_ADD(CURDATE(), INTERVAL 8 DAY), 'upcoming', 1),

('Anti-Corruption Campaign Launch', 
 'Launch event for our new anti-corruption awareness campaign in Karnataka region.',
 DATE_ADD(CURDATE(), INTERVAL 15 DAY), '14:00:00', 'Belagavi Office, Karnataka', 'campaign',
 100, TRUE, DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'upcoming', 1),

('Legal Aid Training for Volunteers', 
 'Online training program for volunteers interested in providing legal aid assistance.',
 DATE_ADD(CURDATE(), INTERVAL 20 DAY), '11:00:00', 'Online Event', 'training',
 30, TRUE, DATE_ADD(CURDATE(), INTERVAL 17 DAY), 'upcoming', 1),

('Senior Citizens Rights Seminar', 
 'Educational seminar focusing on rights and benefits available to senior citizens.',
 DATE_SUB(CURDATE(), INTERVAL 5 DAY), '15:00:00', 'Community Center, Delhi', 'seminar',
 75, TRUE, DATE_SUB(CURDATE(), INTERVAL 8 DAY), 'completed', 1);

-- Insert sample event registrations
INSERT INTO event_registrations (event_id, user_id, attendance_status) VALUES
(4, 2, 'attended'),
(4, 3, 'attended'),
(4, 4, 'attended'),
(4, 6, 'absent'),
(1, 2, 'registered'),
(1, 3, 'registered'),
(1, 5, 'registered'),
(2, 3, 'registered'),
(2, 6, 'registered');

-- Insert sample payments
INSERT INTO payments (
    user_id, amount, payment_method, transaction_id, status, purpose,
    description, receipt_number, processed_at
) VALUES
(2, 500.00, 'online', 'TXN123456789', 'completed', 'membership',
 'Individual membership fee for 2024', 'RCP001', DATE_SUB(NOW(), INTERVAL 30 DAY)),

(3, 500.00, 'bank-transfer', 'BT987654321', 'completed', 'membership',
 'Individual membership fee for 2024', 'RCP002', DATE_SUB(NOW(), INTERVAL 45 DAY)),

(4, 2000.00, 'online', 'TXN456789123', 'completed', 'membership',
 'Organization membership fee for 2024', 'RCP003', DATE_SUB(NOW(), INTERVAL 60 DAY)),

(6, 500.00, 'online', 'TXN789123456', 'completed', 'membership',
 'Individual membership fee for 2024', 'RCP004', DATE_SUB(NOW(), INTERVAL 25 DAY)),

(5, 250.00, 'online', 'TXN321654987', 'pending', 'membership',
 'Student membership fee for 2024', NULL, NULL);

-- Insert sample resources
INSERT INTO resources (
    title, description, file_path, file_type, category, access_level, uploaded_by
) VALUES
('RTI Application Guide', 'Comprehensive guide on how to file RTI applications effectively',
 'resources/rti-application-guide.pdf', 'pdf', 'legal-guides', 'public', 1),

('Membership Application Form', 'Official membership application form for HRACBI',
 'resources/membership-form.pdf', 'pdf', 'forms', 'public', 1),

('Anti-Corruption Training Video', 'Educational video on identifying and reporting corruption',
 'resources/anti-corruption-training.mp4', 'video', 'training', 'members', 1),

('Human Rights Handbook', 'Complete handbook on fundamental human rights in India',
 'resources/human-rights-handbook.pdf', 'pdf', 'legal-guides', 'members', 1),

('Complaint Filing Procedure', 'Step-by-step guide for filing complaints with HRACBI',
 'resources/complaint-procedure.pdf', 'pdf', 'forms', 'public', 1);

-- Update some statistics
UPDATE news SET views = FLOOR(RAND() * 500) + 50 WHERE views = 0;
UPDATE resources SET download_count = FLOOR(RAND() * 100) + 10;

-- Insert some settings
INSERT INTO settings (setting_key, setting_value, setting_type, description, updated_by) VALUES
('max_file_upload_size', '5242880', 'number', 'Maximum file upload size in bytes (5MB)', 1),
('default_membership_duration', '365', 'number', 'Default membership duration in days', 1),
('enable_event_registration', 'true', 'boolean', 'Enable event registration functionality', 1),
('payment_gateway_enabled', 'false', 'boolean', 'Enable online payment gateway', 1),
('auto_approve_memberships', 'false', 'boolean', 'Automatically approve new memberships', 1);

-- Create some sample rate limit entries (these would normally be created by the application)
INSERT INTO rate_limits (identifier, created_at) VALUES
('192.168.1.100', DATE_SUB(NOW(), INTERVAL 30 MINUTE)),
('192.168.1.101', DATE_SUB(NOW(), INTERVAL 45 MINUTE)),
('192.168.1.102', DATE_SUB(NOW(), INTERVAL 1 HOUR));

-- Update user last login times
UPDATE users SET last_login = DATE_SUB(NOW(), INTERVAL FLOOR(RAND() * 30) DAY) WHERE id > 1;