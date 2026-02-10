-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 15, 2025 at 08:38 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hracbi_db`
--

DELIMITER $$
--
-- Procedures
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `CleanupOldData` ()   BEGIN
    -- Remove expired remember tokens
    DELETE FROM remember_tokens WHERE expires_at < NOW();
    
    -- Remove expired password reset tokens
    DELETE FROM password_reset_tokens WHERE expires_at < NOW();
    
    -- Remove old rate limit entries (older than 24 hours)
    DELETE FROM rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR);
    
    -- Remove old activity logs (older than 1 year)
    DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 YEAR);
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Stand-in structure for view `active_members`
-- (See below for the actual view)
--
CREATE TABLE `active_members` (
`id` int(11)
,`first_name` varchar(100)
,`last_name` varchar(100)
,`email` varchar(255)
,`phone` varchar(20)
,`membership_type` enum('individual','student','senior','organization')
,`membership_status` enum('pending','active','expired','suspended')
,`membership_expiry` date
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` enum('general','complaint','legal-aid','membership','volunteer','media','other') NOT NULL,
  `message` text NOT NULL,
  `status` enum('new','in-progress','resolved','closed') DEFAULT 'new',
  `priority` enum('low','medium','high','urgent') DEFAULT 'medium',
  `assigned_to` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `event_type` enum('workshop','seminar','campaign','meeting','training','other') NOT NULL,
  `max_participants` int(11) DEFAULT NULL,
  `registration_required` tinyint(1) DEFAULT 1,
  `registration_deadline` date DEFAULT NULL,
  `status` enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `event_registrations`
--

