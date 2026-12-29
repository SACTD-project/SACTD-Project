-- phpMyAdmin SQL Dump
-- SACTD Complete Database Schema (`sactd_db`)
-- South Asian Centre for Teacher Development (UNESCO Category 2 Centre)
-- Combines core admin/equipment/course tables + SACTD public site tables
-- Safe to import on a fresh or existing `sactd_db` database.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

CREATE DATABASE IF NOT EXISTS `sactd_db`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;
USE `sactd_db`;

-- --------------------------------------------------------
-- Table structure for table `admin`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin` (
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `serviceid` varchar(11) NOT NULL,
  `type` varchar(11) NOT NULL,
  PRIMARY KEY (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `course`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `course` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_no` varchar(12) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `nvq_level` int(11) NOT NULL,
  `course_type` enum('Full-time','Part-time','Online','Hybrid') NOT NULL,
  `qualifications` varchar(255) NOT NULL,
  `course_duration` int(11) NOT NULL,
  `course_fee` varchar(20) NOT NULL,
  `course_description` text NOT NULL,
  `course_image` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `category` varchar(150) NOT NULL,
  `course_video` varchar(700) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_no` (`course_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `course_categories`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `course_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `category_name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `departments`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `departments` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `blurb` TEXT NOT NULL,
  `icon` VARCHAR(50) NOT NULL DEFAULT 'book',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `gallery`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `gallery` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image_name` varchar(255) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `equipment`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `equipment` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `itemno` varchar(50) NOT NULL,
  `lab_id` int(11) DEFAULT NULL,
  `office_id` int(11) DEFAULT NULL,
  `equipment_type_id` int(11) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `description_model` varchar(150) DEFAULT NULL,
  `ib_no` varchar(100) DEFAULT NULL,
  `gro_no` varchar(100) DEFAULT NULL,
  `gio_no` varchar(100) DEFAULT NULL,
  `serial_no` varchar(100) DEFAULT NULL,
  `hdd` varchar(50) DEFAULT NULL,
  `ram` varchar(50) DEFAULT NULL,
  `processor` varchar(100) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `warranty_expiry` date DEFAULT NULL,
  `status` enum('Active','Under Maintenance','Damaged','Disposed','Missing') DEFAULT 'Active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `itemno` (`itemno`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `equipment_documents`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `equipment_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `equipment_id` int(11) NOT NULL,
  `document_name` varchar(150) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `document_type` varchar(50) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `equipment_maintenance`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `equipment_maintenance` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `equipment_id` int(11) NOT NULL,
  `maintenance_date` date NOT NULL,
  `issue_observation` text DEFAULT NULL,
  `action_taken` text DEFAULT NULL,
  `parts_software` varchar(255) DEFAULT NULL,
  `technician` varchar(150) DEFAULT NULL,
  `maintenance_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('Completed','Pending','Follow-up Required','Out of Service') DEFAULT 'Completed',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `equipment_qr`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `equipment_qr` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `equipment_id` int(11) NOT NULL,
  `qr_token` varchar(100) NOT NULL,
  `qr_url` varchar(500) NOT NULL,
  `generated_at` timestamp NULL DEFAULT current_timestamp(),
  `last_generated_at` timestamp NULL DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `equipment_types`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `equipment_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `type_code` varchar(20) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `events`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `events` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `event_date` DATE NOT NULL,
  `description` TEXT NOT NULL,
  `main_image` VARCHAR(255) NOT NULL,
  `sub_image1` VARCHAR(255) NULL,
  `sub_image2` VARCHAR(255) NULL,
  `sub_image3` VARCHAR(255) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_visible` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `feedback`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `feedback` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(50) NOT NULL,
  `feedback` VARCHAR(700) NOT NULL,
  `rating` INT NOT NULL,
  `approve` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `hero_slides`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tag` VARCHAR(100) NOT NULL DEFAULT '',
  `title` VARCHAR(200) NOT NULL,
  `text` TEXT NOT NULL,
  `image` VARCHAR(500) NOT NULL DEFAULT '',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `instructor_courses`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `instructor_courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `staff_id` VARCHAR(20) NOT NULL,
  `course_no` VARCHAR(12) NOT NULL,
  `assigned_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `labs`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `labs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `lab_code` varchar(10) NOT NULL,
  `lab_name` varchar(100) NOT NULL,
  `course_no` varchar(12) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `mail_settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mail_settings` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `send_mail` VARCHAR(255) NULL,
  `cc_mail` VARCHAR(255) NULL,
  `bcc_mail` VARCHAR(255) NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `modules`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `modules` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `course_id` INT NOT NULL,
  `module_name` VARCHAR(150) NOT NULL,
  `module_description` TEXT NULL,
  `order_no` VARCHAR(20) NULL,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_countries`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_countries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_downloads`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_downloads` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `file_url` VARCHAR(500) NOT NULL,
  `type` VARCHAR(20) NOT NULL DEFAULT 'PDF',
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
  `id` TINYINT UNSIGNED NOT NULL,
  `site_name` VARCHAR(200) NOT NULL DEFAULT 'South Asian Centre for Teacher Development',
  `site_short` VARCHAR(20) NOT NULL DEFAULT 'SACTD',
  `site_tagline` VARCHAR(200) NOT NULL DEFAULT 'UNESCO Category 2 Centre · Meepe, Sri Lanka',
  `site_sub` VARCHAR(200) NOT NULL DEFAULT 'Educational Research Center – UNESCO Category 2',
  `site_phone` VARCHAR(50) NOT NULL DEFAULT '+94 11 760 1357',
  `site_phone_raw` VARCHAR(50) NOT NULL DEFAULT '+94117601357',
  `site_email` VARCHAR(100) NOT NULL DEFAULT 'info@sactd.edu.lk',
  `site_address` VARCHAR(200) NOT NULL DEFAULT 'Meepe, Sri Lanka',
  `site_map` VARCHAR(500) NOT NULL DEFAULT 'https://www.google.com/maps?q=Meepe,Sri+Lanka',
  `site_fb` VARCHAR(200) NOT NULL DEFAULT 'https://www.facebook.com/sactd.lk',
  `prospectus_url` VARCHAR(500) NOT NULL DEFAULT 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_seasonal_settings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_seasonal_settings` (
  `id` TINYINT UNSIGNED NOT NULL,
  `active_season` VARCHAR(16) NOT NULL DEFAULT 'off',
  `animation_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `popup_enabled` TINYINT(1) NOT NULL DEFAULT 0,
  `popup_title` VARCHAR(160) NOT NULL DEFAULT '',
  `popup_message` TEXT NOT NULL,
  `popup_button_text` VARCHAR(60) NOT NULL DEFAULT '',
  `popup_button_url` VARCHAR(500) NOT NULL DEFAULT '',
  `popup_image` VARCHAR(255) DEFAULT NULL,
  `popup_delay` SMALLINT UNSIGNED NOT NULL DEFAULT 1200,
  `popup_frequency` VARCHAR(16) NOT NULL DEFAULT 'session',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `site_stats`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_stats` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `value` VARCHAR(50) NOT NULL,
  `label` VARCHAR(100) NOT NULL,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `staff`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `staff` (
  `staff_id` INT NOT NULL AUTO_INCREMENT,
  `service_id` VARCHAR(20) NOT NULL,
  `first_name` VARCHAR(100) NOT NULL,
  `last_name` VARCHAR(100) NOT NULL,
  `nic` VARCHAR(15) DEFAULT NULL,
  `contact_no` VARCHAR(15) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `gender` VARCHAR(10) DEFAULT NULL,
  `password` VARCHAR(255) DEFAULT NULL,
  `position` VARCHAR(100) NOT NULL,
  `bio` TEXT NULL,
  `profile_image` VARCHAR(255) NULL,
  `profile_photo` VARCHAR(255) NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `login_status` TINYINT(1) DEFAULT 0,
  `course_no` INT(11) DEFAULT NULL,
  `type` VARCHAR(50) DEFAULT 'staff',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`staff_id`),
  UNIQUE KEY `service_id` (`service_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `student_enrollments`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `student_enrollments` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `Student_id` VARCHAR(50) NOT NULL,
  `full_name` VARCHAR(100) NOT NULL,
  `nic` VARCHAR(20) NOT NULL,
  `course_option_one` VARCHAR(100) NOT NULL,
  `application_date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_processed` TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `success_stories`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `success_stories` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `position` VARCHAR(255) NULL,
  `company_name` VARCHAR(255) NULL,
  `description` TEXT NULL,
  `image_path` VARCHAR(255) NULL,
  `contact_details` VARCHAR(255) NULL,
  `youtube_url` VARCHAR(255) NULL,
  `course_id` INT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `job_openings`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_openings` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `department` VARCHAR(120) NOT NULL DEFAULT 'Administration',
  `location` VARCHAR(120) NOT NULL DEFAULT 'Meepe, Padukka, Sri Lanka',
  `employment_type` VARCHAR(50) NOT NULL DEFAULT 'Full-time',
  `closing_date` DATE DEFAULT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('open','draft','closed') NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `job_applications`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` INT UNSIGNED NOT NULL,
  `applicant_name` VARCHAR(150) NOT NULL,
  `applicant_email` VARCHAR(150) NOT NULL,
  `applicant_phone` VARCHAR(50) DEFAULT NULL,
  `cover_note` TEXT DEFAULT NULL,
  `cv_path` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('new','shortlisted','reviewed','rejected') NOT NULL DEFAULT 'new',
  `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `activity_log`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `actor` VARCHAR(100) NOT NULL,
  `action` VARCHAR(60) NOT NULL,
  `object_type` VARCHAR(60) NOT NULL,
  `description` VARCHAR(500) NOT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Table structure for table `testimonials`
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `quote` TEXT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `meta` VARCHAR(100) NOT NULL DEFAULT '',
  `stars` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Seed Data (idempotent upserts)
-- --------------------------------------------------------

-- admin
INSERT INTO `admin` (`username`, `email`, `password`, `serviceid`, `type`) VALUES
('Admin', 'Admin@gmail.com', '$2y$10$lPKGoakT1SO5yJ7sF4fBXuA.TD8s4ibWb4GAlHLmNGiIU2I0wePga', 'S001', 'admin'),
('Ravi', 'earlakshmanvta@gmail.com', '$2y$10$eCfShkfUgxdfqv7GtHLKYu7x5hhEyVr0KJisZItNGSn95ucP6YTuC', '1119', 'admin')
ON DUPLICATE KEY UPDATE
  `email` = VALUES(`email`),
  `serviceid` = VALUES(`serviceid`),
  `type` = VALUES(`type`);

-- course_categories
INSERT INTO `course_categories` (`id`, `category_name`) VALUES
(1, 'ICT and Multimedia Technology'),
(2, 'Building and Construction'),
(3, 'Electrical and Electronic'),
(4, 'Hotel and Tourism'),
(5, 'Personal Community Development')
ON DUPLICATE KEY UPDATE
  `category_name` = VALUES(`category_name`);

-- site_settings (id = 1)
INSERT INTO `site_settings` (`id`, `site_name`, `site_short`, `site_tagline`, `site_sub`, `site_phone`, `site_phone_raw`, `site_email`, `site_address`, `site_map`, `site_fb`, `prospectus_url`) VALUES
(1, 'South Asian Centre for Teacher Development', 'SACTD', 'UNESCO Category 2 Centre · Meepe, Sri Lanka', 'Educational Research Center – UNESCO Category 2', '+94 11 760 1357', '+94117601357', 'info@sactd.edu.lk', 'Meepe, Sri Lanka', 'https://www.google.com/maps?q=Meepe,Sri+Lanka', 'https://www.facebook.com/sactd.lk', 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf')
ON DUPLICATE KEY UPDATE
  `site_name` = VALUES(`site_name`),
  `site_short` = VALUES(`site_short`),
  `site_tagline` = VALUES(`site_tagline`),
  `site_sub` = VALUES(`site_sub`),
  `site_phone` = VALUES(`site_phone`),
  `site_phone_raw` = VALUES(`site_phone_raw`),
  `site_email` = VALUES(`site_email`),
  `site_address` = VALUES(`site_address`),
  `site_map` = VALUES(`site_map`),
  `site_fb` = VALUES(`site_fb`),
  `prospectus_url` = VALUES(`prospectus_url`);

-- departments
INSERT INTO `departments` (`slug`, `name`, `blurb`, `icon`, `sort_order`) VALUES
('inclusive', 'Inclusive Education', 'Equip every teacher to support diverse learners, including children with special educational needs.', 'heart', 1),
('digital', 'Digital & Blended Learning', 'Build competence in online, offline and multilingual digital learning resources.', 'monitor', 2),
('pedagogy', 'Pedagogy & Curriculum', 'Modern, learner-centred teaching methods, assessment and curriculum design.', 'book', 3),
('leadership', 'Teacher Leadership & Policy', 'Prepare educators for school leadership, mentoring and education policy roles.', 'users', 4),
('health', 'Health & Wellbeing Education', 'Comprehensive sexuality, health and wellbeing education for schools.', 'shield', 5),
('research', 'Research & Innovation', 'Evidence-based educational research, innovation and knowledge sharing.', 'flask', 6)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `blurb` = VALUES(`blurb`),
  `icon` = VALUES(`icon`),
  `sort_order` = VALUES(`sort_order`);

-- site_countries
INSERT INTO `site_countries` (`id`, `name`, `sort_order`) VALUES
(1, 'Afghanistan', 1),
(2, 'Bangladesh', 2),
(3, 'Bhutan', 3),
(4, 'India', 4),
(5, 'Maldives', 5),
(6, 'Nepal', 6),
(7, 'Pakistan', 7),
(8, 'Sri Lanka', 8)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `sort_order` = VALUES(`sort_order`);

-- site_stats
INSERT INTO `site_stats` (`id`, `value`, `label`, `sort_order`) VALUES
(1, 'UNESCO', 'Category 2 Centre', 1),
(2, '8', 'Member Countries', 2),
(3, '10+', 'Years of expertise', 3),
(4, '12.9M+', 'Teachers in SAARC region', 4)
ON DUPLICATE KEY UPDATE
  `value` = VALUES(`value`),
  `label` = VALUES(`label`),
  `sort_order` = VALUES(`sort_order`);

-- testimonials
INSERT INTO `testimonials` (`id`, `quote`, `name`, `meta`, `stars`, `is_active`, `sort_order`) VALUES
(1, 'The problem-based learning workshop completely changed how I plan my lessons. My students now ask better questions and work together far more than before.', 'Participant, PBL Seminar 2025', 'Secondary school teacher', 5, 1, 1),
(2, 'The inclusive education programme gave me practical strategies I could use in class the very next day. The trainers were knowledgeable and supportive.', 'Participant, Inclusive Education', 'Primary school teacher', 5, 1, 2),
(3, 'As a teacher educator, the digital and blended learning diploma helped me redesign my own courses and support teachers in my district.', 'Participant, Digital & Blended Learning', 'Teacher educator', 5, 1, 3)
ON DUPLICATE KEY UPDATE
  `quote` = VALUES(`quote`),
  `name` = VALUES(`name`),
  `meta` = VALUES(`meta`),
  `stars` = VALUES(`stars`),
  `is_active` = VALUES(`is_active`),
  `sort_order` = VALUES(`sort_order`);

-- hero_slides
INSERT INTO `hero_slides` (`id`, `tag`, `title`, `text`, `image`, `sort_order`, `is_active`) VALUES
(1, 'UNESCO Category 2 Centre', 'Welcome to the South Asian Centre for Teacher Development', 'A regional centre dedicated to transforming teacher education across South Asia, contributing to Sustainable Development Goal 4.', 'img/hero-1.jpg', 1, 1),
(2, 'Regional Training', 'Advancing Teacher Development Across South Asia', 'Localised, high-quality teacher training that empowers educators through accessible, interactive and multilingual learning.', 'img/hero-2.jpg', 2, 1),
(3, 'A decade of expertise', 'Building Partnerships for Quality Education', 'Working with member countries, universities and development partners to strengthen teaching and learning across the region.', 'img/hero-3.jpg', 3, 1),
(4, 'Research & Innovation', 'Evidence-Based Teacher Professional Development', 'Research, seminars and workshops that turn evidence into better classroom practice for every learner.', 'img/hero-4.jpg', 4, 1)
ON DUPLICATE KEY UPDATE
  `tag` = VALUES(`tag`),
  `title` = VALUES(`title`),
  `text` = VALUES(`text`),
  `image` = VALUES(`image`),
  `sort_order` = VALUES(`sort_order`),
  `is_active` = VALUES(`is_active`);

-- site_downloads
INSERT INTO `site_downloads` (`id`, `title`, `file_url`, `type`, `sort_order`, `is_active`) VALUES
(1, 'SACTD Prospectus 2026', 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf', 'PDF', 1, 1)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `file_url` = VALUES(`file_url`),
  `type` = VALUES(`type`),
  `sort_order` = VALUES(`sort_order`),
  `is_active` = VALUES(`is_active`);

-- site_seasonal_settings
INSERT INTO `site_seasonal_settings` (`id`, `active_season`, `animation_enabled`, `popup_enabled`, `popup_title`, `popup_message`, `popup_button_text`, `popup_button_url`, `popup_delay`, `popup_frequency`) VALUES
(1, 'off', 1, 0, 'A message from SACTD', '', 'Learn more', 'index.php', 1200, 'session')
ON DUPLICATE KEY UPDATE
  `popup_title` = VALUES(`popup_title`),
  `popup_button_url` = VALUES(`popup_button_url`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