CREATE TABLE `event_registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `attendance_status` enum('registered','attended','absent','cancelled') DEFAULT 'registered',
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(255) DEFAULT NULL,
  `category` enum('general','human-rights','anti-corruption','senior-citizens','employment','gender-equality','child-youth','legal-aid') DEFAULT 'general',
  `tags` text DEFAULT NULL,
  `status` enum('draft','published','archived') DEFAULT 'draft',
  `author_id` int(11) NOT NULL,
  `views` int(11) DEFAULT 0,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `author_id`, `views`, `published_at`, `created_at`, `updated_at`) VALUES
(1, 'New Initiative for Senior Citizens Rights', 'new-initiative-senior-citizens-rights', 'HRACBI launches comprehensive support program for elderly citizens across Delhi and Belagavi regions.', '<p>The Human Rights And Anticorruption Bureau of India (HRACBI) is proud to announce the launch of our comprehensive Senior Citizens Rights Initiative. This groundbreaking program aims to address the unique challenges faced by elderly citizens in our society.</p><p>The initiative includes legal aid services, healthcare support coordination, and advocacy for senior citizens\' rights. We will be working closely with local authorities to ensure that the rights and dignity of our elderly population are protected and upheld.</p><p>Key features of this initiative include:</p><ul><li>Free legal consultation for senior citizens</li><li>Healthcare advocacy and support</li><li>Assistance with pension and benefit claims</li><li>Elder abuse prevention and reporting</li><li>Community awareness programs</li></ul>', NULL, 'senior-citizens', NULL, 'published', 1, 0, '2025-09-24 09:10:49', '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(2, 'Anti-Corruption Awareness Campaign Success', 'anti-corruption-awareness-campaign-success', 'Our recent campaign reached over 10,000 citizens across 25 districts, educating people about their rights.', '<p>We are thrilled to report the tremendous success of our recent Anti-Corruption Awareness Campaign. Over the past month, our dedicated team has reached more than 10,000 citizens across 25 districts, spreading awareness about corruption prevention and citizens\' rights.</p><p>The campaign focused on educating people about:</p><ul><li>How to identify and report corruption</li><li>Citizens\' rights under the Right to Information Act</li><li>Proper channels for filing complaints</li><li>Legal protections for whistleblowers</li></ul><p>We conducted workshops, distributed educational materials, and established local support networks to continue this important work.</p>', NULL, 'anti-corruption', NULL, 'published', 1, 0, '2025-09-19 09:10:49', '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(3, 'Youth Employment Drive Achieves Milestone', 'youth-employment-drive-milestone', 'Our employment initiative has successfully placed 200+ youth in various sectors including IT, healthcare, and manufacturing.', '<p>We are proud to announce that our Youth Employment Drive has achieved a significant milestone by successfully placing over 200 young people in meaningful employment across various sectors.</p><p>This initiative, launched six months ago, has focused on bridging the gap between job seekers and employers while ensuring fair employment practices and workers\' rights protection.</p><p>Sectors where placements have been made include:</p><ul><li>Information Technology - 45 placements</li><li>Healthcare - 38 placements</li><li>Manufacturing - 52 placements</li><li>Education - 31 placements</li><li>Service Industry - 34 placements</li></ul><p>We continue to work with employers to create more opportunities and ensure that young people have access to fair and dignified employment.</p>', NULL, 'employment', NULL, 'published', 1, 0, '2025-09-14 09:10:49', '2025-09-24 09:10:49', '2025-09-24 09:10:49');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(3) DEFAULT 'INR',
  `payment_method` enum('online','bank-transfer','cash','cheque') NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `gateway_response` text DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `purpose` enum('membership','renewal','donation','other') NOT NULL,
  `description` text DEFAULT NULL,
  `receipt_number` varchar(100) DEFAULT NULL,
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Stand-in structure for view `pending_contacts`
-- (See below for the actual view)
--
CREATE TABLE `pending_contacts` (
`id` int(11)
,`first_name` varchar(100)
,`last_name` varchar(100)
,`email` varchar(255)
,`subject` enum('general','complaint','legal-aid','membership','volunteer','media','other')
,`priority` enum('low','medium','high','urgent')
,`created_at` timestamp
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `published_news`
-- (See below for the actual view)
--
CREATE TABLE `published_news` (
`id` int(11)
,`title` varchar(255)
,`slug` varchar(255)
,`excerpt` text
,`category` enum('general','human-rights','anti-corruption','senior-citizens','employment','gender-equality','child-youth','legal-aid')
,`published_at` timestamp
,`views` int(11)
);

-- --------------------------------------------------------

--
-- Table structure for table `rate_limits`
--

CREATE TABLE `rate_limits` (
  `id` int(11) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `remember_tokens`
--

CREATE TABLE `remember_tokens` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `resources`
--

CREATE TABLE `resources` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` enum('pdf','doc','image','video','link') NOT NULL,
  `category` enum('legal-guides','forms','training','policies','other') NOT NULL,
  `access_level` enum('public','members','admin') DEFAULT 'members',
  `download_count` int(11) DEFAULT 0,
  `uploaded_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','number','boolean','json') DEFAULT 'string',
  `description` text DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Human Rights And Anticorruption Bureau of India', 'string', 'Website name', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(2, 'site_description', 'Fighting for justice, transparency, and human rights across India', 'string', 'Website description', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(3, 'contact_email', 'info@hracbi.org', 'string', 'Primary contact email', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(4, 'contact_phone', '+91 98765 43210', 'string', 'Primary contact phone', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(5, 'membership_approval_required', 'true', 'boolean', 'Whether membership requires manual approval', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(6, 'email_notifications', 'true', 'boolean', 'Enable email notifications', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49'),
(7, 'maintenance_mode', 'false', 'boolean', 'Enable maintenance mode', NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `gender` enum('male','female','other','prefer-not-to-say') NOT NULL,
  `address` text NOT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `membership_type` enum('individual','student','senior','organization') NOT NULL,
  `membership_status` enum('pending','active','expired','suspended') DEFAULT 'pending',
  `membership_expiry` date DEFAULT NULL,
  `interests` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','suspended') DEFAULT 'active',
  `role` enum('member','admin','moderator') DEFAULT 'member',
  `email_verified` tinyint(1) DEFAULT 0,
  `email_verification_token` varchar(255) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `phone`, `date_of_birth`, `gender`, `address`, `city`, `state`, `pincode`, `occupation`, `password_hash`, `membership_type`, `membership_status`, `membership_expiry`, `interests`, `profile_image`, `status`, `role`, `email_verified`, `email_verification_token`, `last_login`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'User', 'admin@hracbi.org', '+919876543210', '1980-01-01', 'prefer-not-to-say', 'Lakshmi Park', 'Delhi', 'Delhi', '110001', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'individual', 'active', NULL, NULL, NULL, 'active', 'admin', 1, NULL, NULL, '2025-09-24 09:10:49', '2025-09-24 09:10:49');

--
-- Triggers `users`
--
DELIMITER $$
CREATE TRIGGER `log_user_changes` AFTER UPDATE ON `users` FOR EACH ROW BEGIN
    IF OLD.membership_status != NEW.membership_status THEN
        INSERT INTO activity_logs (user_id, action, details, created_at)
        VALUES (NEW.id, 'membership_status_changed', 
                CONCAT('Status changed from ', OLD.membership_status, ' to ', NEW.membership_status),
                NOW());
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `update_membership_status` BEFORE UPDATE ON `users` FOR EACH ROW BEGIN
    -- Auto-expire memberships
    IF NEW.membership_expiry < CURDATE() AND NEW.membership_status = 'active' THEN
        SET NEW.membership_status = 'expired';
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Structure for view `active_members`
--
DROP TABLE IF EXISTS `active_members`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `active_members`  AS SELECT `users`.`id` AS `id`, `users`.`first_name` AS `first_name`, `users`.`last_name` AS `last_name`, `users`.`email` AS `email`, `users`.`phone` AS `phone`, `users`.`membership_type` AS `membership_type`, `users`.`membership_status` AS `membership_status`, `users`.`membership_expiry` AS `membership_expiry`, `users`.`created_at` AS `created_at` FROM `users` WHERE `users`.`status` = 'active' AND `users`.`membership_status` = 'active' ;

-- --------------------------------------------------------

--
-- Structure for view `pending_contacts`
--
DROP TABLE IF EXISTS `pending_contacts`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `pending_contacts`  AS SELECT `contact_messages`.`id` AS `id`, `contact_messages`.`first_name` AS `first_name`, `contact_messages`.`last_name` AS `last_name`, `contact_messages`.`email` AS `email`, `contact_messages`.`subject` AS `subject`, `contact_messages`.`priority` AS `priority`, `contact_messages`.`created_at` AS `created_at` FROM `contact_messages` WHERE `contact_messages`.`status` = 'new' ORDER BY `contact_messages`.`priority` DESC, `contact_messages`.`created_at` ASC ;

-- --------------------------------------------------------

--
-- Structure for view `published_news`
--
DROP TABLE IF EXISTS `published_news`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `published_news`  AS SELECT `news`.`id` AS `id`, `news`.`title` AS `title`, `news`.`slug` AS `slug`, `news`.`excerpt` AS `excerpt`, `news`.`category` AS `category`, `news`.`published_at` AS `published_at`, `news`.`views` AS `views` FROM `news` WHERE `news`.`status` = 'published' ORDER BY `news`.`published_at` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_action` (`action`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `assigned_to` (`assigned_to`),
  ADD KEY `idx_contact_priority` (`priority`,`status`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_date` (`event_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_event_type` (`event_type`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_registration` (`event_id`,`user_id`),
  ADD KEY `idx_event_id` (`event_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_published_at` (`published_at`),
  ADD KEY `idx_slug` (`slug`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `idx_news_published` (`status`,`published_at`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_transaction_id` (`transaction_id`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_payments_user_status` (`user_id`,`status`);

--
-- Indexes for table `rate_limits`
--
ALTER TABLE `rate_limits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_identifier` (`identifier`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_expires_at` (`expires_at`);

--
-- Indexes for table `resources`
--
ALTER TABLE `resources`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_access_level` (`access_level`),
  ADD KEY `idx_file_type` (`file_type`),
  ADD KEY `uploaded_by` (`uploaded_by`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_setting_key` (`setting_key`),
  ADD KEY `updated_by` (`updated_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_membership_status` (`membership_status`),
  ADD KEY `idx_membership_expiry` (`membership_expiry`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_users_membership` (`membership_status`,`membership_expiry`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `event_registrations`
--
ALTER TABLE `event_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rate_limits`
--
ALTER TABLE `rate_limits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `resources`
--
ALTER TABLE `resources`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `event_registrations`
--
ALTER TABLE `event_registrations`
  ADD CONSTRAINT `event_registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `event_registrations_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `news`
--
ALTER TABLE `news`
  ADD CONSTRAINT `news_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD CONSTRAINT `password_reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `remember_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `resources`
--
ALTER TABLE `resources`
  ADD CONSTRAINT `resources_ibfk_1` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `settings_ibfk_1` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

DELIMITER $$
--
-- Events
--
CREATE DEFINER=`root`@`localhost` EVENT `daily_cleanup` ON SCHEDULE EVERY 1 DAY STARTS '2025-09-24 14:40:49' ON COMPLETION NOT PRESERVE ENABLE DO CALL CleanupOldData()$$

DELIMITER ;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
