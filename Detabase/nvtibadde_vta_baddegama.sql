-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 09:45 AM
-- Server version: 10.11.20-MariaDB-cll-lve
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `nvtibadde_vta_baddegama`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `serviceid` varchar(11) NOT NULL,
  `type` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `email`, `password`, `serviceid`, `type`) VALUES
('Admin', 'Admin@gmail.com', '$2y$10$lPKGoakT1SO5yJ7sF4fBXuA.TD8s4ibWb4GAlHLmNGiIU2I0wePga', 'S001', 'admin'),
('Ravi', 'earlakshmanvta@gmail.com', '$2y$10$eCfShkfUgxdfqv7GtHLKYu7x5hhEyVr0KJisZItNGSn95ucP6YTuC', '1119', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `course`
--

CREATE TABLE `course` (
  `id` int(11) NOT NULL,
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
  `course_video` varchar(700) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course`
--

INSERT INTO `course` (`id`, `course_no`, `course_name`, `nvq_level`, `course_type`, `qualifications`, `course_duration`, `course_fee`, `course_description`, `course_image`, `status`, `category`, `course_video`) VALUES
(1, 'K72S014.0', 'National Certificate - Software Developer', 4, 'Full-time', 'Pass the GCE (O/L)', 12, '31,300.00', 'Start your career in software development with the NVQ Level 4 qualification in Sri Lanka. This practical training program covers programming, database management, system analysis, Desktop Application Development, web application development and Mobile Application Development. Learn the skills needed to design, code, and test real-world software solutions using modern technologies. Upon completion, you’ll be ready for entry-level jobs in IT or further studies in advanced computing and software engineering.', 'course_1763055074_691615e2372c6.jpg', 'active', '1', 'https://youtu.be/niU1uKqBT-0'),
(7, 'K72T001.2', 'National Diploma - Information & Communication Technology', 5, 'Full-time', 'Passed NVQ Level 4 / NCICT or Equivalent (A/L) 3 Passed with (A/L) ICT', 12, '48,300.00', 'The NVQ ICT Level 5 qualification develops advanced skills in information and communication technology, focusing on system management and professional IT solutions.It prepares learners for higher-level technical roles and further studies in the ICT field.', 'course_img_6904367a1eb82_1761883770.jpeg', 'active', '1', 'https://youtu.be/Wz0JyVWF3-4'),
(8, 'F45T002.1', 'National Diploma - Quantity Surveying', 5, 'Full-time', 'GCE (A/L) Mathematics or Bio-Science, Commerce with high with (O/L) Maths, English-Computer Technology', 12, '27,300.00', 'The NVQ Quantity Surveying Level 5 qualification focuses on advanced cost management, project planning, and construction contract administration.It prepares learners for professional roles in the construction industry with strong analytical and managerial skills.', 'course_1762623942_690f81c65e231.jpg', 'active', '2', 'https://youtu.be/rqRR4eJEGsg'),
(9, 'E40S002.3', 'National Certificate - Electronic Appliances Maintenance Technician', 4, 'Full-time', 'GCE (O/L)', 12, '25,300.00', 'The Electronic Appliances Maintenance Technician qualification trains learners to install, maintain, and repair household and industrial electronic equipment.It provides practical skills and technical knowledge required for a career in the electronics service industry.', 'course_img_69043e7faa333_1761885823.jpg', 'active', '3', 'https://youtu.be/nMm7-LPQmh8'),
(10, 'K72S012.0', 'National Certificate - Multimedia Designing Associate', 4, 'Full-time', 'Pass the GCE (O/L)', 12, '51,300.00', 'Develop your creative and technical skills with the NVQ Level 4 Multimedia Designing Associate course in Sri Lanka. Learn graphic design, video editing, animation, and digital content creation using industry-standard tools. This course prepares you for careers in multimedia production, advertising, and digital media, or for higher studies in creative design and visual communication.', 'course_img_6904404c59a2e_1761886284.jpg', 'active', '1', 'https://youtu.be/RFwFFfQ6DdM'),
(12, 'E40S001.6', 'National Certificate - Electrician', 4, 'Full-time', 'Pass the GCE (O/L)', 12, '25,300.00', 'The Electrician qualification trains learners to install, maintain, and repair electrical systems in residential, commercial, and industrial settings.It provides the technical knowledge and safety skills needed for a professional career in the electrical field.', 'course_img_690443e3aefaf_1761887203.jpg', 'active', '3', 'https://youtu.be/nMm7-LPQmh8'),
(13, 'K72S015.0', 'National Certificate - Computer Hardware & Network Technician', 4, 'Full-time', 'Pass the GCE (O/L)', 12, '36,300.00', 'The Computer Hardware & Network Technician qualification focuses on assembling, troubleshooting, and maintaining computer systems and network infrastructures.It provides learners with practical skills in hardware repair, networking, and system support for IT-related careers.', 'course_1762623260_690f7f1c0abc3.jpg', 'active', '1', 'https://youtu.be/Wz0JyVWF3-4'),
(14, 'M80S001.3', 'National Certificate - Preschool Teacher (Early Childhood Development)', 4, 'Full-time', 'GCE (A/L) Singing / Instrument Playing / Dancing Skills', 12, '39,300.00', 'The Pre-School Teacher (Early Childhood Development) qualification focuses on nurturing young children\'s learning, creativity, and social skills through play-based education.It prepares learners to plan and deliver early childhood educational activities in a safe and caring environment.', 'course_img_6904496e4fcb5_1761888622.jpg', 'active', '5', 'https://youtu.be/v9pO7tkKZ8M'),
(15, 'E41S001.5', 'National Certificate - Plumber', 4, 'Full-time', 'Pass the GCE (O/L)', 12, '2300.00', 'The Plumber qualification trains learners to install, repair, and maintain plumbing systems in residential, commercial, and industrial settings.It provides practical skills and technical knowledge required for a professional career in plumbing and water system management.', 'course_img_69044f7e2f73c_1761890174.jpg', 'inactive', '2', 'https://youtu.be/rqRR4eJEGsg'),
(16, 'H55S010.2', 'National Certificate - Professional Cookery (Commis)', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '49,150.00', 'The Professional Cookery (Commis) qualification focuses on developing fundamental cooking skills, food preparation, and kitchen hygiene practices.It prepares learners for entry-level positions in professional kitchens, enabling them to work under supervision and gain practical culinary experience.', 'course_1761897900_69046dac61844.png', 'active', '4', 'https://youtu.be/rpVyzRrnaks'),
(17, 'H55S005.1', 'National Certificate - Food and Beverage Associate', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '24,150.00', 'The Food & Beverage Associate qualification focuses on providing excellent customer service, handling food and drinks, and maintaining hygiene standards in hospitality settings.It prepares learners for entry-level roles in restaurants, hotels, and catering services, emphasizing teamwork and professional etiquette.', 'course_img_690452ba08a8f_1761891002.jpg', 'active', '4', 'https://youtu.be/rpVyzRrnaks'),
(18, 'K72S004.2', 'National Certificate - Information and Communication Technology Technician', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '26,150.00', 'The ICT Technician Level 4 qualification focuses on developing practical skills in computer systems, networking, and technical support.It prepares learners to manage, maintain, and troubleshoot ICT equipment and systems in professional environments.', 'course_img_690455b87f7f1_1761891768.jpg', 'active', '1', 'https://youtu.be/Wz0JyVWF3-4'),
(19, 'N85S024.0', 'National Certificate - Child Caregiver', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '24,150.00', 'The Child Caregiver NVQ Level 4 qualification focuses on advanced skills in child development, health, and safety for young children.It prepares learners to provide professional care and support in early childhood education and caregiving settings.', 'course_img_6904577dd2763_1761892221.jpg', 'active', '5', 'https://youtu.be/v9pO7tkKZ8M'),
(20, 'E40S003.2', 'National Certificate - Electric Machine Winder', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '15,150.00', 'A Level 4 Electric Machine Winder can wind complex coils for industrial electric machines.They are skilled in inspecting, repairing, and maintaining high-voltage motors and generators.', 'course_1762623551_690f803fa7550.jpg', 'active', '3', 'https://youtu.be/nMm7-LPQmh8'),
(21, 'F45S003.4', 'National Certificate - Aluminium Fabricator', 4, 'Full-time', 'GCE (O/L) Special Skills', 6, '17,150.00', 'As an NVQ Levelâ€¯4 Aluminium Fabricator you are skilled in fabricating and installing aluminium doors, windows, partitions, shopâ€‘fronts and curtainâ€‘walls, using hand and power tools with accuracy. You also take responsibility for reading working drawings, measuring and cutting materials, finishing the product to specification, and ensuring workplace health & safety practices are followed.', 'course_1762623528_690f8028e0511.jpg', 'active', '2', 'https://youtu.be/rqRR4eJEGsg'),
(22, 'D15S002.2', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '43,150.00', 'As a Levelâ€¯4 Baker/Commis in Pastry &â€¯Bakery, you independently prepare breads, cakes, pastries and desserts, following recipes and industry standards for quality, hygiene and presentation.You take responsibility for arranging workstations, measuring ingredients, baking and decorating a range of bakery products, and ensuring safe operation of bakery equipment.', 'course_1762623632_690f8090ef4dd.webp', 'active', '4', 'https://youtu.be/rpVyzRrnaks'),
(23, 'F45S007.2', 'National Certificate - Quantity Surveying Assistant', 4, 'Full-time', 'GCE (A/L) Mathematics or Bio-Science, Commerce with high with (O/L) Maths, English-Computer Technology', 6, '27,300.00', 'As a Level-L4 Quantity Surveying Assistant, you support cost estimating, take offs, tendering and contract administration under supervision of a qualified quantity surveyor.You assist in preparing bills of quantities, tracking project costs, measuring works, and maintaining accurate financial records to ensure construction projects stay on budget.', 'course_img_69046575140cd_1761895797.jpeg', 'active', '2', 'https://youtu.be/rqRR4eJEGsg'),
(24, 'N85S010.1', 'National Certificate - Care Giver (Elder)', 3, 'Part-time', 'GCE (O/L)', 360, '41,450.00', 'Completed NVQ Level 3 in Elder Care with practical experience in supporting elderly individuals.Skilled in providing quality care, maintaining hygiene, and promoting the wellbeing of elders.', 'course_img_69046a2115244_1761896993.jpg', 'active', '5', 'https://youtu.be/v9pO7tkKZ8M'),
(25, 'H55S043.0', 'National Certificate - Hotel Operations Multitasker', 3, 'Part-time', 'GCE (O/L)', 360, '66,650.00', 'NVQ Level 3 in Hotel Operations with hands-on experience in front office, housekeeping, and food service.Capable of multitasking efficiently in hotel environments while maintaining high standards of guest service.', 'course_1762623809_690f81410a140.webp', 'active', '4', 'https://youtu.be/rpVyzRrnaks'),
(26, 'K72S004.2(P)', 'ICT Technician Online Blended Mode', 3, 'Part-time', 'GCE O/L', 420, '27,850.00', 'An ICT (Information and Communication Technology) technician is a professional who installs, maintains, and repairs computer hardware, software, and networks, while providing technical support to users. Their duties can include troubleshooting hardware and software issues, setting up new equipment, managing networks, and helping employees or students with their IT-related problems.', 'course_img_690ce5ee65d13_1762452974.jpg', 'active', '1', 'https://youtu.be/Wz0JyVWF3-4'),
(28, 'G50S007.3', 'National Certificate - Three Wheeler Technician', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '18150', 'This National Vocational Qualification (NVQ) course provides the essential practical and theoretical knowledge required for the maintenance and repair of three-wheeled vehicles (Tuk-Tuks/Auto Rickshaws).\r\n\r\nKey training areas include the repair of 2-stroke and 4-stroke engines, transmission systems (clutch/gearbox), braking systems, steering components, and electrical system troubleshooting. Students also receive training in safe workshop practices and the correct use of specialized tools.\r\n\r\nSuccessful completion grants the NVQ certificate and equips trainees with the skills needed for immediate employment as professional technicians or for starting their own repair business.', 'course_img_6920020b57ee2_1763705355.jpg', 'active', '3', ''),
(29, 'G50S006.4', 'National Certificate - Motorcycle Technician', 4, 'Full-time', 'Pass the GCE (O/L)', 6, '18150', 'This National Vocational Qualification (NVQ) course offers comprehensive training in the maintenance, diagnosis, and repair of motorcycles and scooters.\r\n\r\nThe curriculum covers both two-stroke and four-stroke engines, focusing on precise engine overhauls and tuning. Key modules include troubleshooting and servicing electrical systems, transmission and clutch systems, brake systems, and the suspension and chassis.\r\n\r\nThe training emphasizes the use of specialized tools, adherence to safety standards, and practical, hands-on experience. Upon certification, graduates are qualified to work as skilled Motorcycle Mechanics or to start their own professional service centers.', 'course_1763709953_692014012493f.jpg', 'active', '3', '');

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_categories`
--

INSERT INTO `course_categories` (`id`, `category_name`) VALUES
(2, 'Building and Construction'),
(3, 'Electrical and Electronic'),
(4, 'Hotel and Tourism'),
(1, 'ICT and Multimedia Technology'),
(5, 'Personal Community Development');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `id` int(11) NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`id`, `itemno`, `lab_id`, `office_id`, `equipment_type_id`, `qty`, `description_model`, `ib_no`, `gro_no`, `gio_no`, `serial_no`, `hdd`, `ram`, `processor`, `location`, `purchase_date`, `warranty_expiry`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(7, 'NVTI-BDG-SD-PC-01', 1, NULL, 1, 1, 'Lenovo', 'IB-14', '099004', '18852', 'GM0SZ9AZ', '256GB NVME + 1TB HDD', '32GB(16 x 2) DDR4', 'i5 13400', 'Software Section', '2025-01-01', '2027-01-01', 'Active', '', '2026-08-17 08:24:02', '2026-09-01 05:13:22'),
(8, 'NVTI-BDG-SD-PC-02', 1, NULL, 1, 1, 'Ewis', 'IB-14', '099017', '61707', '2510DT2273B01174', '256GB NVME + 1TB SATA SSD', '32GB(32 x 1) DDR5', 'i5 14500', 'Software Section', '2026-01-26', '2029-01-26', 'Active', '', '2026-08-17 08:33:07', '2026-09-01 05:15:28'),
(9, 'NVTI-BDG-SD-PC-03', 1, NULL, 1, 1, 'Ewis', 'IB-14', '099017', '61707', '2510DT2273B01190', '256GB NVME + 1TB SATA SSD', '32GB(32 x 1) DDR5', 'i5 14500', 'Software Section', '2026-01-26', '2029-01-26', 'Active', '', '2026-08-17 08:36:08', '2026-09-01 05:16:01'),
(10, 'NVTI-BDG-SD-PC-04', 1, NULL, 1, 1, 'Ewis', 'IB-14', '099017', '61707', '2510DT2273B01182', '256GB NVME + 1TB SATA SSD', '32GB(32 x 1) DDR5', 'i5 14500', 'Software Section', '2026-01-26', '2029-01-26', 'Active', '', '2026-08-17 08:37:53', '2026-09-01 05:16:32'),
(11, 'NVTI-BDG-SD-PC-05', 1, NULL, 1, 1, 'Lenovo', 'IB-14', '099004', '18852', 'GM0SZ9C5', '256GB NVME + 1TB HDD', '32GB(16 x 2) DDR4', 'i5 13400', 'Software Section', '2025-01-01', '2027-01-01', 'Active', '', '2026-08-17 08:39:57', '2026-09-01 05:18:46'),
(12, 'NVTI-BDG-SD-PC-06', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVE2', '500GB NVME', '8GB(8 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:43:15', '2026-09-01 06:09:00'),
(13, 'NVTI-BDG-SD-PC-07', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVCE', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:44:32', '2026-09-01 06:09:58'),
(14, 'NVTI-BDG-SD-PC-08', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVF5', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:45:59', '2026-09-01 06:10:30'),
(15, 'NVTI-BDG-SD-PC-09', 1, NULL, 1, 1, 'Lenovo', 'IB-11', '063741', '18648', 'PC13NVBK', '500GB NVME', '16GB(8 x 2) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:47:21', '2026-09-01 06:10:48'),
(16, 'NVTI-BDG-SD-PC-10', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVHW', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:48:13', '2026-09-01 06:11:02'),
(17, 'NVTI-BDG-SD-PC-11', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVGY', '500GB NVME', '16GB(8 x 2) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:49:13', '2026-09-01 06:11:29'),
(18, 'NVTI-BDG-SD-PC-12', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVCW', '500GB NVME', '16GB(8 x 2) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:50:01', '2026-09-01 06:13:00'),
(19, 'NVTI-BDG-SD-PC-13', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVF4', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:50:58', '2026-09-01 06:14:04'),
(20, 'NVTI-BDG-SD-PC-14', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVJ5', '500GB NVME', '8GB(8 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:52:28', '2026-09-01 06:45:32'),
(21, 'NVTI-BDG-SD-PC-16', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVDX', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:55:19', '2026-09-01 06:46:03'),
(22, 'NVTI-BDG-SD-PC-15', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVCX', '500GB NVME', '12GB(8 + 4) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:57:24', '2026-09-01 06:45:48'),
(23, 'NVTI-BDG-SD-PC-17', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVDQ', '500GB NVME', '8GB(8 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 08:59:42', '2026-09-01 06:46:24'),
(24, 'NVTI-BDG-SD-PC-18', 1, NULL, 1, 1, 'Lenovo', 'IB-11', '063741', '18648', 'PC13NVH0', '500GB NVME', '16GB(8 x 2) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:02:33', '2026-09-01 06:46:43'),
(25, 'NVTI-BDG-SD-PC-19', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVJ0', '500GB NVME', '16GB(8 x 2) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:03:45', '2026-09-01 06:58:57'),
(26, 'NVTI-BDG-SD-PC-20', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVCN', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:04:45', '2026-09-01 06:59:14'),
(27, 'NVTI-BDG-SD-PC-21', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVF6', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2019-05-07', 'Active', '', '2026-08-17 09:05:44', '2026-09-01 06:59:34'),
(28, 'NVTI-BDG-SD-PC-22', 1, NULL, 1, 1, 'Lenovo', 'IB-12', '063741', '18648', 'PC13NVGP', '500GB NVME', '16GB(16 x 1) DDR4', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:07:25', '2026-09-01 06:59:56'),
(29, 'NVTI-BDG-SD-PC-23', 1, NULL, 1, 1, 'Lenovo', 'IB-11', '063741', '18648', 'PC13NVE5', '500GB NVME', '8Gb', 'i3 8100', 'Software Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:08:27', '2026-09-01 07:00:20'),
(30, 'NVTI-BDG-SD-PC-24', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVEW', '1TB Sata', '8Gb', 'i3 8100', 'Pre Schools', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-17 09:09:53', '2026-09-01 07:00:36'),
(31, 'NVTI-BDG-SD-PRN-01', 1, NULL, 6, 1, 'LaserJet 107A', 'IB-59', '63767', '59975', 'CNB2NC8VRG', '', '', '', 'Software Developer Section', '2021-10-06', '2022-10-06', 'Active', '', '2026-08-18 15:21:48', '2026-09-01 07:40:10'),
(32, 'NVTI-BDG-SD-WAP-01', 1, NULL, 9, 1, 'TP Link', 'IB-01', NULL, NULL, 'Undifind', '', '', '', 'Software Developer Section', '2019-08-05', '2020-08-05', 'Active', 'This is long time Access Point', '2026-08-20 07:55:02', '2026-08-25 14:51:38'),
(33, 'NVTI-BDG-SD-WAP-02', 1, NULL, 9, 1, 'TP Link', 'IB-01', NULL, NULL, 'Undifind', '', '', '', 'Software Developer Section', '2018-01-01', NULL, 'Damaged', 'Not Good Conditions', '2026-08-20 07:56:46', '2026-08-25 14:52:19'),
(34, 'NVTI-BDG-SD-AC-01', 1, NULL, 40, 1, 'BTU 48000', 'IB-02', '99013', '18977', 'SFFOHDR9NSH323000131-SFFODDR9MGT06L000081', '', '', '', 'Software Developer Section', '2025-12-22', '2026-12-22', 'Active', '', '2026-08-20 08:01:38', '2026-09-01 07:30:09'),
(35, 'NVTI-BDG-SD-CB-01', 1, NULL, 41, 1, 'Glass Cupboard', 'IB-11', NULL, NULL, '', '', '', '', 'Software Developer Section', NULL, NULL, 'Active', '', '2026-08-20 08:07:33', '2026-08-20 09:25:44'),
(36, 'NVTI-BDG-SD-CB-02', 1, NULL, 41, 1, '4 Doorver Steel File cupboard', 'IB-11', NULL, NULL, '', '', '', '', 'Software Developer Section', NULL, NULL, 'Active', '', '2026-08-20 08:08:49', '2026-08-20 09:25:58'),
(37, 'NVTI-BDG-SD-PC-25', 1, NULL, 1, 1, 'Lenovo', 'IB-13', '063741', '18648', 'PC13NVCP', '500GB NVME', '8GB(8 x 1) DDR4', 'i3 8100', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-20 08:44:02', '2026-09-01 07:00:52'),
(38, 'NVTI-BDG-SD-PC-26', 1, NULL, 1, 1, 'Lenovo', 'IB-14', '099004', '18852', 'GMOSZ9CH', '256GB NVME + 1TB', '16GB(8 x 2) DDR4', 'i5 13400', 'Software Developer Section', '2025-01-01', '2027-01-01', 'Active', '', '2026-08-20 08:52:23', '2026-09-01 05:19:37'),
(39, 'NVTI-BDG-SD-GT-01', 1, NULL, 42, 1, 'Graphic Tablet', 'IB-25', NULL, NULL, '35J91986400151', '', '', '', 'Software Developer Section', '2018-01-01', NULL, 'Active', '', '2026-08-20 09:00:00', '2026-08-20 09:00:00'),
(40, 'NVTI-BDG-SD-SW-01', 1, NULL, 8, 1, 'TP Link 24 port', 'IB-53', '99005', '146', '', '', '', '', 'Software Developer Section', '2025-05-07', NULL, 'Active', '', '2026-08-20 09:03:12', '2026-09-01 07:38:29'),
(41, 'NVTI-BDG-SD-PRJ-01', 1, NULL, 7, 1, 'Epson EB-X49', 'IB-60', '63796', '01312', 'X8B63Y00293', '', '', '', 'Software Developer Section', '2024-07-04', '2025-07-04', 'Active', '', '2026-08-20 09:09:11', '2026-09-01 07:34:56'),
(42, 'NVTI-BDG-SD-PRN-02', 1, NULL, 6, 1, 'PENTUM Laser Jet', 'IB-60', '99016', '61708', 'CK8XV000N6', '', '', '', 'Office', '2026-01-06', '2027-01-06', 'Active', '', '2026-08-20 09:11:04', '2026-09-01 07:33:22'),
(44, 'NVTI-BDG-SD-WNA-01', 1, NULL, 43, 2, 'No', 'IB-01', NULL, NULL, '', '', '', '', '', '2023-08-11', NULL, 'Active', '', '2026-08-20 10:17:11', '2026-08-20 10:17:11'),
(45, 'NVTI-BDG-SD-MON-01', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-45', '063741', '18648', 'VNA2LBRX', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:06:26', '2026-09-01 07:02:10'),
(46, 'NVTI-BDG-SD-MON-02', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NWX8', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:12:58', '2026-09-01 07:02:25'),
(47, 'NVTI-BDG-SD-MON-03', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NVH8', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:16:24', '2026-09-01 07:02:42'),
(48, 'NVTI-BDG-SD-MON-04', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NVLR', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:19:24', '2026-09-01 07:02:59'),
(49, 'NVTI-BDG-SD-MON-05', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NWX5', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:23:49', '2026-09-01 07:03:25'),
(50, 'NVTI-BDG-SD-MON-06', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NWWR', '', '', '', 'Software Developer Section', '2019-01-07', '2021-05-07', 'Active', '', '2026-08-21 07:26:08', '2026-09-01 07:04:15'),
(51, 'NVTI-BDG-SD-MON-07', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NVH1', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:30:00', '2026-09-01 07:04:30'),
(52, 'NVTI-BDG-SD-MON-08', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NWR0', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:32:23', '2026-09-01 07:04:47'),
(53, 'NVTI-BDG-SD-MON-09', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-45', '063741', '18648', 'VNA2NWR8', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:35:13', '2026-09-01 07:05:01'),
(54, 'NVTI-BDG-SD-MON-10', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-45', '063741', '18648', 'VNA2NVL2', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:40:10', '2026-09-01 07:05:16'),
(55, 'NVTI-BDG-SD-MON-11', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NVGX', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:43:00', '2026-09-01 07:05:32'),
(56, 'NVTI-BDG-SD-MON-12', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NWWY', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:50:57', '2026-09-01 07:06:28'),
(57, 'NVTI-BDG-SD-MON-13', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NVL9', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:54:16', '2026-09-01 07:06:42'),
(58, 'NVTI-BDG-SD-MON-14', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NVGV', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:56:55', '2026-09-01 07:06:59'),
(59, 'NVTI-BDG-SD-MON-15', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NVH3', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 07:59:45', '2026-09-01 07:07:14'),
(60, 'NVTI-BDG-SD-MON-16', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-46', '063741', '18648', 'VNA2NVGW', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 08:03:03', '2026-09-01 07:07:41'),
(61, 'NVTI-BDG-SD-MON-17', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-45', '063741', '18648', 'VNA2NVGM', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 08:04:48', '2026-09-01 07:07:56'),
(62, 'NVTI-BDG-SD-MON-18', 1, NULL, 2, 1, 'Lenovo ThinkVision 24\"', 'IB-47', '063741', '18648', 'VNA2NWXB', '', '', '', 'Software Developer Section', '2019-05-07', '2021-05-07', 'Active', '', '2026-08-21 08:05:53', '2026-09-01 07:08:12'),
(63, 'NVTI-BDG-SD-MON-19', 1, NULL, 2, 1, 'Ewis 21.5\"', 'IB-48', '099017', '61707', '2408MO0202620', '', '', '', 'Software Developer Section', '2026-02-19', '2029-02-19', 'Active', '', '2026-08-21 08:18:00', '2026-09-01 05:17:00'),
(64, 'NVTI-BDG-SD-MON-20', 1, NULL, 2, 1, 'Ewis 21.5\"', 'IB-48', '099017', '61707', '2408MO0202543', '', '', '', 'Software Developer Section', '2026-02-19', '2029-02-19', 'Active', '', '2026-08-21 08:19:41', '2026-09-01 05:17:20'),
(65, 'NVTI-BDG-SD-MON-21', 1, NULL, 2, 1, 'Ewis 21.5\"', 'IB-48', '099017', '61707', '2408MO0202025', '', '', '', 'Software Developer Section', '2026-02-19', '2029-02-19', 'Active', '', '2026-08-21 08:20:58', '2026-09-01 05:17:42'),
(66, 'NVTI-BDG-SD-MON-22', 1, NULL, 2, 1, 'Lenovo 19\"', 'IB-48', '099004', '18852', 'V9-0DYAND', '', '', '', 'Software Developer Section', '2025-01-01', '2027-01-01', 'Active', '', '2026-08-21 08:33:53', '2026-09-01 05:21:00'),
(67, 'NVTI-BDG-SD-MON-23', 1, NULL, 2, 1, 'Lenovo 19\"', 'IB-48', '099004', '18852', 'V9-0DYHAN', '', '', '', 'Software Developer Section', '2025-01-01', '2027-01-01', 'Active', '', '2026-08-21 08:35:08', '2026-09-01 05:20:37'),
(68, 'NVTI-BDG-SD-MON-24', 1, NULL, 2, 1, 'HP 19\"', 'IB-47', '63771', '59906', '3CQ9251VB6', '', '', '', 'Software Developer Section', '2021-12-07', '2023-12-07', 'Active', '', '2026-08-21 08:54:36', '2026-09-01 07:11:34'),
(69, 'NVTI-BDG-SD-MON-25', 1, NULL, 2, 1, 'HP 19\"', 'IB-43', '1285576', '63714', '3CQ64515V9', '', '', '', 'Software Developer Section', '2017-06-13', '2020-06-13', 'Active', '', '2026-08-21 09:10:57', '2026-09-01 07:16:34'),
(70, 'NVTI-BDG-SD-MON-26', 1, NULL, 2, 1, 'Lenovo 19\"', 'IB-48', '099004', '18852', 'V9-0DYHBW', '', '', '', 'Pre Schools', '2025-01-10', '2027-01-10', 'Active', '', '2026-08-21 09:12:41', '2026-09-01 05:21:20'),
(76, 'NVTI-BDG-SD-UPS-01', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020397', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:12:35', '2026-09-01 07:21:13'),
(77, 'NVTI-BDG-SD-UPS-02', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020380', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:15:11', '2026-09-01 07:22:08'),
(78, 'NVTI-BDG-SD-UPS-03', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020614', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', 'Replace 2 UPS Battery', '2026-08-25 10:17:01', '2026-09-01 07:22:29'),
(79, 'NVTI-BDG-SD-UPS-04', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020379', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:18:13', '2026-09-01 07:22:41'),
(80, 'NVTI-BDG-SD-UPS-05', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020398', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:19:31', '2026-09-01 07:22:55'),
(81, 'NVTI-BDG-SD-UPS-06', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020283', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:21:41', '2026-09-01 07:23:13'),
(82, 'NVTI-BDG-SD-UPS-07', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020360', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:24:40', '2026-09-01 07:23:28'),
(83, 'NVTI-BDG-SD-UPS-08', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-76', '63744', '35380', '190411020794', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:27:48', '2026-09-01 07:23:50'),
(84, 'NVTI-BDG-SD-UPS-09', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020141', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Under Maintenance', '', '2026-08-25 10:29:22', '2026-09-01 07:24:06'),
(85, 'NVTI-BDG-SD-UPS-10', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020623', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:31:00', '2026-09-01 07:24:29'),
(86, 'NVTI-BDG-SD-UPS-11', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020844', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:32:24', '2026-09-01 07:24:44'),
(87, 'NVTI-BDG-SD-UPS-12', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-75', '63744', '35380', '190411020284', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:33:49', '2026-09-01 07:25:02'),
(88, 'NVTI-BDG-SD-UPS-13', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020624', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:34:49', '2026-09-01 07:25:19'),
(89, 'NVTI-BDG-SD-UPS-14', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020359', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:36:37', '2026-09-01 07:25:43'),
(90, 'NVTI-BDG-SD-UPS-15', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-76', '63744', '35380', '190411020793', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:37:43', '2026-09-01 07:25:59'),
(91, 'NVTI-BDG-SD-UPS-16', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-74', '63744', '35380', '190411020613', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Active', '2026/08/31 Replace 02 UPS battery', '2026-08-25 10:40:29', '2026-09-01 07:26:16'),
(93, 'NVTI-BDG-SD-UPS-17', 1, NULL, 5, 1, 'DCP1200P-T', 'IB-76', '63744', '35380', '190411020688', '', '', '', 'Software Developer Section', '2019-07-15', '2020-07-15', 'Under Maintenance', '', '2026-08-25 10:48:02', '2026-09-01 07:26:33'),
(94, 'NVTI-BDG-SD-UPS-18', 1, NULL, 5, 1, 'DCP650VA', 'IB-76', '99018', '61707', 'E2509088084', '', '', '', 'Software Developer Section', '2026-01-21', '2027-01-21', 'Active', '', '2026-08-25 14:32:57', '2026-09-01 07:28:06'),
(95, 'NVTI-BDG-SD-UPS-19', 1, NULL, 5, 1, 'DCP650VA', 'IB-76', '99018', '61707', 'E2509088083', '', '', '', 'Software Developer Section', '2027-01-21', '2027-01-21', 'Active', '', '2026-08-25 14:36:12', '2026-09-01 07:28:37'),
(96, 'NVTI-BDG-SD-UPS-20', 1, NULL, 5, 1, 'DCP650VA', 'IB-76', '99018', '61707', 'E2509088007', '', '', '', 'Software Developer Section', '2026-01-21', '2027-01-21', 'Active', '', '2026-08-25 14:40:08', '2026-09-01 07:28:58'),
(100, 'NVTI-BDG-SD-WC-01', 1, NULL, 47, 5, 'Web Camera', 'IB-08', NULL, NULL, '', '', '', '', 'Software Developer Section', '0000-00-00', '0000-00-00', 'Active', '', '2026-08-25 15:12:19', '2026-08-25 15:12:19'),
(101, 'NVTI-BDG-SD-CC-01', 1, NULL, 48, 23, 'Computer Chair', 'IB-80', NULL, NULL, '', '', '', '', 'Software Developer Section', '0000-00-00', '0000-00-00', 'Active', '', '2026-08-25 15:13:48', '2026-08-25 15:13:48'),
(102, 'NVTI-BDG-SM-SB-01', 13, NULL, 56, 1, 'Smart TV', 'test1', NULL, NULL, '', '', '', '', 'Smart Class', '0000-00-00', '0000-00-00', 'Active', '', '2026-08-25 17:40:24', '2026-08-25 17:40:24'),
(103, 'NVTI-BDG-SM-LAP-01', 13, NULL, 13, 1, 'LENAVO  82TS', '', NULL, NULL, 'PF4BCSEV', '500GB NVME', '8Gb', '12th Gen Intel(R) Core(TM) i5-1235U', 'Lakshman', '0000-00-00', '0000-00-00', 'Active', '', '2026-08-25 17:57:17', '2026-08-25 17:57:17'),
(133, 'NVTI-BDG-SD-MON-27', 1, NULL, 2, 1, 'Asser EK251Q', 'IB-48', '099024', '22818', 'MMV1BSG0036120844B3Wo1', '', '', '', 'Software Developer Section', '2026-11-02', '2029-09-02', 'Active', '', '2026-11-02 06:51:03', '2026-11-03 08:52:36'),
(134, 'NVTI-BDG-SD-MON-28', 1, NULL, 2, 1, 'Asser EK251Q', 'IB-48', '099024', '22818', 'MMV1BSG0036231EE323Wo1', '', '', '', 'Software Developer Section', '2026-11-02', '2029-11-02', 'Active', '', '2026-11-02 06:52:30', '2026-11-03 08:53:09'),
(135, 'NVTI-BDG-SD-MON-29', 1, NULL, 2, 1, 'Asser EK251Q', 'IB-48', '099024', '22818', 'MMV1BSG0036231ED073Wo1', '', '', '', 'Software Developer Section', '2026-11-02', '2029-11-02', 'Active', '', '2026-11-02 06:54:31', '2026-11-03 08:53:46');

-- --------------------------------------------------------

--
-- Table structure for table `equipment_documents`
--

CREATE TABLE `equipment_documents` (
  `id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `document_name` varchar(150) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `document_type` varchar(50) DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equipment_maintenance`
--

CREATE TABLE `equipment_maintenance` (
  `id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `maintenance_date` date NOT NULL,
  `issue_observation` text DEFAULT NULL,
  `action_taken` text DEFAULT NULL,
  `parts_software` varchar(255) DEFAULT NULL,
  `technician` varchar(150) DEFAULT NULL,
  `maintenance_cost` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('Completed','Pending','Follow-up Required','Out of Service') DEFAULT 'Completed',
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `equipment_maintenance`
--

INSERT INTO `equipment_maintenance` (`id`, `equipment_id`, `maintenance_date`, `issue_observation`, `action_taken`, `parts_software`, `technician`, `maintenance_cost`, `status`, `remarks`, `created_at`) VALUES
(19, 29, '2026-03-25', 'Request for Prior Approval to Replace Computer Components', 'I kindly request prior approval from the Head Office to replace the motherboard and power supply unit (PSU) of the computer, as the existing components are faulty and require replacement.', 'Motherboard,Power Supply Unit', 'TM SooriyaArachchi', 0.00, 'Completed', '', '2026-08-25 10:38:08'),
(20, 29, '2026-07-25', '“Preliminary approval has been granted by the Head Office for the replacement of the computer’s motherboard and power supply unit (PSU).”', 'quotations were called for the replacement of the computer’s motherboard and power supply unit (PSU).”', '', '', 0.00, 'Completed', '', '2026-08-25 10:40:48'),
(21, 29, '2026-08-20', 'Final approval has been granted by the Head Office for the replacement of the computer’s motherboard and power supply unit (PSU)', 'The Purchase Order was issued to the supplier for the procurement of the required parts for the repair of the computer.', '', '', 0.00, 'Completed', '', '2026-08-25 10:47:57'),
(22, 29, '2026-08-28', 'Repare PC with Component', 'Replace Mother board and Power Supply Unit', 'Motherboard, PowerSupply Unit', 'TM SooriyaArachchi', 35200.00, 'Completed', '', '2026-08-28 15:41:51'),
(23, 30, '2026-08-28', 'Repare with Component', 'Replae Powery Supply and Mother Board', 'Motherboard,Power Supply Unit', 'TM SooriyaArachchi', 35200.00, 'Completed', '', '2026-08-28 15:52:47'),
(24, 76, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:30:17'),
(25, 77, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:31:08'),
(26, 79, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:31:45'),
(27, 80, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:32:23'),
(28, 81, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:32:59'),
(29, 82, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:33:27'),
(30, 83, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:34:20'),
(31, 85, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:34:48'),
(32, 86, '2026-08-31', 'Battery Error', '', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:35:19'),
(33, 87, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:35:54'),
(34, 88, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:36:18'),
(35, 89, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:36:50'),
(36, 90, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:37:38'),
(37, 91, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:38:11'),
(39, 78, '2026-08-31', 'Battery Error', 'Replace Battery', '12V UPS 2 Battery Replace', 'TM SooriyaArachchi', 8400.00, 'Completed', '', '2026-08-31 09:45:36');

-- --------------------------------------------------------

--
-- Table structure for table `equipment_qr`
--

CREATE TABLE `equipment_qr` (
  `id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `qr_token` varchar(100) NOT NULL,
  `qr_url` varchar(500) NOT NULL,
  `generated_at` timestamp NULL DEFAULT current_timestamp(),
  `last_generated_at` timestamp NULL DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `equipment_types`
--

CREATE TABLE `equipment_types` (
  `id` int(11) NOT NULL,
  `type_code` varchar(20) NOT NULL,
  `type_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `equipment_types`
--

INSERT INTO `equipment_types` (`id`, `type_code`, `type_name`, `description`, `status`) VALUES
(1, 'PC', 'Desktop PC', NULL, 'Active'),
(2, 'MON', 'Monitor', NULL, 'Active'),
(3, 'KB', 'Keyboard', NULL, 'Active'),
(4, 'MS', 'Mouse', NULL, 'Active'),
(5, 'UPS', 'UPS', NULL, 'Active'),
(6, 'PRN', 'Printer', NULL, 'Active'),
(7, 'PRJ', 'Multimedia Projector', NULL, 'Active'),
(8, 'SW', 'Network Switch', NULL, 'Active'),
(9, 'WAP', 'Wireless Access Point', NULL, 'Active'),
(10, 'RTR', 'Router', NULL, 'Active'),
(11, 'RACK', 'Network Rack', NULL, 'Active'),
(12, 'SRV', 'Server', NULL, 'Active'),
(13, 'LAP', 'Laptop', NULL, 'Active'),
(40, 'AC', 'Air Condition', 'Air condition Machine', 'Active'),
(41, 'CB', 'Cupboard', 'Cupboard all type', 'Active'),
(42, 'GT', 'Graphic Tablet', 'Graphic Tablet', 'Active'),
(43, 'WNA', 'Wireless Network Adapter', 'All Types', 'Active'),
(44, 'BT', 'Bluetooth Adapter', 'Bluetooth Adapter', 'Active'),
(45, 'VA', 'Video Adapter', 'VGA Adapter', 'Active'),
(46, 'ASW', 'Antistatic Wrip Stript', 'Antistatic Wrip Stript', 'Active'),
(47, 'WC', 'Web Camera', 'Web Camera', 'Active'),
(48, 'CC', 'Computer Chair', 'Computer Chair', 'Active'),
(49, 'HP', 'HeadPhone', 'HeadPhone', 'Active'),
(50, 'PHD', 'Protable Harddisc', 'External Harddisc', 'Active'),
(52, 'SC', 'Scanner', 'Scanner', 'Active'),
(53, 'SP', 'Speaker', 'Sound System', 'Active'),
(54, 'TB', 'Table', 'Computer Table Office Table', 'Active'),
(55, 'WB', 'White board', 'Magi Board', 'Active'),
(56, 'SB', 'Smart Board', 'Smart Board', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `description` text NOT NULL,
  `main_image` varchar(255) NOT NULL,
  `sub_image1` varchar(255) DEFAULT NULL,
  `sub_image2` varchar(255) DEFAULT NULL,
  `sub_image3` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_visible` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `event_date`, `description`, `main_image`, `sub_image1`, `sub_image2`, `sub_image3`, `created_at`, `is_visible`) VALUES
(9, 'Proud moments from the Certificate Ceremony for the NVQ Level 4 Software Developer 2022 Batch!', '2024-06-21', 'On May 17th, we honored the talented 2022 batch of NVQ Level 4 Software Developers at our Certificate Ceremony, showcasing their hard work and dedication. The event also featured a captivating Multimedia Film Festival, highlighting the creative talents of our Multimedia Designer students. We were privileged to have the Chairman of the Vocational and Training Authority grace the occasion with his presence.\r\nCongratulations to all our graduates and participants! Your achievements inspire us all. ?', 'evt_main_image_6b02b24fe988a6.84033318.jpg', 'evt_sub_image1_6b02b24fe9e026.26505316.jpg', 'evt_sub_image2_6b02b24fea2b20.19618877.jpg', 'evt_sub_image3_6b02b24fea7659.93883087.jpg', '2026-11-22 09:13:51', 1),
(10, 'Spectacular Vesak Lantern', '2026-06-01', 'A spectacular Vesak lantern, organized with the participation of all students—including those enrolled in the \'Software Developer 2026\' course—at the Baddegama National Vocational Training Institute.', 'evt_main_image_6b02b310aca6b7.23649293.jpg', 'evt_sub_image1_6b02b310ace445.98105671.jpg', 'evt_sub_image2_6b02b310ad0ca7.86970662.jpg', 'evt_sub_image3_6b02b310ad3143.83166299.jpg', '2026-11-22 09:17:04', 1),
(11, '? Field Visit Memories! ?', '2024-11-10', 'Our Software Developer students had an incredible experience visiting Sanmark Solutions Pvt Ltd, where they gained valuable insights into the software industry. \r\nA huge thank you to the entire Sanmark team for this opportunity, especially to Mr. Kosala Indrasiri, Managing Director, for sharing his industry knowledge and personal experiences that truly inspired our students. Special thanks as well to Ms. Kumudu Prasadika Gunasekara, HR and Admin Executive, and the entire management team for their warm welcome and support throughout the visit. \r\nThis experience has been a remarkable step forward in our students’ journey to becoming industry-ready! ??????', 'evt_main_image_6b02b46f7d3259.22213337.jpg', 'evt_sub_image1_6b02b46f7d9754.51652005.jpg', 'evt_sub_image2_6b02b46f7dd7c8.49329733.jpg', 'evt_sub_image3_6b02b46f7e0244.63796673.jpg', '2026-11-22 09:22:55', 1),
(12, 'IMPULSE \'23', '2023-01-17', 'IMPULSE \'23 was an annual event that brings together some of the biggest tech giants and innovative startups in the industry. The event was organized by the IT Association of NVTI Baddegama and took place on January 05th, 2023 at NVTI Baddegama.\r\nIn addition to the informative sessions, IMPULSE \'23 also featured an exhibition area where startups could showcase their products and services, and attendees discovered new technologies and companies featured keynote speeches, panel discussions, and interactive workshops, providing a unique opportunity for attendees to learn from the best and brightest in the tech industry.\r\nIn addition to the informative sessions, IMPULSE \'23 also featured an exhibition area where startups can showcase their products and services, and attendees discovered new technologies and companies.\r\nWhether you\'re a tech giant or a startup, IMPULSE \'23 was a must-attend event for anyone looking to stay ahead of the curve in the ever-evolving tech landscape.\r\n#nvti #nvtibaddegama #eventphotography\r\nAll images appearing with the sign of Studio Butterfly Wings Photography are the exclusive property of Studio Butterfly Wings Administration and are protected under International Copyright laws. The images may not be reproduced, copied, transmitted, or manipulated without legal permission. Use of any image as the basis for another photographic concept or illustration is a violation of International Copyright laws. All images are copyrighted © 2023 Studio Butterfly Wings Private Limited™', 'evt_main_image_6b02b60637d4c3.22425986.jpg', 'evt_sub_image1_6b02b6063804a7.63287176.jpg', 'evt_sub_image2_6b02b606381e04.90982386.jpg', 'evt_sub_image3_6b02b6063837c5.69916438.jpg', '2026-11-22 09:29:42', 1),
(13, 'NVTI Baddegama – Open Day 2026 | 1st December 2026', '2026-12-01', 'The National Vocational Training Institute (NVTI), Baddegama successfully conducted its Open Day Programme on 1st December 2026.The event provided an opportunity for visitors to explore the institute\'s vocational training programmes, student projects, practical learning activities, modern technology and career development opportunities.Students showcased their knowledge, skills and creativity through various demonstrations and project presentations, highlighting the importance of technical and vocational education.\r\nEvent: NVTI Baddegama Open Day 2026| Date: 1st December 2026\r\nVenue: National Vocational Training Institute, Baddegama, Sri Lanka', 'evt_main_image_6b0fc9893e6264.67178741.jpeg', 'evt_sub_image1_6b0fc9893eb251.98971907.jpeg', 'evt_sub_image2_6b0fc9893eeac3.69993555.jpeg', 'evt_sub_image3_6b0fc9893f2a01.62206776.jpeg', '2026-12-02 07:32:25', 1);

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `feedback` varchar(700) NOT NULL,
  `rating` int(11) NOT NULL,
  `approve` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_name`, `feedback`, `rating`, `approve`) VALUES
(11, 'K.H.S.Kawya', 'This corporate website is truly exceptional and sets a high standard for the industry. The design is clean, modern, and highly professional, which immediately reinforces the brand\'s credibilityðŸ‘â¤ï¸', 5, 1),
(12, 'Nimsara', 'NVTI Baddegama is one of the best training institutes, providing excellent technical and vocational education that helps students build a successful future.', 5, 1),
(13, 'M.V.P. Savindi', 'The accurate and methodical arrangement of all necessary information (such as courses and contact details) makes it very easy for users (especially students and parents) to find what they need. This truly represents a high standard for the industry', 5, 1),
(18, 'PL Darshana', 'The NVTI Baddegama website is very well-designed and informative. It clearly showcases all the available courses and the instituteâ€™s mission very easy to navigate!', 5, 1),
(19, 'Ranudaya', 'Impressive site simple, modern, and informative! Itâ€™s inspiring to see NVTI Baddegama promoting skill development through such a well-managed platform.', 5, 1),
(20, 'Sathsara', 'Great website! The course details and structure are well organized, and the overall design gives a positive impression of the institute.', 5, 1),
(21, 'D.G.P.Hasali Samindika', 'As a proud student of the Software Developer 2023 batch at NVTI Baddegama, Iâ€™m truly grateful for the incredible learning experience this institute has provided. The supportive Instructors, hands-on training, and modern facilities have helped me grow both technically and personally. NVTI Baddegama is not just a place to studyâ€”itâ€™s a place to build your future. Iâ€™m thankful to be part of such an inspiring environment!', 5, 1),
(23, 'Lochanee Parindya', 'Well done, VTA Baddegama team! Impressive work and an outstanding website. As a Software 2024 batch student, I truly admire the effort and creativity behind this.', 5, 1),
(26, 'S.M. Gunarathna', 'Great institute that provides quality training and supports students to develop skills and confidence for their future careers. This website looks great and is easy to use! Everythingâ€™s clear and well-organized. nice work!â€', 5, 1),
(27, 'Senrith Fernando', 'As a past student of the Software Developer 2021 Batch at VTA Baddegama, Iâ€™m truly grateful for the valuable knowledge and hands-on experience gained through this course. It has been an excellent foundation for my professional growth in the IT industry.', 5, 1),
(28, 'Dinuga Methnim', 'Iâ€™m studying the Software Developer course at VTA and Iâ€™m really grateful for this opportunity. The institute provides great support and practical learning experiences.\r\n\r\n\r\n\r\nðŸ’¬ Friendly & Positive:\r\n\r\n> Iâ€™m proud to be a Software Developer student at VTA! The trainers are very supportive, and Iâ€™ve learned so much. Really appreciate this amazing institute.\r\n\r\n\r\n\r\nðŸ… Professional & Appreciative:\r\n\r\n> As a student of the Software Developer course at VTA, I truly appreciate the quality of education and guidance provided here. Itâ€™s a great place to build a strong foundation for a tech career.', 5, 1),
(29, 'Chamudi', 'The software course was excellent! I gained valuable knowledge, and the instructors were great. I\'m thrilled with my progress, and I owe it all to Lakshman sir\'s guidance.', 5, 1),
(30, 'K.P.P Sewwandi', 'The software development course was an excellent learning experience combining practical knowledge with clear guidance.Our instructor\'s dedication,support and passion for teaching made every lesson inspiring.I trule grateful for his effort & commitment for our success.', 5, 1),
(31, 'W.D.Isuru Dilshan', 'I completed my Software Developer course at VTA, and Iâ€™m really grateful for the experience! The trainers were supportive, the lessons were practical, and the overall environment was encouraging. I learned so much that helped me in my career. Proud to be a former VTA student!', 5, 1),
(32, 'Sandun Darshana', 'I started the 2023 Software Developer batch knowing absolutely nothing about the web. Now? I\'m sitting here as a Full Stack Developer. That\'s how much this course changed things.\r\n\r\nLakshman Sir is honestly the best teacherâ€”he has a real gift for making all the hard stuff feel simple. Because of his teaching, everything finally clicked for me.\r\n\r\nIf you want a real start in tech, this is the course you need. Highly recommend!', 5, 1),
(33, 'K.G.N Amaraweera', 'I had a great learning experience at VTA Baddegama! The Software Development course was very practical and well-structured. The teachers were friendly, helpful, and always encouraged us to do our best. Highly recommended.', 5, 1),
(34, 'Jananga Vishwanath', 'The Software Developer course was excellent! I learned a lot, and Lakshman Sirâ€™s guidance was invaluable. I\'m really happy with my progress.', 5, 1),
(35, 'Mihiri Lakshani - 2024 batch', 'Successfully completed the Software Developer course at NVTI Baddegama in 2024. It was a great learning experience with both theory and practical exposure. Improved my skills in programming, web development, and project handling. Big thanks to the instructors *Mr.EAR Laskman* and my batchmates! Highly recommend this course for anyone interested in the IT field..', 5, 1),
(36, 'Dimuthu Pinsara', 'I studied the Software Developer course at NVTI Baddegama in 2022, and it was a great learning experience. The course gave me a strong foundation in programming and practical IT skills, which helped me start my career in the software industry.\r\n\r\nIâ€™m now working at a software company, and the knowledge and guidance I received from NVTI played a big role in my success. I really appreciate the support from the instructors and the hands-on training provided during the course.\r\n\r\nThank you, NVTI Baddegama, for helping me build my career in software development!', 5, 1),
(37, 'K.J.T.R. Yasasmin', 'The VTA Software Developer Level 4 course was an excellent experience that enhanced my programming and problem-solving skills. The practical sessions and supportive instructors helped me understand real-world software development concepts. I truly appreciate the guidance and hands-on training that prepared me for a professional career in software development.', 5, 1),
(38, 'Ravindu Shehan', 'As a former student of the Software Developer 2022 Batch at NVTI Baddegama, I am very thankful for the important knowledge, support, and practical experience I gained from this course. It gave me a solid base for my career and helped me develop the skills and confidence I needed to advance as a software developer.', 5, 1),
(39, 'Thisara Madhusanka', 'I was part of the 2023 Software Developer batch at NVTI Baddegama. My journey began with very little knowledge about software development, but this course completely transformed my career! The lessons were practical, the teachers were supportive, and the learning environment was amazing. Thanks to this program, Iâ€™m now working as a Senior Web Developer and UI/UX Designer. It was truly a wonderful experience that Iâ€™ll always be grateful for. Highly recommended!', 5, 1),
(40, 'W.P. Nimneth Thihansa', 'The VTA Software Developer Level 4 course was a highly valuable learning journey. It strengthened my technical knowledge and improved my ability to think critically when solving programming challenges. The combination of practical exercises and excellent instructor support made complex concepts easy to understand. Iâ€™m grateful for the experience, which has greatly boosted my confidence and readiness for a career in software development.', 5, 1),
(41, 'Chamika Karunarathna', 'I completed the Software Developer NVQ Level 4 course at NVTI Baddegama in 2022 as a member of the very first batch. This program played a significant role in shaping my career. The trainers provided strong guidance, practical knowledge, and continuous support throughout the course.\r\n\r\nThanks to the skills and experiences I gained during the program, I was able to secure a Software Engineer internship soon after completing my studies. Today, I am working as a Software Engineer in the industry, and I truly believe that this course was an excellent foundation for my professional journey.\r\n\r\nIf you are passionate about software development and looking for a place to begin your career, I highly ', 5, 1),
(42, 'H.B.Ishan Kalhara', 'As a current student in a Software Developer course, I would highly recommend this program to anyone passionate about technology and seeking a career in software development. It provides the essential, in-demand skills needed to quickly transition into the tech industry and build a strong professional foundation.', 5, 1),
(43, 'Anumal Shamika', 'I recently completed the Software Developer course and I highly recommend it. The course is well-structured, covers both fundamental and advanced topics, and provides hands-on projects that really help build practical skills. The instructors are knowledgeable and explain concepts clearly, making it easy to follow even for beginners. Overall, itâ€™s a great investment for anyone looking to start or advance their career in software development.', 5, 1),
(45, 'A.Nadeesh Nuwantha De Silva', 'I am currently enrolled in software Developer course .Itâ€™s been an incredible experience so far. A major highlight is that the course provides a great balance of strong theoretical knowledge and valuable practical exposure.  Iâ€™m already sharpening my skills in programming, web development, and project handling.\r\nâ€‹Massive thanks to the instructors, especially Mr. E.A.R. Laskman, and all my batchmates for the support.', 5, 1),
(46, 'S.Supun', 'As a 2025 student in the Software Developer course at VTA, I truly appreciate the supportive instructors and hands-on learning experience. The course provides essential, in-demand skills that help us prepare for real-world challenges and build a strong foundation for a career in software development', 5, 1),
(47, 'Sashini Ishara', 'I completed the Software Developer course at NVTI Baddegama in 2022. The skills I gained helped me build a strong IT foundation. Iâ€™m now working as a Associate QA Engineer, and NVTI played a key role in my career journey. Thank you, NVTI Baddegama.', 5, 1),
(48, 'Dilmi Nimsara', 'Iâ€™m pursuing the Software Developer Level 4 course in 2025. This program provides valuable knowledge and practical experience in programming, web development, and database management. Itâ€™s a very beneficial course that enhances my technical skills and prepares me for a successful career as a software developer.', 5, 1),
(49, 'K.H.S.Kawya Geethanjali-(Software Developer/2025 B', 'This is an amazing creation by the students from our course. This corporate website is not only visually stunning but its functionality is also at an exceptionally high standard.\r\n\r\nBy designing the site to be easy-to-use (user-friendly) and with a highly modern aesthetic, you all clearly demonstrate advanced software development skills. The special attention (attention to detail) given to every feature is truly commendable.\r\n\r\nWarmest congratulations to the team for this outstanding project! May your future be bright!ðŸ‘â¤ï¸', 5, 1),
(50, 'N.H Sasindu Sanjana', 'I followed the Software Developer course at NVTI Baddegama, and it was a highly valuable experience. The course provided a strong foundation in both theoretical programming concepts and practical development skills. It significantly enhanced my knowledge across desktop, web, and mobile application development, and gave me the confidence to build real-world projects.', 5, 1),
(51, 'M.Lochana Nimna', 'I am a current student in the Software Developer course at NVTI Baddegama, which is an extremely valuable experience. The curriculum has already successfully bridged the gap between theoretical programming concepts and essential practical development skills. I am continually enhancing my proficiency in desktop, web, and mobile application development, and I look forward to applying this growing confidence to successfully build real-world projects.', 5, 1),
(52, 'S.M.G.Rasara', 'Excellent institute for vocational training. The courses at NVTI Baddegama are practical and job-oriented, and the instructors are highly skilled and supportive. A great place to build a strong technical career.', 5, 1),
(55, 'J.A Sahashra janith damasara', 'As a 2025 student, the VTA Software Developer program is spot-on. We\'re getting vital, relevant skills through a great hands-on approach, and the supportive faculty makes all the difference. It\'s definitely building the foundation we need to tackle real industry challenges.', 5, 1),
(56, 'S.D.L.A Pramuditha', 'I\'m deeply grateful for the knowledge I gained during  NVQ Level 4 Software Developer course at Baddegama VTA in 2023. From web, desktop, and mobile app development to essential leadership skills, the experience was truly life-changing. Special I thanks to Mr E.A.R. Lakshman Sir for his remarkable guidance and dedication.', 5, 1),
(60, 'K. Nuwan Sameera De Silva', 'There was great interest in learning about software. It is the best place to get discipline and professional skills in the early stages of NVTI as well as the teachers who understand it well.', 5, 1),
(64, 'S. Anjaleena L5 Diploma in ICT (2025)', 'As an ICT Diploma holder from NVTI Baddegama , my learning journey was truly valuable. The course gave me strong practical knowledge & hands-on sessions and well-equipped labs helped me build real confidence in ICT skills.Especially Our instructors Mr.NIshantha Gamage,senior Instructor.Mrs.Himali Erangika are well experienced & dedicated with lots of humble.\r\nI’m grateful to NVTI for the quality training and supportive environment. It has prepared me well for the industry, and I feel proud to be a graduate of this institution. Highly recommended for anyone who wants to build a solid foundation in ICT!', 5, 1),
(65, 'Lakshitha Kaveen Diaz Pathinayake', 'As a student of the Software Developer NVQ Level 4 program at NVTI Baddegama, I am highly satisfied with the quality of education provided. The curriculum covers up-to-date technologies and logic development, which are highly relevant in today\'s tech industry. The faculty members are knowledgeable and always ready to help with practical assignments. This course has significantly boosted my confidence and technical skills. Thank you, NVTI Baddegama, for providing such a valuable learning platform!.', 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_name` varchar(255) DEFAULT 'img_vta',
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_name`, `image_path`, `created_at`) VALUES
(18, 'gg', '../uploads/gallery/690453724d357_1761891186.jpg', '2025-10-31 06:13:06'),
(19, 'A1', '../uploads/gallery/690453868c08b_1761891206.jpg', '2025-10-31 06:13:26'),
(20, 'a2', '../uploads/gallery/6904538fa01b2_1761891215.jpg', '2025-10-31 06:13:35'),
(21, 'a4', '../uploads/gallery/690453c5c4653_1761891269.jpg', '2025-10-31 06:14:29'),
(24, 'A7', '../uploads/gallery/69045d1ceeaac_1761893660.jpg', '2025-10-31 06:54:20'),
(31, 'Sd - IMG-20250413-WA0017.jpg', '../uploads/gallery/69082f7586863_1762144117.jpg', '2025-11-03 04:28:37'),
(32, 'WhatsApp Image 2025-11-03 at 10.38.50.jpeg', '../uploads/gallery/6908393749782_1762146615.jpeg', '2025-11-03 05:10:15'),
(33, 'WhatsApp Image 2025-11-03 at 10.38.49.jpeg', '../uploads/gallery/6908393749f45_1762146615.jpeg', '2025-11-03 05:10:15'),
(34, 'WhatsApp Image 2025-11-03 at 10.38.48.jpeg', '../uploads/gallery/690839374a4bf_1762146615.jpeg', '2025-11-03 05:10:15'),
(35, 'WhatsApp Image 2025-11-03 at 10.38.47.jpeg', '../uploads/gallery/690839374a9fd_1762146615.jpeg', '2025-11-03 05:10:15'),
(36, '469556659_553900000896995_7069274419042535499_n.jpg', '../uploads/gallery/690f78e8e6c6e_1762621672.jpg', '2025-11-08 17:07:52'),
(37, '469816625_553899987563663_1627141408981692558_n.jpg', '../uploads/gallery/690f78e8e74c4_1762621672.jpg', '2025-11-08 17:07:52'),
(38, '469816806_554540337499628_2098096700387981842_n.jpg', '../uploads/gallery/690f78e8e7b46_1762621672.jpg', '2025-11-08 17:07:52'),
(39, '469620792_554540367499625_3134032439839218066_n.jpg', '../uploads/gallery/690f78e8e7f36_1762621672.jpg', '2025-11-08 17:07:52'),
(40, '469821235_554540227499639_2606851890922808196_n.jpg', '../uploads/gallery/690f78e8e86c8_1762621672.jpg', '2025-11-08 17:07:52'),
(41, '469707009_554540237499638_2524202311119087217_n.jpg', '../uploads/gallery/690f78e8e8af1_1762621672.jpg', '2025-11-08 17:07:52'),
(42, '469907789_554540350832960_1090599667701338162_n.jpg', '../uploads/gallery/690f78e8e8ebe_1762621672.jpg', '2025-11-08 17:07:52'),
(43, '469815301_554540074166321_3165563831640618627_n.jpg', '../uploads/gallery/690f78e8e9226_1762621672.jpg', '2025-11-08 17:07:52'),
(44, '481274109_609834855303509_8910414614893499896_n.jpg', '../uploads/gallery/690f78e8e9561_1762621672.jpg', '2025-11-08 17:07:52'),
(45, '481217132_609834648636863_1180743980469878940_n.jpg', '../uploads/gallery/690f78e8f055c_1762621672.jpg', '2025-11-08 17:07:53'),
(46, '482085092_609834601970201_8283769695542208190_n.jpg', '../uploads/gallery/690f78e9043fe_1762621673.jpg', '2025-11-08 17:07:53'),
(47, '482005257_614552331498428_8048078219960231605_n.jpg', '../uploads/gallery/690f78e90f7da_1762621673.jpg', '2025-11-08 17:07:53'),
(48, '481103380_614552328165095_3552721194099011526_n.jpg', '../uploads/gallery/690f78e92d1b4_1762621673.jpg', '2025-11-08 17:07:53'),
(49, '481175961_614552421498419_4533614487611925054_n.jpg', '../uploads/gallery/690f78e94a6a3_1762621673.jpg', '2025-11-08 17:07:53'),
(50, '481461058_614552361498425_7895531362465657871_n.jpg', '../uploads/gallery/690f78e965c7d_1762621673.jpg', '2025-11-08 17:07:53'),
(51, '481234579_614552438165084_2540215151592804043_n.jpg', '../uploads/gallery/690f78e9830c7_1762621673.jpg', '2025-11-08 17:07:53'),
(52, '20260530_201019.jpg', '../uploads/gallery/6a1fd4cbe537b_1780470987.jpg', '2026-06-03 07:16:28'),
(53, '20260530_200910.jpg', '../uploads/gallery/6a1fd4cc4acfb_1780470988.jpg', '2026-06-03 07:16:28'),
(54, '20260530_200545.jpg', '../uploads/gallery/6a1fd4cca0b7e_1780470988.jpg', '2026-06-03 07:16:29'),
(55, '20260530_200055.jpg', '../uploads/gallery/6a1fd4cd06b9b_1780470989.jpg', '2026-06-03 07:16:29'),
(56, '20260530_195628.jpg', '../uploads/gallery/6a1fd5241378c_1780471076.jpg', '2026-06-03 07:17:56'),
(58, '20260530_195243.jpg', '../uploads/gallery/6a1fd524a2a26_1780471076.jpg', '2026-06-03 07:17:56'),
(59, '20260530_195240.jpg', '../uploads/gallery/6a1fd524e32de_1780471076.jpg', '2026-06-03 07:17:57'),
(60, '20260530_195237.jpg', '../uploads/gallery/6a1fd5253b1f3_1780471077.jpg', '2026-06-03 07:17:57'),
(61, 'WhatsApp Image 2026-05-30 at 20.21.0.jpeg', '../uploads/gallery/6a224d0d61c32_1780632845.jpeg', '2026-06-05 04:14:05'),
(62, 'WhatsApp Image 2026-05-30 at 20.21.20.jpeg', '../uploads/gallery/6a224d0d623e3_1780632845.jpeg', '2026-06-05 04:14:05'),
(63, 'WhatsApp Image 2026-05-30 at 21.16.41.jpeg', '../uploads/gallery/6a224d0d628bb_1780632845.jpeg', '2026-06-05 04:14:05'),
(64, 'WhatsApp Image 2026-05-30 at 21.31.54.jpeg', '../uploads/gallery/6a224d0d62d9b_1780632845.jpeg', '2026-06-05 04:14:05'),
(65, 'WhatsApp Image 2026-05-30 at 21.31.57.jpeg', '../uploads/gallery/6a224d0d697ba_1780632845.jpeg', '2026-06-05 04:14:05'),
(66, 'WhatsApp Image 2026-05-30 at 21.31.58.jpeg', '../uploads/gallery/6a224d0d9be8b_1780632845.jpeg', '2026-06-05 04:14:05'),
(67, 'WhatsApp Image 2026-06-01 at 20.58.22.jpeg', '../uploads/gallery/6a224e60368cc_1780633184.jpeg', '2026-06-05 04:19:44'),
(68, 'WhatsApp Image 2026-05-30 at 20.21.0.jpeg', '../uploads/gallery/6a224e837363b_1780633219.jpeg', '2026-06-05 04:20:19'),
(69, '20260530_195628.jpg', '../uploads/gallery/6a224efa13117_1780633338.jpg', '2026-06-05 04:22:18'),
(70, '20260530_195624.jpg', '../uploads/gallery/6a224efa14148_1780633338.jpg', '2026-06-05 04:22:18'),
(71, 'WhatsApp Image 2026-11-30 at 22.56.09.jpeg', '../uploads/gallery/6b0fc2c124f22_1796195009.jpeg', '2026-12-02 07:03:29'),
(72, 'WhatsApp Image 2026-12-01 at 12.57.54.jpeg', '../uploads/gallery/6b0fc6dea542b_1796196062.jpeg', '2026-12-02 07:21:02'),
(73, 'WhatsApp Image 2026-12-01 at 12.57.56.jpeg', '../uploads/gallery/6b0fc6dea5ad5_1796196062.jpeg', '2026-12-02 07:21:02'),
(74, 'WhatsApp Image 2026-12-01 at 12.58.45.jpeg', '../uploads/gallery/6b0fc6dea5ff4_1796196062.jpeg', '2026-12-02 07:21:02'),
(75, 'WhatsApp Image 2026-12-01 at 12.58.47.jpeg', '../uploads/gallery/6b0fc6dea6439_1796196062.jpeg', '2026-12-02 07:21:02'),
(76, 'WhatsApp Image 2026-12-01 at 12.58.48.jpeg', '../uploads/gallery/6b0fc6dea68e9_1796196062.jpeg', '2026-12-02 07:21:02'),
(77, 'WhatsApp Image 2026-12-01 at 12.58.49.jpeg', '../uploads/gallery/6b0fc71534022_1796196117.jpeg', '2026-12-02 07:21:57'),
(78, 'WhatsApp Image 2026-12-01 at 12.58.51.jpeg', '../uploads/gallery/6b0fc715346a9_1796196117.jpeg', '2026-12-02 07:21:57'),
(79, 'WhatsApp Image 2026-12-01 at 12.58.53.jpeg', '../uploads/gallery/6b0fc71534bf7_1796196117.jpeg', '2026-12-02 07:21:57'),
(80, 'WhatsApp Image 2026-12-01 at 12.58.55.jpeg', '../uploads/gallery/6b0fc71535050_1796196117.jpeg', '2026-12-02 07:21:57'),
(81, 'WhatsApp Image 2026-12-01 at 12.58.56.jpeg', '../uploads/gallery/6b0fc71535542_1796196117.jpeg', '2026-12-02 07:21:57'),
(82, 'WhatsApp Image 2026-12-01 at 12.58.512.jpeg', '../uploads/gallery/6b0fc71535a48_1796196117.jpeg', '2026-12-02 07:21:57'),
(83, 'WhatsApp Image 2026-12-01 at 12.58.532.jpeg', '../uploads/gallery/6b0fc71535f00_1796196117.jpeg', '2026-12-02 07:21:57'),
(84, 'WhatsApp Image 2026-12-01 at 13.10.37.jpeg', '../uploads/gallery/6b0fc715363e9_1796196117.jpeg', '2026-12-02 07:21:57'),
(85, 'WhatsApp Image 2026-12-01 at 13.12.14.jpeg', '../uploads/gallery/6b0fc7153697a_1796196117.jpeg', '2026-12-02 07:21:57'),
(86, 'WhatsApp Image 2026-12-01 at 13.12.15.jpeg', '../uploads/gallery/6b0fc7156bf20_1796196117.jpeg', '2026-12-02 07:21:57'),
(87, 'WhatsApp Image 2026-12-01 at 13.12.17.jpeg', '../uploads/gallery/6b0fc715776f1_1796196117.jpeg', '2026-12-02 07:21:57'),
(88, 'WhatsApp Image 2026-12-01 at 13.21.19.jpeg', '../uploads/gallery/6b0fc735d4292_1796196149.jpeg', '2026-12-02 07:22:29'),
(89, 'WhatsApp Image 2026-12-01 at 13.22.34.jpeg', '../uploads/gallery/6b0fc735d4b4a_1796196149.jpeg', '2026-12-02 07:22:29'),
(90, 'WhatsApp Image 2026-12-01 at 13.22.35.jpeg', '../uploads/gallery/6b0fc735de264_1796196149.jpeg', '2026-12-02 07:22:29'),
(91, 'WhatsApp Image 2026-12-01 at 13.22.36.jpeg', '../uploads/gallery/6b0fc735e6401_1796196149.jpeg', '2026-12-02 07:22:29'),
(92, 'WhatsApp Image 2026-12-01 at 13.38.54.jpeg', '../uploads/gallery/6b0fc735ed93a_1796196149.jpeg', '2026-12-02 07:22:30'),
(93, 'WhatsApp Image 2026-12-01 at 14.26.29.jpeg', '../uploads/gallery/6b0fc73602f86_1796196150.jpeg', '2026-12-02 07:22:30'),
(94, 'WhatsApp Image 2026-12-01 at 14.26.33.jpeg', '../uploads/gallery/6b0fc7360c0be_1796196150.jpeg', '2026-12-02 07:22:30'),
(95, 'WhatsApp Image 2026-12-01 at 14.27.51.jpeg', '../uploads/gallery/6b0fc73617bc1_1796196150.jpeg', '2026-12-02 07:22:30'),
(96, 'WhatsApp Image 2026-12-01 at 14.27.52.jpeg', '../uploads/gallery/6b0fc73621837_1796196150.jpeg', '2026-12-02 07:22:30'),
(97, 'WhatsApp Image 2026-12-01 at 14.27.53.jpeg', '../uploads/gallery/6b0fc7362a466_1796196150.jpeg', '2026-12-02 07:22:30'),
(98, 'WhatsApp Image 2026-12-01 at 14.27.55.jpeg', '../uploads/gallery/6b0fc73631a29_1796196150.jpeg', '2026-12-02 07:22:30'),
(99, 'WhatsApp Image 2026-12-01 at 15.13.02.jpeg', '../uploads/gallery/6b0fc73673bd9_1796196150.jpeg', '2026-12-02 07:22:30'),
(100, 'WhatsApp Image 2026-12-01 at 15.13.04.jpeg', '../uploads/gallery/6b0fc73683303_1796196150.jpeg', '2026-12-02 07:22:30'),
(101, 'WhatsApp Image 2026-12-01 at 15.13.05.jpeg', '../uploads/gallery/6b0fc7369290b_1796196150.jpeg', '2026-12-02 07:22:30'),
(102, 'WhatsApp Image 2026-12-01 at 15.13.08.jpeg', '../uploads/gallery/6b0fc736a4644_1796196150.jpeg', '2026-12-02 07:22:30'),
(103, 'WhatsApp Image 2026-12-01 at 15.13.082.jpeg', '../uploads/gallery/6b0fc736b2c9a_1796196150.jpeg', '2026-12-02 07:22:30'),
(104, 'WhatsApp Image 2026-12-01 at 12.58.45.jpeg', '../uploads/gallery/6b0fc82507658_1796196389.jpeg', '2026-12-02 07:26:29'),
(105, 'WhatsApp Image 2026-12-01 at 12.58.47.jpeg', '../uploads/gallery/6b0fc82507e80_1796196389.jpeg', '2026-12-02 07:26:29'),
(106, 'WhatsApp Image 2026-12-01 at 12.58.48.jpeg', '../uploads/gallery/6b0fc8250846f_1796196389.jpeg', '2026-12-02 07:26:29'),
(107, 'WhatsApp Image 2026-12-01 at 12.58.49.jpeg', '../uploads/gallery/6b0fc82508a44_1796196389.jpeg', '2026-12-02 07:26:29'),
(108, 'WhatsApp Image 2026-12-01 at 12.58.53.jpeg', '../uploads/gallery/6b0fc82508fdc_1796196389.jpeg', '2026-12-02 07:26:29');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_courses`
--

CREATE TABLE `instructor_courses` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(20) NOT NULL,
  `course_no` varchar(12) NOT NULL,
  `assigned_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor_courses`
--

INSERT INTO `instructor_courses` (`id`, `staff_id`, `course_no`, `assigned_date`, `status`) VALUES
(1, 'NVTI-2025-2827', 'K72S014.0', '2026-08-24 07:31:27', 'active'),
(2, 'NVTI-2025-8620', 'E40S001.6', '2025-11-12 05:44:42', 'active'),
(3, 'NVTI-2025-5953', 'K72S015.0', '2025-11-12 05:44:42', 'active'),
(4, 'NVTI-2025-5615', 'E40S002.3', '2026-08-24 05:40:55', 'active'),
(5, 'NVTI-2025-6401', 'K72S004.2', '2025-11-12 05:44:42', 'active'),
(6, 'NVTI-2025-2245', 'K72S004.2', '2026-08-31 15:38:54', 'active'),
(7, 'NVTI-2025-9238', 'K72S012.0', '2025-11-12 05:44:42', 'active'),
(8, 'NVTI-2025-7147', 'F45T002.1', '2025-11-12 05:44:42', 'inactive'),
(9, 'NVTI-2025-5642', 'K72T001.2', '2025-11-12 05:44:42', 'inactive'),
(10, 'NVTI-2025-6379', 'K72T001.2', '2025-11-12 05:44:42', 'active'),
(11, 'NVTI-2025-8418', 'H55S005.1', '2025-11-12 05:44:42', 'active'),
(12, 'NVTI-2025-6221', 'E41S001.5', '2025-11-12 05:44:42', 'active'),
(13, 'NVTI-2025-8934', 'M80S001.3', '2025-11-12 05:44:42', 'inactive'),
(14, 'NVTI-2025-8424', 'H55S010.2', '2025-11-12 05:44:42', 'active'),
(15, 'NVTI-2025-6427', 'H55S010.2', '2026-08-23 07:35:31', 'active'),
(16, 'NVTI-2025-4222', 'N85S024.0', '2026-08-24 17:13:36', 'active'),
(17, 'NVTI-2025-1223', 'E40S003.2', '2025-11-12 05:44:42', 'active'),
(18, 'NVTI-2025-8142', 'F45S003.4', '2025-11-12 05:44:42', 'active'),
(19, 'NVTI-2025-2488', 'D15S002.2', '2025-11-12 05:44:42', 'active'),
(20, 'NVTI-2025-8613', 'D15S002.2', '2025-11-12 05:44:42', 'active'),
(41, 'NVTI-2025-2827', 'K72S004.2(P)', '2026-08-24 07:31:27', 'active'),
(46, 'NVTI-2025-7147', 'F45S007.2', '2025-11-13 10:33:33', 'inactive'),
(47, 'NVTI-2025-6401', 'K72S004.2(P)', '2025-11-13 10:34:24', 'active'),
(48, 'NVTI-2025-2245', 'K72S004.2(P)', '2026-08-31 15:38:54', 'active'),
(49, 'NVTI-2025-8418', 'H55S043.0', '2025-11-21 09:08:16', 'active'),
(50, 'NVTI-2026-1815', 'M80S001.3', '2026-03-05 04:38:14', 'active'),
(51, 'NVTI-2026-5264', 'F45T002.1', '2026-05-13 05:43:32', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `instructor_labs`
--

CREATE TABLE `instructor_labs` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(20) NOT NULL,
  `lab_id` int(11) NOT NULL,
  `course_no` varchar(12) NOT NULL,
  `assigned_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor_labs`
--

INSERT INTO `instructor_labs` (`id`, `staff_id`, `lab_id`, `course_no`, `assigned_date`, `status`) VALUES
(1, 'NVTI-2025-6401', 2, 'K72S004.2', '2026-08-23 09:49:03', 'active'),
(2, 'NVTI-2025-2245', 15, 'K72S004.2', '2026-08-23 09:49:21', 'active'),
(3, 'NVTI-2025-5615', 18, 'E40S002.3', '2026-08-24 05:41:25', 'active'),
(4, 'NVTI-2025-2827', 1, 'K72S014.0', '2026-08-24 17:07:04', 'active'),
(5, 'NVTI-2025-4222', 19, 'N85S024.0', '2026-08-24 17:15:03', 'active'),
(6, 'NVTI-2025-2488', 21, 'D15S002.2', '2026-08-25 17:13:07', 'active'),
(7, 'NVTI-2026-5264', 20, 'F45T002.1', '2026-08-25 17:15:45', 'active'),
(8, 'NVTI-2025-6379', 26, 'K72T001.2', '2026-08-25 17:18:41', 'active'),
(9, 'NVTI-2025-5953', 3, 'K72S015.0', '2026-08-25 17:19:14', 'active'),
(10, 'NVTI-2025-8620', 27, 'E40S001.6', '2026-08-25 17:25:05', 'active'),
(11, 'NVTI-2025-2827', 13, 'K72S014.0', '2026-08-25 17:38:19', 'active'),
(12, 'NVTI-2026-1815', 14, 'M80S001.3', '2026-08-26 18:33:37', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `labs`
--

CREATE TABLE `labs` (
  `id` int(11) NOT NULL,
  `lab_code` varchar(20) NOT NULL,
  `lab_name` varchar(100) NOT NULL,
  `course_no` varchar(12) DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `labs`
--

INSERT INTO `labs` (`id`, `lab_code`, `lab_name`, `course_no`, `location`, `description`, `status`, `created_at`) VALUES
(1, 'SD', 'Software Developer Lab', 'K72S014.0', 'NVTI Baddegama', NULL, 'Active', '2026-08-17 07:01:20'),
(2, 'ICT', 'ICT Lab', 'K72S004.2', 'NVTI Baddegama', NULL, 'Active', '2026-08-17 07:01:20'),
(3, 'HN', 'Hardware & Networking Lab', 'K72S015.0', 'NVTI Baddegama', NULL, 'Active', '2026-08-17 07:01:20'),
(4, 'MM', 'Multimedia Lab', 'K72S012.0', 'NVTI Baddegama', NULL, 'Active', '2026-08-17 07:01:20'),
(13, 'SM', 'Smart Class', NULL, 'NVTI Baddegama', '', 'Active', '2026-08-18 14:23:38'),
(14, 'PRE', 'Pre schools', 'M80S001.3', 'NVTI Baddegama', '', 'Active', '2026-08-23 08:59:43'),
(15, 'ICT2', 'Ict lab Gothtuwa', NULL, 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-23 09:41:36'),
(17, 'MD', 'Multimedia', 'K72S012.0', 'NVTI Baddegama', '', 'Active', '2026-08-24 05:39:18'),
(18, 'EAM', 'Electronic', 'E40S002.3', 'NVTI Baddegama', '', 'Active', '2026-08-24 05:40:46'),
(19, 'CC', 'Child Care Giver', 'N85S024.0', 'NVTI Baddegama', '', 'Active', '2026-08-24 17:14:32'),
(20, 'QS', 'Quantity Surveying LAB', 'F45T002.1', 'NVTI Baddegama', '', 'Active', '2026-08-25 16:39:27'),
(21, 'BK', 'Professional Baker LAB', 'D15S002.2', 'NVTI Baddegama', '', 'Active', '2026-08-25 16:41:02'),
(22, 'AL', 'Aluminium Fabricator LAB', 'F45S003.4', 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-25 16:42:20'),
(23, 'MCT', 'Motorcycle Three Wheeler Technician LAB', 'G50S006.4', 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-25 16:43:40'),
(24, 'CK', 'Professional Cookery LAB', 'H55S010.2', 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-25 16:44:51'),
(25, 'FB', 'Food and Beverage LAB', 'H55S005.1', 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-25 16:45:39'),
(26, 'DICT', 'Diplama in ICT5 LAB', 'K72T001.2', 'NVTI Baddegama', '', 'Active', '2026-08-25 17:07:14'),
(27, 'EL', 'Electrician LAB', 'E40S001.6', 'NVTI Baddegama(Gothatuwa)', '', 'Active', '2026-08-25 17:24:24');

-- --------------------------------------------------------

--
-- Table structure for table `mail_settings`
--

CREATE TABLE `mail_settings` (
  `id` int(11) NOT NULL,
  `send_mail` varchar(255) DEFAULT NULL,
  `cc_mail` varchar(255) DEFAULT NULL,
  `bcc_mail` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mail_settings`
--

INSERT INTO `mail_settings` (`id`, `send_mail`, `cc_mail`, `bcc_mail`) VALUES
(1, 'nvtibaddegama@vtasl.gov.lk', 'baddegamanvti@gmail.com', 'earlakshmanvta@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `module_name` varchar(150) NOT NULL,
  `module_description` text DEFAULT NULL,
  `order_no` varchar(20) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `course_id`, `module_name`, `module_description`, `order_no`, `created_at`, `updated_at`) VALUES
(1, 7, '	Identify user requirements for software solution', NULL, 'K72T001U01', '2025-10-31 09:44:12', '2025-10-31 09:44:12'),
(2, 7, 'Analyze requirements and design functionality of software solution	', NULL, 'K72T001U02', '2025-10-31 09:44:55', '2025-10-31 09:44:55'),
(3, 7, 'Implement database management system	', NULL, 'K72T001U03', '2025-10-31 09:45:17', '2025-10-31 09:45:17'),
(4, 7, 'Develop and test software	', NULL, 'K72T001U04', '2025-10-31 09:45:40', '2025-10-31 09:45:40'),
(5, 7, 'Create design for print media	', NULL, 'K72T001U05', '2025-10-31 09:45:57', '2025-10-31 09:45:57'),
(6, 7, 'Design and develop multimedia	', NULL, 'K72T001U06', '2025-10-31 09:46:24', '2025-10-31 09:46:24'),
(7, 7, 'Design, develop and host websites', NULL, 'K72T001U07', '2025-10-31 09:46:50', '2025-10-31 09:48:27'),
(8, 7, '	Manage computer networks with security measures and cloud environments', NULL, 'K72T001U08', '2025-10-31 09:48:08', '2025-10-31 09:48:08'),
(9, 7, 'Design and develop mobile app	', NULL, 'K72T001U09', '2025-10-31 09:49:27', '2025-10-31 09:49:27'),
(10, 7, 'Manage workplace information	', NULL, 'EMPU01', '2025-10-31 09:50:11', '2025-10-31 09:50:11'),
(11, 7, 'Manage workplace communication	', NULL, 'EMPU02', '2025-10-31 09:50:51', '2025-10-31 09:50:51'),
(12, 7, 'Plan work to be performed in the workplace	', NULL, 'EMPU03', '2025-10-31 09:51:10', '2025-10-31 09:51:10'),
(13, 8, 'Prepare Bill of Quantities for single/two storey buildings	', NULL, 'F45T002U01', '2025-10-31 10:04:33', '2025-10-31 10:04:33'),
(14, 8, 'Price Bill of Quantities for single/two storey buildings	', NULL, 'F45T002U02', '2025-10-31 10:04:54', '2025-10-31 10:04:54'),
(15, 8, 'Assist to select procurement methods	', NULL, 'F45T002U03', '2025-10-31 10:05:10', '2025-10-31 10:05:10'),
(16, 8, 'Prepare bidding documents	', NULL, 'F45T002U04', '2025-10-31 10:05:47', '2025-10-31 10:05:47'),
(17, 8, 'Prepare bids submittals on behalf of contractors	', NULL, 'F45T002U05', '2025-10-31 10:06:15', '2025-10-31 10:06:15'),
(18, 8, 'Select contractor through bidding procedure	', NULL, 'F45T002U06', '2025-10-31 10:06:35', '2025-10-31 10:06:35'),
(19, 8, 'Prepare preliminary project cost estimates	', NULL, 'F45T002U07', '2025-10-31 10:06:53', '2025-10-31 10:06:53'),
(20, 8, 'Manage project cost	', NULL, 'F45T002U08', '2025-10-31 10:07:20', '2025-10-31 10:07:20'),
(21, 8, 'Manage workplace information	', NULL, 'EMPU01	', '2025-10-31 10:07:39', '2025-10-31 10:07:39'),
(22, 8, 'Manage workplace communication	', NULL, 'EMPU02', '2025-10-31 10:08:29', '2025-10-31 10:08:29'),
(23, 8, 'Plan work to be performed in the workplace	', NULL, 'EMPU03', '2025-10-31 10:08:58', '2025-10-31 10:08:58'),
(24, 9, 'Practice workplace communication and interpersonal relations	', NULL, 'E40S002BU1', '2025-10-31 10:14:48', '2025-10-31 10:14:48'),
(25, 9, 'Apply occupational literacy and numeracy	', NULL, 'E40S002BU2', '2025-10-31 10:15:11', '2025-10-31 10:15:11'),
(26, 9, 'Work in teams	', NULL, 'E40S002BU3', '2025-10-31 10:15:28', '2025-10-31 10:15:28'),
(27, 9, 'Practice occupational health and safety measures	', NULL, 'E40S002BU4', '2025-10-31 10:15:45', '2025-10-31 10:15:45'),
(28, 9, 'Carry out preliminary inspection of electrical appliances	', NULL, 'E40S002U01', '2025-10-31 10:16:06', '2025-10-31 10:16:06'),
(29, 9, 'Prepare estimate for servicing /repairing of electrical appliances	', NULL, 'E40S002U02', '2025-10-31 10:16:48', '2025-10-31 10:16:48'),
(30, 9, 'Service / repair heating elements and accessories of electrical appliances	', NULL, 'E40S002U03', '2025-10-31 10:17:06', '2025-10-31 10:17:06'),
(31, 9, 'Service / repair rotating electrical appliances	', NULL, 'E40S002U04', '2025-10-31 10:17:23', '2025-10-31 10:17:23'),
(32, 9, 'Service/ repair of electrical appliances with electronic control systems	', NULL, 'E40S002U05', '2025-10-31 10:17:41', '2025-10-31 10:17:41'),
(33, 10, 'Develop graphics for print media	', NULL, 'K72S012U01', '2025-10-31 10:22:25', '2025-10-31 10:22:25'),
(34, 10, 'Develop graphics for visual media	', NULL, 'K72S012U02', '2025-10-31 10:22:51', '2025-10-31 10:22:51'),
(35, 10, 'Produce audio/video content	', NULL, 'K72S012U03', '2025-10-31 10:23:09', '2025-10-31 10:23:09'),
(36, 10, 'Develop 2D/3D digital content	', NULL, 'K72S012U04', '2025-10-31 10:23:27', '2025-10-31 10:23:27'),
(37, 10, 'Develop game	', NULL, 'K72S012U05', '2025-10-31 10:23:46', '2025-10-31 10:23:46'),
(38, 10, 'Carryout workplace communication	', NULL, 'K72S012U06', '2025-10-31 10:24:04', '2025-10-31 10:24:04'),
(39, 10, 'Apply occupational literacy and numeracy	', NULL, 'K72S012U07', '2025-10-31 10:24:19', '2025-10-31 10:24:19'),
(40, 10, 'Work in teams	', NULL, 'K72S012U08', '2025-10-31 10:24:34', '2025-10-31 10:24:34'),
(41, 10, 'Practice occupational health and safety measures	', NULL, 'K72S012U09', '2025-10-31 10:24:54', '2025-10-31 10:24:54'),
(42, 10, 'Career skills 2	', NULL, 'K72S012U10', '2025-10-31 10:25:13', '2025-10-31 10:25:13'),
(43, 1, 'Gather application development requirements	', NULL, 'K72S014U01', '2025-10-31 10:30:51', '2025-10-31 21:35:39'),
(44, 1, 'Develop desktop applications	', NULL, 'K72S014U02', '2025-10-31 10:31:13', '2025-10-31 21:35:39'),
(45, 1, 'Develop web applications	', NULL, 'K72S014U03', '2025-10-31 10:31:30', '2025-10-31 21:35:39'),
(46, 1, 'Develop mobile applications	', NULL, 'K72S014U04', '2025-10-31 10:31:45', '2025-10-31 21:35:39'),
(47, 1, 'Practice workplace communication and interpersonal relations	', NULL, 'K72S014U05', '2025-10-31 10:32:01', '2025-10-31 21:35:39'),
(48, 1, 'Apply occupational literacy and numeracy	', NULL, 'K72S014U06', '2025-10-31 10:32:20', '2025-10-31 21:35:39'),
(49, 1, 'Work in teams	', NULL, 'K72S014U07', '2025-10-31 10:32:43', '2025-10-31 21:35:39'),
(50, 1, 'Practice occupational health and safety procedures in a workplace	', NULL, 'K72S014U08', '2025-10-31 10:33:25', '2025-10-31 21:35:39'),
(51, 1, 'Career skills 2	', NULL, 'K72S014U09', '2025-10-31 10:33:42', '2025-10-31 21:35:39'),
(52, 12, 'Practice workplace communication and interpersonal relations	', NULL, 'E40S001BU1', '2025-10-31 10:37:27', '2025-10-31 10:37:27'),
(53, 12, 'Apply occupational literacy and numeracy	', NULL, 'E40S001BU2', '2025-10-31 10:37:47', '2025-10-31 10:37:47'),
(54, 12, 'Work in teams	', NULL, 'E40S001BU3', '2025-10-31 10:38:11', '2025-10-31 10:38:11'),
(55, 12, 'Practice occupational health and safety procedures in a workplace	', NULL, 'E40S001BU4', '2025-10-31 10:38:34', '2025-10-31 10:38:34'),
(56, 12, 'Prepare estimates for electrical installations	', NULL, 'E40S001U01', '2025-10-31 10:38:52', '2025-10-31 10:38:52'),
(57, 12, 'Carry out electrical installations in buildings	', NULL, 'E40S001U02', '2025-10-31 10:39:55', '2025-10-31 10:39:55'),
(58, 12, 'Carry out industrial / commercial electrical installations	', NULL, 'E40S001U03', '2025-10-31 10:40:15', '2025-10-31 10:40:15'),
(59, 12, 'Carry out commissioning, decommissioning and maintaining of industrial electrical installations	', NULL, 'E40S001U04', '2025-10-31 10:41:27', '2025-10-31 10:41:27'),
(60, 12, 'Maintain electric motors, generators and Low Voltage (LV) transformers	', NULL, 'E40S001U05', '2025-10-31 10:41:46', '2025-10-31 10:41:46'),
(61, 12, 'Install and maintain electrical control and protective switchgear systems	', NULL, 'E40S001U06', '2025-10-31 10:42:04', '2025-10-31 10:42:04'),
(62, 12, 'Perform installation and maintenance of Programmable Logic Control (PLC) systems	', NULL, 'E40S001U07', '2025-10-31 10:42:28', '2025-10-31 10:42:28'),
(63, 12, 'Prepare estimate for Internet of Things (IoT)/Smart automation requirements	', NULL, 'E40S001U08', '2025-10-31 10:42:57', '2025-10-31 10:42:57'),
(64, 12, 'Install and maintain Internet of Things (IoT) based/ Smart devices	', NULL, 'E40S001U09', '2025-10-31 10:43:16', '2025-10-31 10:43:16'),
(65, 13, 'Assemble computer components and install software	', NULL, 'K72S015U01', '2025-10-31 10:47:56', '2025-10-31 10:47:56'),
(66, 13, 'Perform IT help desk process	', NULL, 'K72S015U03', '2025-10-31 10:48:15', '2025-10-31 10:48:15'),
(67, 13, 'Perform the basic configuration on Small Office Home Office (SOHO) network	', NULL, 'K72S015U03', '2025-10-31 10:48:35', '2025-10-31 10:48:35'),
(68, 13, 'Apply IT infrastructure security	', NULL, 'K72S015U04', '2025-10-31 10:48:50', '2025-10-31 10:48:50'),
(69, 13, 'Troubleshoot of hardware, software and network	', NULL, 'K72S015U05', '2025-10-31 10:49:04', '2025-10-31 10:49:04'),
(70, 13, 'Perform backup/restore tasks and identify disaster recovery strategies	', NULL, 'K72S015U06', '2025-10-31 10:49:19', '2025-10-31 10:49:19'),
(71, 13, 'Practice workplace communication and interpersonal relations	', NULL, 'K72S015U07', '2025-10-31 10:49:34', '2025-10-31 10:49:34'),
(72, 13, 'Apply occupational literacy and numeracy	', NULL, 'K72S015U08', '2025-10-31 10:49:49', '2025-10-31 10:49:49'),
(73, 13, 'Work in teams	', NULL, 'K72S015U09', '2025-10-31 10:50:09', '2025-10-31 10:50:09'),
(74, 13, 'Practice occupational health and safety procedures in an workplace	', NULL, 'K72S015U10', '2025-10-31 10:50:25', '2025-10-31 10:50:25'),
(75, 13, 'Career skills 2	', NULL, 'K72S015U11', '2025-10-31 10:50:39', '2025-10-31 10:50:39'),
(76, 14, 'Demonstrate ability to work in teams	', NULL, 'M80S001BU1', '2025-10-31 11:00:57', '2025-10-31 11:00:57'),
(77, 14, 'Adopt occupational health and safety procedures in the ECCD Centre	', NULL, 'M80S001BU2', '2025-10-31 11:01:12', '2025-10-31 11:01:12'),
(78, 14, 'Plan learning-teaching activities	', NULL, 'M80S001U01', '2025-10-31 11:01:28', '2025-10-31 11:01:28'),
(79, 14, 'Prepare to organize and implement learning-teaching activities	', NULL, 'M80S001U02', '2025-10-31 11:01:48', '2025-10-31 11:01:48'),
(80, 14, 'Create an appropriate learning-teaching environment	', NULL, 'M80S001U03', '2025-10-31 11:03:23', '2025-10-31 11:03:23'),
(81, 14, 'Retain security and safety of children	', NULL, 'M80S001U04', '2025-10-31 11:03:40', '2025-10-31 11:03:40'),
(82, 14, 'Facilitate the development of language and early literacy skills of children	', NULL, 'M80S001U05', '2025-10-31 11:03:59', '2025-10-31 11:03:59'),
(83, 14, 'Facilitate the development of cognitive skills of children	', NULL, 'M80S001U06', '2025-10-31 11:20:28', '2025-10-31 11:20:28'),
(84, 14, 'Facilitate the development of emotional and social skills of children	', NULL, 'M80S001U07', '2025-10-31 11:21:11', '2025-10-31 11:21:11'),
(85, 14, 'Facilitate the development of health and physical skills of children	', NULL, 'M80S001U08', '2025-10-31 11:21:29', '2025-10-31 11:21:29'),
(86, 14, 'Facilitate the development of aesthetic skills of children	', NULL, 'M80S001U09', '2025-10-31 11:21:47', '2025-10-31 11:21:47'),
(87, 14, 'Care for children\'s health and nutrition	', NULL, 'M80S001U10', '2025-10-31 11:22:03', '2025-10-31 11:22:03'),
(88, 14, 'Attend to children with special needs	', NULL, 'M80S001U11', '2025-10-31 11:22:25', '2025-10-31 11:22:25'),
(89, 14, 'Carryout continuous professional development	', NULL, 'M80S001U12', '2025-10-31 11:22:49', '2025-10-31 11:22:49'),
(90, 15, 'Practice workplace communication and interpersonal relations	', NULL, 'E41S001BU1', '2025-10-31 11:26:47', '2025-10-31 11:26:47'),
(91, 15, 'Apply occupational literacy and numeracy	', NULL, 'E41S001BU2', '2025-10-31 11:27:04', '2025-10-31 11:27:04'),
(92, 15, 'Work in teams	', NULL, 'E41S001BU3', '2025-10-31 11:27:23', '2025-10-31 11:27:23'),
(93, 15, 'Practice occupational health and safety procedures in a workplace	', NULL, 'E41S001BU4', '2025-10-31 11:27:39', '2025-10-31 11:27:39'),
(94, 15, 'Prepare for plumbing installation and maintenance	', NULL, 'E41S001U01', '2025-10-31 11:27:55', '2025-10-31 11:27:55'),
(95, 15, 'Install cold water supply pipelines	', NULL, 'E41S001U02', '2025-10-31 11:28:09', '2025-10-31 11:28:09'),
(96, 15, 'Install hot water supply pipelines	', NULL, 'E41S001U03', '2025-10-31 11:28:25', '2025-10-31 11:28:25'),
(97, 15, 'Install sanitary fixtures and accessories	', NULL, 'E41S001U04', '2025-10-31 11:28:40', '2025-10-31 11:28:40'),
(98, 15, 'Install advanced sanitary fixtures and accessories	', NULL, 'E41S001U05', '2025-10-31 11:28:57', '2025-10-31 11:28:57'),
(99, 15, 'Install Sewerage, Wastewater, Vent (SWV) and storm water systems	', NULL, 'E41S001U06', '2025-10-31 11:29:17', '2025-10-31 11:29:17'),
(100, 15, 'Install metal pipes and fittings for hot and cold-water applications	', NULL, 'E41S001U07', '2025-10-31 11:29:31', '2025-10-31 11:29:31'),
(101, 15, 'Install pumps	', NULL, 'E41S001U08', '2025-10-31 11:29:49', '2025-10-31 11:29:49'),
(102, 15, 'Repair and maintain plumbing system	', NULL, 'E41S001U09', '2025-10-31 11:30:03', '2025-10-31 11:30:03'),
(103, 15, 'Prepare estimates for plumbing installations	', NULL, 'E41S001U10', '2025-10-31 11:30:17', '2025-10-31 11:30:17'),
(104, 16, 'Practice workplace communication and interpersonal relations	', NULL, 'H55S010BU1', '2025-10-31 11:33:35', '2025-10-31 11:33:35'),
(105, 16, 'Apply occupational literacy and numeracy	', NULL, 'H55S010BU2', '2025-10-31 11:33:57', '2025-10-31 11:33:57'),
(106, 16, 'Work in teams	', NULL, 'H55S010BU3', '2025-10-31 11:34:11', '2025-10-31 11:34:11'),
(107, 16, 'Practice occupational health and safety measures	', NULL, 'H55S010BU4', '2025-10-31 11:34:26', '2025-10-31 11:34:26'),
(108, 16, 'Prepare Mise-en Place	', NULL, 'H55S010U01', '2025-10-31 11:34:40', '2025-10-31 11:34:40'),
(109, 16, 'Prepare basic foods and beverages	', NULL, 'H55S010U02', '2025-10-31 11:34:55', '2025-10-31 11:34:55'),
(110, 16, 'Prepare beverages	', NULL, 'H55S010U03', '2025-10-31 11:35:13', '2025-10-31 11:35:13'),
(111, 16, 'Prepare sandwiches, salads, and appetizers	', NULL, 'H55S010U04', '2025-10-31 11:35:28', '2025-10-31 11:35:28'),
(112, 16, 'Prepare stocks, soups and sauces	', NULL, 'H55S010U05', '2025-10-31 11:35:44', '2025-10-31 11:35:44'),
(113, 16, 'Prepare hot range foods	', NULL, 'H55S010U06', '2025-10-31 11:35:58', '2025-10-31 11:35:58'),
(114, 16, 'Prepare desserts	', NULL, 'H55S010U07', '2025-10-31 11:36:23', '2025-10-31 11:36:23'),
(115, 16, 'Open and close down kitchen	', NULL, 'H55S010U08', '2025-10-31 11:36:37', '2025-10-31 11:36:37'),
(116, 17, 'Practice workplace communication and interpersonal relations	', NULL, 'H55S005BU1', '2025-10-31 11:40:40', '2025-10-31 11:40:40'),
(117, 17, 'Apply occupational literacy and numeracy	', NULL, 'H55S005BU2', '2025-10-31 11:40:56', '2025-10-31 11:40:56'),
(118, 17, 'Work in teams	', NULL, 'H55S005BU3', '2025-10-31 11:41:10', '2025-10-31 11:41:10'),
(119, 17, 'Practice occupational health and safety measures	', NULL, 'H55S005BU4', '2025-10-31 11:41:32', '2025-10-31 11:41:32'),
(120, 17, 'Open, arrange and close restaurant	', NULL, 'H55S005U01', '2025-10-31 11:41:49', '2025-10-31 11:41:49'),
(121, 17, 'Provide table service	', NULL, 'H55S005U02', '2025-10-31 11:42:06', '2025-10-31 11:42:06'),
(122, 17, 'Provide wine service	', NULL, 'H55S005U03', '2025-10-31 11:42:25', '2025-10-31 11:42:25'),
(123, 17, 'Provide In-Room Dining (IRD) services	', NULL, 'H55S005U04', '2025-10-31 11:42:42', '2025-10-31 11:42:42'),
(124, 17, 'Maintain personal grooming & hygiene	', NULL, 'H55S005U05', '2025-10-31 11:42:58', '2025-10-31 11:42:58'),
(125, 17, 'Serve beverages	', NULL, 'H55S005U06', '2025-10-31 11:43:18', '2025-10-31 11:43:18'),
(126, 17, 'Carryout banquet operations	', NULL, 'H55S005U07', '2025-10-31 11:43:38', '2025-10-31 11:43:38'),
(127, 17, 'Provide Out-Door catering services	', NULL, 'H55S005U08', '2025-10-31 11:43:54', '2025-10-31 11:43:54'),
(128, 18, 'Practice workplace communication and interpersonal relations	', NULL, 'K72S004BU1', '2025-10-31 11:53:20', '2025-10-31 11:53:20'),
(129, 18, 'Apply occupational literacy and numeracy	', NULL, 'K72S004BU2', '2025-10-31 11:53:42', '2025-10-31 11:53:42'),
(130, 18, 'Work in a team	', NULL, 'K72S004BU3', '2025-10-31 11:53:57', '2025-10-31 11:53:57'),
(131, 18, 'Practice occupational health and safety measures	', NULL, 'K72S004BU4', '2025-10-31 11:54:11', '2025-10-31 11:54:11'),
(132, 18, 'Use the computer and manage files within standard operating systems	', NULL, 'K72S004U01', '2025-10-31 11:54:33', '2025-10-31 11:54:33'),
(133, 18, 'Perform word processing	', NULL, 'K72S004U02', '2025-10-31 11:54:51', '2025-10-31 11:54:51'),
(134, 18, 'Prepare spreadsheets	', NULL, 'K72S004U03', '2025-10-31 11:55:15', '2025-10-31 11:55:15'),
(135, 18, 'Prepare presentation resources	', NULL, 'K72S004U04', '2025-10-31 11:55:30', '2025-10-31 11:55:30'),
(136, 18, 'Perform basic operations of cloud computing including internet and email services	', NULL, 'K72S004U05', '2025-10-31 11:55:48', '2025-10-31 11:55:48'),
(137, 18, 'Handle relational database	', NULL, 'K72S004U06', '2025-10-31 11:56:04', '2025-10-31 11:56:04'),
(138, 18, 'Conduct routine maintenance services of computer system and peripherals	', NULL, 'K72S004U07', '2025-10-31 11:56:19', '2025-10-31 11:56:19'),
(139, 18, 'Produce print page layout and multimedia objects	', NULL, 'K72S004U08', '2025-10-31 11:56:37', '2025-10-31 11:56:37'),
(140, 18, 'Analyze, design and develop information system	', NULL, 'K72S004U09', '2025-10-31 11:56:55', '2025-10-31 11:56:55'),
(141, 18, 'Handle relational databases using standard SQL	', NULL, 'K72S004U10', '2025-10-31 11:57:17', '2025-10-31 11:57:17'),
(142, 18, 'Design static website	', NULL, 'K72S004U11', '2025-10-31 11:57:31', '2025-10-31 11:57:31'),
(143, 19, 'Maintain housekeeping standards	', NULL, 'N85S024U01', '2025-10-31 12:00:52', '2025-10-31 12:00:52'),
(144, 19, 'Arrange physical environment	', NULL, 'N85S024U02', '2025-10-31 12:01:44', '2025-10-31 12:01:44'),
(145, 19, 'Maintain health, safety and effective environment	', NULL, 'N85S024U03', '2025-10-31 12:02:00', '2025-10-31 12:02:00'),
(146, 19, 'Provide food and beverages	', NULL, 'N85S024U04', '2025-10-31 12:02:15', '2025-10-31 12:02:15'),
(147, 19, 'Provide physical care	', NULL, 'N85S024U05', '2025-10-31 12:02:32', '2025-10-31 12:02:32'),
(148, 19, 'Foster holistic development of children	', NULL, 'N85S024U06', '2025-10-31 12:02:51', '2025-10-31 12:02:51'),
(149, 19, 'Maintain professionalism	', NULL, 'N85S024U07', '2025-10-31 12:03:06', '2025-10-31 12:03:06'),
(150, 19, 'Care of a child with special needs	', NULL, 'N85S024U08', '2025-10-31 12:03:22', '2025-10-31 12:03:22'),
(151, 19, 'Administer medications and provide first aids	', NULL, 'N85S024U09', '2025-10-31 12:03:39', '2025-10-31 12:03:39'),
(153, 19, 'Carry out child care centre administration activities	', NULL, 'N85S024U10', '2025-10-31 12:17:29', '2025-10-31 12:17:29'),
(154, 19, 'Practice occupational health and safety measures	', NULL, 'N85S024U11', '2025-10-31 12:17:51', '2025-10-31 12:17:51'),
(155, 19, 'Practice occupational health and safety measures	', NULL, 'N85S024U11', '2025-10-31 12:18:10', '2025-10-31 12:18:10'),
(156, 19, 'Carryout workplace communication	', NULL, 'N85S024U12', '2025-10-31 12:18:26', '2025-10-31 12:18:26'),
(157, 19, 'Apply workplace literacy and numeracy	', NULL, 'N85S024U13', '2025-10-31 12:18:44', '2025-10-31 12:18:44'),
(158, 19, 'Work in teams	', NULL, 'N85S024U14', '2025-10-31 12:19:04', '2025-10-31 12:19:04'),
(159, 19, 'Career skill 1	', NULL, 'N85S024U15', '2025-10-31 12:19:21', '2025-10-31 12:19:21'),
(160, 19, 'Career skill 2	', NULL, 'N85S024U16', '2025-10-31 12:19:38', '2025-10-31 12:19:38'),
(161, 20, 'Apply occupational literacy and numeracy	', NULL, 'E40S003BU2', '2025-10-31 12:32:10', '2025-10-31 12:32:10'),
(162, 20, 'Practice workplace communication and interpersonal relations	', NULL, 'E40S003BU1', '2025-10-31 12:33:17', '2025-10-31 12:33:17'),
(163, 20, 'Work in teams	', NULL, 'E40S003BU3', '2025-10-31 12:33:34', '2025-10-31 12:33:34'),
(164, 20, 'Practice occupational health and safety measures	', NULL, 'E40S003BU4', '2025-10-31 12:33:52', '2025-10-31 12:33:52'),
(165, 20, 'Perform receiving and handing over electrical machines	', NULL, 'E40S003U01', '2025-10-31 12:34:08', '2025-10-31 12:34:08'),
(166, 20, 'Test and diagnose faults in electrical machines	', NULL, 'E40S003U02', '2025-10-31 12:34:30', '2025-10-31 12:34:30'),
(167, 20, 'Rewind electric motors & alternators	', NULL, 'E40S003U03', '2025-10-31 12:34:45', '2025-10-31 12:34:45'),
(168, 20, 'Rewind transformers & coils	', NULL, 'E40S003U04', '2025-10-31 12:35:02', '2025-10-31 12:35:02'),
(169, 20, 'Prepare estimates for re-winding, repairing and servicing of electrical machines	', NULL, 'E40S003U05', '2025-10-31 12:35:17', '2025-10-31 12:35:17'),
(170, 21, 'Practice workplace communication and interpersonal relations	', NULL, 'F45S003BU1', '2025-10-31 12:40:26', '2025-10-31 12:40:26'),
(171, 21, 'Apply occupational numeracy	', NULL, 'F45S003BU2', '2025-10-31 12:41:10', '2025-10-31 12:41:10'),
(172, 21, 'Work in teams	', NULL, 'F45S003BU3', '2025-10-31 12:41:29', '2025-10-31 12:41:29'),
(173, 21, 'Practice occupational health and safety procedures in a workplace	', NULL, 'F45S003BU4', '2025-10-31 12:41:42', '2025-10-31 12:41:42'),
(174, 21, 'Fabricate & install showcases	', NULL, 'F45S003U01', '2025-10-31 12:41:57', '2025-10-31 12:41:57'),
(175, 21, 'Fabricate & install shower cubicles	', NULL, 'F45S003U02', '2025-10-31 12:42:16', '2025-10-31 12:42:16'),
(176, 21, 'Fabricate & install ceilings	', NULL, 'F45S003U03', '2025-10-31 12:42:39', '2025-10-31 12:42:39'),
(177, 21, 'Fabricate & install miscellaneous aluminum items	', NULL, 'F45S003U04', '2025-10-31 12:42:54', '2025-10-31 12:42:54'),
(178, 21, 'Fabricate & install windows	', NULL, 'F45S003U05', '2025-10-31 12:43:09', '2025-10-31 12:43:09'),
(179, 21, 'Fabricate & install doors	', NULL, 'F45S003U06', '2025-10-31 12:43:27', '2025-10-31 12:43:27'),
(180, 21, 'Fabricate & install partitions and shop fronts	', NULL, 'F45S003U07', '2025-10-31 12:44:04', '2025-10-31 12:44:04'),
(181, 21, 'Fabricate & install pantry cupboard	', NULL, 'F45S003U08', '2025-10-31 12:44:21', '2025-10-31 12:44:21'),
(182, 21, 'Fabricate & install aluminum composite panels	', NULL, 'F45S003U09', '2025-10-31 12:44:36', '2025-10-31 12:44:36'),
(183, 21, 'Fabricate ladders	', NULL, 'F45S003U10', '2025-10-31 12:44:53', '2025-10-31 12:44:53'),
(184, 21, 'Fabricate & install curtain walls	', NULL, 'F45S003U11', '2025-10-31 12:45:09', '2025-10-31 12:45:09'),
(185, 21, 'Install tempered fix glass partition and glass door	', NULL, 'F45S003U12', '2025-10-31 12:45:24', '2025-10-31 12:45:24'),
(186, 21, 'Fabricate & install roller shutter/doors	', NULL, 'F45S003U13', '2025-10-31 12:45:39', '2025-10-31 12:45:39'),
(187, 21, 'Prepare cost estimate	', NULL, 'F45S003U14', '2025-10-31 12:45:54', '2025-10-31 12:45:54'),
(188, 22, 'Practice workplace communication and interpersonal relations	', NULL, 'D15S002BU1', '2025-10-31 12:52:04', '2025-10-31 12:52:04'),
(189, 22, 'Apply occupational literacy and numeracy	', NULL, 'D15S002BU2', '2025-10-31 12:52:21', '2025-10-31 12:52:21'),
(190, 22, 'Work in teams	', NULL, 'D15S002BU3', '2025-10-31 12:52:36', '2025-10-31 12:52:36'),
(191, 22, 'Practice occupational health and safety measures	', NULL, 'D15S002BU4', '2025-10-31 12:52:52', '2025-10-31 12:52:52'),
(192, 22, 'Mise en place	', NULL, 'D15S002U01', '2025-10-31 12:53:06', '2025-10-31 12:53:06'),
(193, 22, 'Produce bread & buns	', NULL, 'D15S002U02', '2025-10-31 12:53:20', '2025-10-31 12:53:20'),
(194, 22, 'Produce pastries	', NULL, 'D15S002U03', '2025-10-31 12:53:35', '2025-10-31 12:53:35'),
(195, 22, 'Prepare desserts	', NULL, 'D15S002U04', '2025-10-31 12:53:50', '2025-10-31 12:53:50'),
(196, 22, 'Produce cakes and cookies	', NULL, 'D15S002U05', '2025-10-31 12:54:08', '2025-10-31 12:54:08'),
(197, 22, 'Handle routine function of a pastry and bakery	', NULL, 'D15S002U06', '2025-10-31 12:54:25', '2025-10-31 12:54:25'),
(198, 23, 'Practice workplace communication and interpersonal relations	', NULL, 'F45S007BU1', '2025-10-31 13:00:51', '2025-10-31 13:00:51'),
(199, 23, 'Apply occupational literacy and numeracy	', NULL, 'F45S007BU2', '2025-10-31 13:01:06', '2025-10-31 13:01:06'),
(200, 23, 'Work in teams	', NULL, 'F45S007BU3', '2025-10-31 13:01:21', '2025-10-31 13:01:21'),
(201, 23, 'Practice occupational health and safety procedures in a workplace	', NULL, 'F45S007BU4', '2025-10-31 13:01:36', '2025-10-31 13:01:36'),
(202, 23, 'Assist to prepare Bill of Quantities (BOQ)	', NULL, 'F45S007U01', '2025-10-31 13:02:16', '2025-10-31 13:02:16'),
(203, 23, 'Assist in estimating and tendering/bidding process	', NULL, 'F45S007U02', '2025-10-31 13:03:12', '2025-10-31 13:03:12'),
(204, 23, 'Assist to quantity surveying activities during post contract stage	', NULL, 'F45S007U03', '2025-10-31 13:03:33', '2025-10-31 13:03:33'),
(205, 24, 'Practice workplace communication and interpersonal relations	', NULL, 'N85S010BU1', '2025-10-31 13:20:36', '2025-10-31 13:20:36'),
(206, 24, 'Apply occupational literacy and numeracy	', NULL, 'N85S010BU2', '2025-10-31 13:21:46', '2025-10-31 13:21:46'),
(207, 24, 'Work in teams	', NULL, 'N85S010BU3', '2025-10-31 13:22:01', '2025-10-31 13:22:01'),
(208, 24, 'Practice health and safety measures	', NULL, 'N85S010BU4', '2025-10-31 13:22:15', '2025-10-31 13:22:15'),
(209, 24, 'Assess the client and prepare care plan	', NULL, 'N85S010U01', '2025-10-31 13:22:29', '2025-10-31 13:22:29'),
(210, 24, 'Perform self-preparation activities	', NULL, 'N85S010U02', '2025-10-31 13:22:44', '2025-10-31 13:22:44'),
(211, 24, 'Maintain the relationship with the client	', NULL, 'N85S010U03', '2025-10-31 13:22:59', '2025-10-31 13:22:59'),
(212, 24, 'Attend domestic affairs of the client	', NULL, 'N85S010U04', '2025-10-31 13:23:13', '2025-10-31 13:23:13'),
(213, 24, 'Prepare living area of the client	', NULL, 'N85S010U05', '2025-10-31 13:23:30', '2025-10-31 13:23:30'),
(214, 24, 'Maintain personal hygiene and appearance of the client	', NULL, 'N85S010U06', '2025-10-31 13:23:44', '2025-10-31 13:23:44'),
(215, 24, 'Maintain nutrition of the client	', NULL, 'N85S010U07', '2025-10-31 13:23:59', '2025-10-31 13:23:59'),
(216, 24, 'Handle clientï¿½s movements	', NULL, 'N85S010U08', '2025-10-31 13:24:17', '2025-10-31 13:24:17'),
(217, 24, 'Provide drug treatment	', NULL, 'N85S010U09', '2025-10-31 13:24:32', '2025-10-31 13:24:32'),
(218, 24, 'Provide special care	', NULL, 'N85S010U10', '2025-10-31 13:24:50', '2025-10-31 13:24:50'),
(219, 24, 'Check, record and maintain vital signs	', NULL, 'N85S010U11', '2025-10-31 13:25:04', '2025-10-31 13:25:04'),
(220, 24, 'Care of an elderly person	', NULL, 'N85S010U12', '2025-10-31 13:25:18', '2025-10-31 13:25:18'),
(221, 24, 'Care of postnatal mother & new born	', NULL, 'N85S010U13', '2025-10-31 13:25:32', '2025-10-31 13:25:32'),
(222, 24, 'Care of an infant/ toddler	', NULL, 'N85S010U14', '2025-10-31 13:25:51', '2025-10-31 13:25:51'),
(223, 24, 'Care of the child	', NULL, 'N85S010U15', '2025-10-31 13:26:06', '2025-10-31 13:26:06'),
(224, 24, 'Care of a client with special needs	', NULL, 'N85S010U16', '2025-10-31 13:26:20', '2025-10-31 13:26:20'),
(225, 25, 'Practice workplace communication and interpersonal relations	', NULL, 'H55S043BU1', '2025-10-31 13:29:30', '2025-10-31 13:29:30'),
(226, 25, 'Apply occupational literacy and numeracy	', NULL, 'H55S043BU2', '2025-10-31 13:30:15', '2025-10-31 13:30:15'),
(227, 25, 'Work in teams	', NULL, 'H55S043BU3', '2025-10-31 13:30:29', '2025-10-31 13:30:29'),
(228, 25, 'Practice occupational health and safety procedures in a workplace	', NULL, 'H55S043BU4', '2025-10-31 13:30:46', '2025-10-31 13:30:46'),
(229, 25, 'Welcome and greet customers	', NULL, 'H55S043U01', '2025-10-31 13:31:00', '2025-10-31 13:31:00'),
(230, 25, 'Handle transaction	', NULL, 'H55S043U02', '2025-10-31 13:31:14', '2025-10-31 13:31:14'),
(231, 25, 'Build and Maintain rapport with customers	', NULL, 'H55S043U03', '2025-10-31 13:31:27', '2025-10-31 13:31:27'),
(232, 25, 'Bid Farewell to Customers	', NULL, 'H55S043U04', '2025-10-31 13:31:42', '2025-10-31 13:31:42'),
(233, 25, 'Carry out housekeeping services	', NULL, 'H55S043U05', '2025-10-31 13:32:02', '2025-10-31 13:32:02'),
(234, 25, 'Carry out food and beverage services	', NULL, 'H55S043U06', '2025-10-31 13:32:15', '2025-10-31 13:32:15'),
(235, 25, 'Carry out kitchen activities	', NULL, 'H55S043U07', '2025-10-31 13:32:28', '2025-10-31 13:32:28'),
(236, 26, 'Practice workplace communication and interpersonal relations', NULL, 'K72S004BU1', '2025-11-07 13:27:30', '2025-11-07 13:27:30'),
(237, 26, 'Apply occupational literacy and numeracy', NULL, 'K72S004BU2', '2025-11-07 13:28:07', '2025-11-07 13:28:07'),
(238, 26, 'Work in a team', NULL, 'K72S004BU3', '2025-11-07 13:28:29', '2025-11-07 13:28:29'),
(239, 26, 'Practice occupational health and safety measures', NULL, 'K72S004BU4', '2025-11-07 13:28:44', '2025-11-07 13:28:44'),
(240, 26, 'Use the computer and manage files within standard operating systems', NULL, 'K72S004U01', '2025-11-07 13:28:59', '2025-11-07 13:28:59'),
(241, 26, 'Perform word processing', NULL, 'K72S004U02', '2025-11-07 13:29:19', '2025-11-07 13:29:19'),
(242, 26, 'Prepare spreadsheets', NULL, 'K72S004U03', '2025-11-07 13:29:33', '2025-11-07 13:29:33'),
(243, 26, 'Prepare presentation resources', NULL, 'K72S004U04', '2025-11-07 13:29:49', '2025-11-07 13:29:49'),
(244, 26, 'Perform basic operations of cloud computing including internet and email services', NULL, 'K72S004U05', '2025-11-07 13:30:24', '2025-11-07 13:30:24'),
(245, 26, 'Handle relational database', NULL, 'K72S004U06', '2025-11-07 13:30:39', '2025-11-07 13:30:39'),
(246, 26, '	Conduct routine maintenance services of computer system and peripherals', NULL, 'K72S004U07', '2025-11-07 13:30:54', '2025-11-07 13:30:54'),
(247, 28, 'Practice workplace communication and interpersonal relations', NULL, 'G50S007BU1', '2025-11-21 12:18:42', '2025-11-21 12:18:42'),
(248, 28, 'Apply occupational literacy and numeracy', NULL, 'G50S007BU2', '2025-11-21 12:18:58', '2025-11-21 12:18:58'),
(249, 28, 'Work in teams', NULL, 'G50S007BU3', '2025-11-21 12:19:11', '2025-11-21 12:19:11'),
(250, 28, 'Practice occupational health and safety measures', NULL, 'G50S007BU4', '2025-11-21 12:19:27', '2025-11-21 12:19:27'),
(251, 28, 'Service and maintain three wheelers', NULL, 'G50S007U01', '2025-11-21 12:19:43', '2025-11-21 12:19:43'),
(252, 28, 'Diagnose and rectify faults in steering system', NULL, 'G50S007U02', '2025-11-21 12:20:00', '2025-11-21 12:20:00'),
(253, 28, 'Diagnose and rectify faults in brake system', NULL, 'G50S007U03', '2025-11-21 12:20:23', '2025-11-21 12:20:23'),
(254, 28, 'Diagnose and rectify faults in suspension system', NULL, 'G50S007U04', '2025-11-21 12:20:39', '2025-11-21 12:20:39'),
(255, 28, 'Diagnose and rectify faults in electrical system', NULL, 'G50S007U05', '2025-11-21 12:20:55', '2025-11-21 12:20:55'),
(256, 28, 'Diagnose and rectify faults in ignition system', NULL, 'G50S007U06', '2025-11-21 12:21:17', '2025-11-21 12:21:17'),
(257, 28, '	Diagnose and rectify faults in powertrain and components', NULL, 'G50S007U07', '2025-11-21 12:21:27', '2025-11-21 12:21:27'),
(258, 28, 'Diagnose and rectify faults in fuel system', NULL, 'G50S007U08', '2025-11-21 12:21:44', '2025-11-21 12:21:44'),
(259, 28, 'Repair and maintain electrical system in electric three wheeler', NULL, 'G50S007U09', '2025-11-21 12:21:57', '2025-11-21 12:21:57'),
(260, 29, 'Practice workplace communication and interpersonal relations', NULL, 'G50S006BU1', '2025-11-21 12:24:35', '2025-11-21 12:24:35'),
(261, 29, 'Apply occupational literacy and numeracy', NULL, 'G50S006BU2', '2025-11-21 12:24:48', '2025-11-21 12:24:48'),
(262, 29, 'Work in teams', NULL, 'G50S006BU3', '2025-11-21 12:25:00', '2025-11-21 12:25:00'),
(263, 29, 'Practice occupational health and safety procedures in a workplace', NULL, 'G50S006BU4', '2025-11-21 12:25:13', '2025-11-21 12:25:13'),
(264, 29, 'Perform cleaning of motorcycle', NULL, 'G50S006U01', '2025-11-21 12:25:27', '2025-11-21 12:25:27'),
(265, 29, 'Perform periodical maintenance of motorcycle', NULL, 'G50S006U02', '2025-11-21 12:25:40', '2025-11-21 12:25:40'),
(266, 29, 'Repair electrical components of motorcycle', NULL, 'G50S006U03', '2025-11-21 12:25:55', '2025-11-21 12:25:55'),
(267, 29, 'Diagnose and rectify faults in steering and suspension systems', NULL, 'G50S006U04', '2025-11-21 12:26:10', '2025-11-21 12:26:10'),
(268, 29, 'Diagnose and rectify faults in braking system', NULL, 'G50S006U05', '2025-11-21 12:26:26', '2025-11-21 12:26:26'),
(269, 29, 'Diagnose and rectify faults in power train fitted with internal combustion engine', NULL, 'G50S006U06', '2025-11-21 12:26:42', '2025-11-21 12:26:42'),
(270, 29, 'Diagnose and rectify faults in fuel system fitted with carburetor', NULL, 'G50S006U07', '2025-11-21 12:27:00', '2025-11-21 12:27:00'),
(271, 29, 'Diagnose and rectify electrical & electronically controlled systems', NULL, 'G50S006U08', '2025-11-21 12:27:32', '2025-11-21 12:27:32'),
(272, 29, 'Perform collision repair and restoration work', NULL, 'G50S006U09', '2025-11-21 12:27:47', '2025-11-21 12:27:47'),
(273, 29, 'Plan and operate motorcycle repair workshop', NULL, '	G50S006U10', '2025-11-21 12:28:04', '2025-11-21 12:28:04');

-- --------------------------------------------------------

--
-- Table structure for table `offices`
--

CREATE TABLE `offices` (
  `id` int(11) NOT NULL,
  `office_code` varchar(20) NOT NULL,
  `office_name` varchar(150) NOT NULL,
  `office_type` enum('Office','Store') NOT NULL DEFAULT 'Office',
  `status` enum('Active','Inactive') NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `offices`
--

INSERT INTO `offices` (`id`, `office_code`, `office_name`, `office_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'BDG-OFF', 'NVTI Baddegama Office', 'Office', 'Active', '2026-09-01 15:16:30', '2026-09-01 15:16:30'),
(2, 'GOT-OFF', 'NVTI Gothatuwa Office', 'Office', 'Active', '2026-09-01 15:16:30', '2026-09-01 15:16:30'),
(3, 'MAIN-ST', 'Main Stores', 'Store', 'Active', '2026-09-01 15:16:30', '2026-09-01 15:16:30'),
(5, 'CGU-OFF', 'CGU Office', 'Office', 'Active', '2026-09-02 07:37:31', '2026-09-02 07:37:31'),
(6, 'CAN', 'Canteen', 'Store', 'Active', '2026-09-03 05:19:18', '2026-09-03 05:19:18');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(20) NOT NULL,
  `service_id` varchar(20) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `nic` varchar(15) NOT NULL,
  `contact_no` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `gender` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(100) NOT NULL,
  `type` varchar(50) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `login_status` tinyint(1) DEFAULT 0,
  `course_no` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `staff_id`, `service_id`, `first_name`, `last_name`, `nic`, `contact_no`, `email`, `gender`, `password`, `position`, `type`, `profile_photo`, `status`, `login_status`, `course_no`) VALUES
(12, 'NVTI-2025-1261', '1055', 'N.R.', 'Senivirathna', '713222895V', '0771111111', 'example@gmail.com', 'Male', '$2y$10$Va9bSYG9IswIQjNn4f8rbeaEEBLgLB8P6pNJnMjbYWtxRytSx9aoy', 'Training Officer', 'admin', 'NVTI-STAFF-1787937802.jpeg', 'active', 0, NULL),
(13, 'NVTI-2025-2827', '1119', 'E.A.R.', 'Lakshman', '793161689v', '0718249323', 'earlakshmanvta@gmail.com', 'Male', '$2y$10$Yrq.BgyD80L31ulJfZIA6uGX/6g5kyzWbusu8xHlwdwiT8coq6rju', 'Senior Instructor', NULL, 'NVTI-STAFF-1762417633.jpg', 'active', 1, NULL),
(14, 'NVTI-2025-7516', '1048', 'I.U.', 'Wickramanayaka', '197458402410', '0713202751', 'example@gmail.com', 'Female', '$2y$10$DoO8i/ueBgPuDjm19z3dv.YzBKnpvYBHp7LEpa2C6K8ejf46iq9/q', 'Assistant Director', 'admin', 'NVTI-STAFF-1763027528.png', 'inactive', 0, NULL),
(15, 'NVTI-2025-5616', '1873', 'G.G.N.S.', 'Wijethilaka', '860663716V', '0771111111', 'example@gmail.com', 'Male', '$2y$10$vldCjQr0QSWDvMZeolPI1.viQQqsdtnz5jmWjam4nrF2bZlzzcAcC', 'Management Assistant', NULL, 'NVTI-STAFF-1761924431.jpg', 'inactive', 0, NULL),
(16, 'NVTI-2025-3348', '959', 'J.P.T.', 'Nishanthi', '755643173V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$7thYlm7hKn95rYO.cb7ENehiY3kBIl.pWHC5wH1fYnwLR9GZbpWXq', 'Management Assistant', NULL, 'NVTI-STAFF-1762412686.jpg', 'active', 0, NULL),
(17, 'NVTI-2025-5886', '978', 'H.K.', 'Shiyani', '686210715V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$sYgJWtlimFz5XKde3XLmkuUhelaK8AmRzuS1o7Hl4ZzoRvAAac9FW', 'Program Officer', 'admin', 'NVTI-STAFF-1761922495.jpg', 'active', 0, NULL),
(18, 'NVTI-2025-8949', '1210', 'M.M.K.P.', 'Mayadunne', '756983040V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$rlC5znjPXu8goz4uiNGc7uQtlLE.ChuXR3rkDo/YpWXZmjP0X6H7i', 'Program Officer', 'admin', 'NVTI-STAFF-1761923552.jpg', 'inactive', 0, NULL),
(19, 'NVTI-2025-4981', '986', 'N.P.', 'Hettiarachchi', '197154700659', '0718031275', 'hetti2012@gmail.com', 'Female', '$2y$10$eBUJvWuOcwVU1rttriBVFe.C3Mq14ZRLRtSBWcEkPwArZbHM3Ogk2', 'Program Officer', 'admin', 'NVTI-STAFF-1780978424.jpeg', 'active', 0, NULL),
(20, 'NVTI-2025-9878', '762', 'D.H.K.', 'Hettiarachchi', '770201071V', '0771111111', 'example@gmail.com', 'Male', '$2y$10$TjSSYkK9fvPjNA2yo7V6zeB5aGgOJyIl9/1qwyTWUKleSilhbDoNu', 'Finance Officer', 'admin', 'NVTI-STAFF-1763027560.jpg', 'inactive', 0, NULL),
(21, 'NVTI-2025-4569', '2082', 'N.S.A.', 'Arachchi', '895972410V', '0775595843', 'example@gmail.com', 'Female', '$2y$10$CB8BQXev9AG020bycqrSROSUdC2y2Po9TcbtKeVu3EnmLi24sSxba', 'Management Assistant', NULL, 'NVTI-STAFF-1762538029.jpg', 'active', 0, NULL),
(22, 'NVTI-2025-7531', '2647', 'K.M.G.G.', 'Kanchana', '886664079V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$VgqqP/NrAiknPnrYHTDHbuT64qn6NDQikU2BmLpwTAO4NOQkgjf.i', 'Management Assistant', NULL, 'NVTI-STAFF-1763027804.jpg', 'active', 0, NULL),
(23, 'NVTI-2025-4034', '987', 'B.M.N.', 'Samanthi', '197486202101', '0771111111', 'example@gmail.com', 'Female', '$2y$10$.9UcUIlV1pnS7kP8p85BUuRAO6ISSbpFk1EgA7guQffG.RLs.n6VG', 'Program Officer', 'admin', 'NVTI-STAFF-1761921894.jpg', 'active', 0, NULL),
(24, 'NVTI-2025-9513', '776', 'K.H.B.S.', 'Jayasekara', '197304103807', '0771111111', 'example@gmail.com', 'Male', '$2y$10$fNcjvS0jXuLfTpb5g83.Ce4exqjFTv9pwgukpbAHmgS0DrLPsC7sW', 'Management Assistant', NULL, 'NVTI-STAFF-1762412634.jpg', 'active', 0, NULL),
(25, 'NVTI-2025-8620', '430', 'L.L.', 'Priyanka', '695531532V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$j1dutmVKSGAUmt4AnYpfKOuho/86xIOZ1uzAJi1i2xGwIUeTQTSJq', 'Senior Instructor', NULL, 'NVTI-STAFF-1763367232.jpg', 'active', 0, NULL),
(26, 'NVTI-2025-5953', '2580', 'T.M.', 'Sooriarachchi', '863082536V', '0771111111', 'example@gmail.com', 'Male', '$2y$10$jBLPMCvJEn8YeMV75CH.S.DAxdFXZe68v6T9SFmg52E9uZ3NV2Oy2', 'Instructor', '', 'NVTI-STAFF-1761921986.jpg', 'active', 0, NULL),
(27, 'NVTI-2025-5615', '1319', 'H.G.', 'Susantha', '197032800579', '0771111111', 'example@gmail.com', 'Male', '$2y$10$fz/IBkx.k0DX/cnqhQjNk.ruyPQS09Hk9n4knMUtf0gZH5pxnniOi', 'Instructor', NULL, 'NVTI-STAFF-1763027744.jpg', 'active', 0, NULL),
(28, 'NVTI-2025-6401', '1039', 'M.W.S.', 'Prasadika', '745533868V', '0719737157', 'prasadika.sanju@gmail.com', 'Female', '$2y$10$tuRrhx0DhJu6bFbqiSXGF.AMl5VSU6HUfx/UVIZCO/cTLMeooDeAy', 'Senior Instructor', NULL, 'NVTI-STAFF-1761921664.jpg', 'active', 0, NULL),
(29, 'NVTI-2025-2245', '1973', 'R.N.', 'Rillagoda', '807843869V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$T/0zUKOGqavupal4VmaCGOmQ.KnMXei/.HMBMHa.eWY7E9n8coM1a', 'Instructor', '', 'NVTI-STAFF-1761921801.jpg', 'active', 0, NULL),
(30, 'NVTI-2025-9238', '2425', 'P.I.', 'Jagoda', '752513287V', '0713088119', 'indikamal@gmail.com', 'Male', '$2y$10$HngBe5KNVSbJmUrrirt1NuPUbzDT/lGcBX9jwhE40Sqoetz20g.o2', 'Training Officer', NULL, 'NVTI-STAFF-1761923483.jpg', 'active', 0, NULL),
(31, 'NVTI-2025-7147', '2597', 'K.M.G.D.', 'Sanjeewani', '916232055V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$AITKo0kdLVrBIWn/75bNfODz3Yp1ms7I6HfJbBfa8msFfW9AKQFE.', 'Instructor', NULL, 'NVTI-STAFF-1761924908.jpg', 'inactive', 0, NULL),
(32, 'NVTI-2025-5642', '2107', 'M.W.H.', 'Erangika', '835553876V', '0711640362', 'herangika@yahoo.com', 'Female', '$2y$10$V4SIIDtDZuwOUb/Oh4Bq2exLhgIaOQgF9I.m6vT1liS0h8JMEdu16', 'Training Officer', NULL, 'NVTI-STAFF-1761921726.jpg', 'inactive', 0, NULL),
(33, 'NVTI-2025-6379', '1921', 'U.G.P.K.', 'Nishantha', '762410532V', '0771111111', 'example@gmail.com', 'Male', '$2y$10$7txoTazFz9mkAiE869Qp5e9qLHXzQNAm1Pwx.77j6J5iWnHcvg0xa', 'Senior Instructor', NULL, 'NVTI-STAFF-1761924337.jpg', 'active', 0, NULL),
(34, 'NVTI-2025-8418', '7727', 'R.M.', 'Lakshman', '196511302002', '0771111111', 'example@gmail.com', 'Male', '$2y$10$2otf8jEN/BVtAao15rZNkO2uMvaJxeaPhdKK5.waob9HWgwNIk45e', 'Instructor', '', 'NVTI-STAFF-1761921766.jpg', 'active', 0, NULL),
(35, 'NVTI-2025-6221', '1948', 'E.M.P.C.S.', 'Ekanayaka', '198013302145', '0771111111', 'example@gmail.com', 'Male', '$2y$10$6kuOTcfL3ua./6bM6QeU0OAQZHAtSwbPrOcLg482.4xvpRHjxoil6', 'Instructor', NULL, 'NVTI-STAFF-1761924549.jpg', 'inactive', 0, NULL),
(36, 'NVTI-2025-8934', '1998', 'D.K.D.A.', 'Kumari', '199885910498', '0771111111', 'example@gmail.com', 'Female', '$2y$10$BR09znO.qmbdvZvigvtFP.Z/zm.0TeN4TmWJL6faN7D/DyD4dd40i', 'Instructor', NULL, 'NVTI-STAFF-1761922687.jpg', 'inactive', 0, NULL),
(37, 'NVTI-2025-8424', '1721', 'W.J.', 'De Silva', '765080479V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$lMKyv74fTDuvMSdgbKl0EOaG2tGEvVonME7a0/wU.Tx/QzpM56i4q', 'Instructor', '', 'NVTI-STAFF-1761922102.jpg', 'active', 0, NULL),
(38, 'NVTI-2025-6427', '1444', 'R.C.N.', 'Perera', '197380701751', '0771111111', 'example@gmail.com', 'Female', '$2y$10$pj.0RbV/1RD.7l3jOB6s4.M.0wcS2FPdlrmPsnmSKIxGED.N3f0NK', 'Instructor', NULL, 'NVTI-STAFF-1762413173.jpg', 'active', 0, NULL),
(39, 'NVTI-2025-4222', '2880', 'A.H.N.', 'Pushpakumari', '925787153V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$iSbpMjkUvQi9omZKosFeMumy9O7NQpMxsHR9xqkhFVb9Zfs4gNdEy', 'Instructor', '', 'NVTI-STAFF-1761924989.jpg', 'active', 0, NULL),
(40, 'NVTI-2025-1223', '2518', 'S.G.D.', 'Sandamali', '888132848V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$QodDORg9sbBWdXzFuvMBR.AZbLsDni5KEwuPXbXl1WqFlh2AcpR4q', 'Instructor', NULL, 'NVTI-STAFF-1761921838.jpg', 'inactive', 0, NULL),
(41, 'NVTI-2025-8769', '2245', 'A.G.Y.', 'Shyamali', '747672857V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$gckgH3yqhg6rKAnc2xWFw.Uv63fGhmS5CD/eYfo0.Xj72awYZl3BW', 'Assistant Instructor', NULL, 'NVTI-STAFF-1761924414.jpg', 'active', 0, NULL),
(42, 'NVTI-2025-8197', '2302', 'O.M.', 'Chathuranga', '881970414V', '0775197440', 'example@gmail.com', 'Male', '$2y$10$g2tNdMCYzssSUaQbz.7InuTDjP.TGkwyrbQ59z7SIgiCKsreSMJZ2', 'Driver', NULL, 'NVTI-STAFF-1762355773.png', 'inactive', 0, NULL),
(43, 'NVTI-2025-8142', '8400', 'K.G.P.', 'Chathurika', '915750648V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$h2iCjF7HKEh4QA8d6HmL4udIynW/wZv/msPkx9Ezsti69yzIGOj4K', 'Instructor', NULL, 'NVTI-STAFF-1763367287.jpg', 'inactive', 0, NULL),
(44, 'NVTI-2025-2488', '1837', 'D.P.', 'Nanayakkara', '695490180V', '0771111111', 'example@gmail.com', 'Female', '$2y$10$auWVfAcvEMqU3yzErUKuoOfXpBWFMv/2YPgXH1cNTF1L6dWjY2tLe', 'Instructor', NULL, 'NVTI-STAFF-1761922029.jpg', 'active', 0, NULL),
(45, 'NVTI-2025-8613', '2882', 'K.G.D', 'Gamage', '199934611183', '0771111112', 'example@gmail.com', 'Male', '$2y$10$zT1rJc/kB8WM9Gf2zbvuQuBe50v5qWdZPPb5wYsn/vxkaDLu4eF8K', 'Instructor', NULL, 'NVTI-STAFF-1762055192.jpg', 'active', 0, NULL),
(47, 'NVTI-2025-5742', '856', 'M.D.S.B.', 'Perera', '660240632V', '0718142354', 'pererasamanp@gmail.com', 'Male', '$2y$10$3cfrch8aCcDyKYdanWpp0e.4/t5rfzLCS9BYaZqKf3N/pFi7Orw0e', 'Testing Officer', NULL, 'NVTI-STAFF-1762412277.jpg', 'inactive', 0, NULL),
(52, 'NVTI-2025-3376', '976', 'Mr. Ananda', 'Samarasinghe', '710670390V', '0710318744', 'Admin@vta.com', 'Male', '$2y$10$Fu1X1ZUpAily6yN3IOUnSeY0cACVL3YmrCgE401zSxz9jify52aV.', 'Deputy Director', 'admin', 'NVTI-STAFF-1765519670.jpg', 'active', 0, NULL),
(53, 'NVTI-2026-1815', '2881', 'A.K Kaveesha', 'Dilshani', '222222222222', '0742716124', 'Kaveeshadilshani26@gmali.com', 'Female', '$2y$10$ol7iAGz16jX6iIf2JxsY5OD7sxITxLK7OEj6Zrwo8ArYcytCLvxKa', 'Instructor', NULL, 'NVTI-STAFF-1772685646.jpeg', 'active', 1, NULL),
(54, 'NVTI-2026-1512', '1010', 'K.P.P.S.', 'Kumari', '111111111111', '0711213426', 'kppskumari@gmail.com', 'Female', '$2y$10$SC8IEhZCGGOeVkmvf0MtseA6hSDIgM2xm0.us0ojQZjl/mmL3Xg1y', 'Finance Officer', NULL, 'NVTI-STAFF-1773302030.png', 'active', 0, NULL),
(55, 'NVTI-2026-5264', '2967', 'I.A', 'Swarnanimna', '200064201372', '0772724544', 'ishikaswarnanimna@gmail.com', 'Female', '$2y$10$uRaTSykxR/EVLX7d8P1x5uUiNuHIhsgdSgta4THM3Gw1tta0FxJoK', 'Instructor', NULL, 'NVTI-STAFF-1796271078.jpeg', 'active', 0, NULL),
(56, 'NVTI-2026-2515', '2237', 'R.V.P.N.', 'Samanthi', '198157700706', '0711040046', 'nilukapathiranage43@gmail.com', 'Female', '$2y$10$cuxm7AN8n6CVqv/YPGHk4uIU1pjZczdIg/EunakUMVgPqHr0oe9Gy', 'Assistant Instructor', NULL, 'NVTI-STAFF-1778651187.jpeg', 'active', 0, NULL),
(57, 'NVTI-2026-1643', '5555', 'PKC', 'Kavindya', '222225555V', '5555555555', 'Admin@kavindya.com', 'Male', '$2y$10$XpCkvFDHh9v8zqgUaV533eV6qSUJtWWhFJzhkpKKGDlDpmtPnlbXe', 'Testing Officer', 'admin', NULL, 'inactive', 0, NULL),
(58, 'NVTI-2025-S001', 'S001', 'Admin', 'ttt', '', '0713202751', 'Admin@vta', '', '', 'Program Officer', 'admin', 'avator1.jpg', 'inactive', 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff_offices`
--

CREATE TABLE `staff_offices` (
  `id` int(11) NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `office_id` int(11) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `assigned_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_offices`
--

INSERT INTO `staff_offices` (`id`, `staff_id`, `office_id`, `status`, `assigned_at`, `updated_at`) VALUES
(1, 'NVTI-2025-3348', 1, 'inactive', '2026-09-01 15:23:21', '2026-09-02 06:56:47'),
(2, 'NVTI-2025-9513', 3, 'inactive', '2026-09-01 15:23:32', '2026-09-03 08:11:12'),
(4, 'NVTI-2025-7531', 1, 'inactive', '2026-09-01 18:07:21', '2026-09-03 08:10:58'),
(5, 'NVTI-2025-3348', 2, 'inactive', '2026-09-02 06:56:47', '2026-09-03 08:11:06'),
(7, 'NVTI-2025-8769', 6, 'inactive', '2026-09-03 05:19:37', '2026-09-03 08:11:02');

-- --------------------------------------------------------

--
-- Table structure for table `student_enrollments`
--

CREATE TABLE `student_enrollments` (
  `id` int(10) UNSIGNED NOT NULL,
  `Student_id` varchar(50) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `nic` varchar(12) NOT NULL,
  `address` text NOT NULL,
  `dob` date NOT NULL,
  `contact_no` varchar(15) NOT NULL,
  `whatsapp_no` varchar(15) DEFAULT NULL,
  `ol_pass_status` enum('Yes','No') NOT NULL,
  `ol_english_grade` varchar(5) DEFAULT NULL,
  `ol_maths_grade` varchar(5) DEFAULT NULL,
  `ol_science_grade` varchar(5) DEFAULT NULL,
  `al_category` enum('science','commerce','arts','tech','other') NOT NULL,
  `course_option_one` varchar(100) NOT NULL,
  `course_option_two` varchar(100) DEFAULT NULL,
  `application_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_processed` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_enrollments`
--

INSERT INTO `student_enrollments` (`id`, `Student_id`, `full_name`, `nic`, `address`, `dob`, `contact_no`, `whatsapp_no`, `ol_pass_status`, `ol_english_grade`, `ol_maths_grade`, `ol_science_grade`, `al_category`, `course_option_one`, `course_option_two`, `application_date`, `is_processed`) VALUES
(162, 'VTA_BAD592630', 'M.D.Samantha', '196812400560', 'No.21,Gunarathana Mawatha,Kadurupa,Boossa.', '1968-05-03', '0777920309', '0777920309', 'Yes', 'C', 'S', 'C', 'arts', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-02-23 15:41:55', 0),
(163, 'VTA_BAD261620', 'M.P.D.Sethumini dilakna', '200650505088', 'No.142/1, Diviyagahawela, karandeniya', '2006-01-05', '0764392005', '0764392005', 'Yes', 'C', 'C', 'S', 'tech', 'National Certificate - Child Caregiver', 'National Certificate - Preschool Teacher (Early Childhood Development)', '2026-02-28 09:32:56', 0),
(164, 'VTA_BAD900469', 'M.P.D.Sethumini dilakna', '200650505088', '142/1,Diviyagahawela,karandeniya', '2006-01-05', '0764392005', '0764392005', 'Yes', 'S', 'C', 'S', 'tech', 'National Certificate - Care Giver (Elder)', 'National Certificate - Child Caregiver', '2026-02-28 09:35:25', 0),
(166, 'VTA_BAD756966', 'PUSSEWALA HEWAGE PASINDU MALSHAN SAMARANAYAKA', '200533800137', 'MAGAMULANA RD MEDAKEEMBIYA GALLE', '2005-12-03', '0741551107', '0741551107', 'Yes', 'C', 'C', 'C', 'tech', 'National Certificate - Electrician', 'National Diploma - Quantity Surveying', '2026-02-28 16:18:02', 0),
(167, 'VTA_BAD268846', 'S.T.T.NIMSARA', '200929702114', '385/2 KOBEITHUDUWA,BATAPOLA', '2009-10-23', '0774682819', '0785350030', 'No', '', '', '', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Food and Beverage Associate', '2026-03-04 16:45:22', 0),
(168, 'VTA_BAD935436', 'Mataramba Bale Arachchige Ashinshana Poorni De Silva', '199574102017', 'No:40, Waragaswila Watta, Hikkaduwa East, Hikkaduwa', '1995-08-28', '0760239866', '0760239866', 'Yes', 'C', 'C', 'S', 'arts', 'National Certificate - Software Developer', '', '2026-03-07 07:56:52', 0),
(169, 'VTA_BAD589530', 'K.B.Dasun Umayanga', '200702400888', 'Kolaberiyawaththa Horangalla Thalgaswala', '2007-01-24', '0711601340', '0711601340', 'Yes', 'S', 'C', 'S', '', 'National Certificate - Food and Beverage Associate', 'National Certificate - Food and Beverage Associate', '2026-03-13 06:03:45', 0),
(170, 'VTA_BAD348333', 'H.A.Lasitha Madusanka', '200825602260', 'Kurunda/Udugama', '2008-09-12', '0723615160', '0723615160', 'No', '', '', '', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-03-21 08:53:31', 0),
(171, 'VTA_BAD690626', 'K.Kavindi Navodya', '200464302270', 'Rangalawila,Kolawenigama,Deniyaya', '2004-05-22', '0779288127', '0705517477', 'Yes', 'B', 'A', 'B', 'commerce', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-03-23 10:39:12', 0),
(172, 'VTA_BAD395042', 'R.Nethmi Shashina', '200455412236', 'Pahalagedarawaththa,Thanipita,Deniyaya0', '2004-02-23', '0772149934', '0775349940', 'Yes', 'C', 'A', 'S', 'commerce', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-03-24 08:03:26', 0),
(173, 'VTA_BAD643386', 'L.N wijenayaka', '200617303979', '98/70 galusiriuyana kithulampitiya galle', '2005-06-21', '0740903980', '0740903980', 'Yes', 'C', 'C', 'C', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '', '2026-03-24 16:20:43', 0),
(174, 'VTA_BAD129294', 'W.Binuga Sasmira', '201001502750', '114/I,Katanthota,Ambalangoda.', '2010-01-15', '0764183088', '0764183088', 'No', '', '', '', '', 'National Diploma - Information & Communication Technology', '', '2026-04-01 14:46:24', 0),
(175, 'VTA_BAD584621', 'I M Abeywickrama', '200301901027', 'Madaragoda,massala,poddala,galle', '2003-01-19', '0769405489', '0769405489', 'Yes', 'S', 'S', 'S', '', 'National Certificate - Professional Cookery (Commis)', '', '2026-04-17 19:03:26', 0),
(176, 'VTA_BAD820346', 'B.G.Y.NERANJANA', '200165804890', '234/1,DOLA IHALA KANDA,GONADENIYA,UDUGAMA,GALLE', '2001-06-06', '0702970493', '0702970493', 'Yes', 'C', 'C', 'C', 'arts', 'National Certificate - Information and Communication Technology Technician', 'National Diploma - Information & Communication Technology', '2026-04-23 09:30:56', 0),
(177, 'VTA_BAD725325', 'H.A.Lasitha Madusank', '200825602260', 'Kurunda/Udugama', '2008-09-12', '0723615161', '0723615161', 'No', '', '', '', '', 'National Certificate - Food and Beverage Associate', 'National Certificate - Professional Cookery (Commis)', '2026-04-25 11:43:03', 0),
(178, 'VTA_BAD447782', 'K.K.B Sudantha', '200424101600', 'Menerilawala,Opatha,Ganegoda', '2004-08-28', '0720858554', '0720858554', 'Yes', 'B', 'C', 'C', '', 'National Certificate - Professional Cookery (Commis)', '', '2026-04-28 10:31:40', 0),
(179, 'VTA_BAD889464', 'Danidu Anupama Karunaratne Adihetty', '200630203227', 'No.53,Universal City,Batuwanthudawa Rd,Hapugala.', '2006-10-28', '0778984380', '0778984380', 'Yes', 'C', 'S', 'C', 'arts', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-05-01 04:56:46', 0),
(180, 'VTA_BAD636555', 'Pasindu Theekshana Sampath Dissanayaka', '200536402557', 'Godarabagod, Mahaengoda, Baddegama', '2005-12-29', '0781654800', '0781654800', 'Yes', 'S', 'F', 'F', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-05-01 05:38:25', 0),
(181, 'VTA_BAD178215', 'Deshitha Praveen Rathnayake', '200331013407', 'No 77, Mampitiya, Kalegana, Galle.', '2003-11-05', '0752389999', '0775086479', 'Yes', 'A', 'B', 'C', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-05-06 04:51:16', 0),
(182, 'VTA_BAD225064', 'G.K.P.Maheshika', '200676904800', 'Kankanamgewaththa,Gurusinhagoda,Ampegama', '2006-09-25', '0753701762', '0753701762', 'Yes', 'C', 'A', 'C', 'commerce', 'National Certificate - Information and Communication Technology Technician', 'ICT Technician Online Blended Mode', '2026-05-12 10:01:52', 0),
(186, 'VTA_BAD109522', 'K.H.S.Akash', '200635703413', 'No.108/B,Nagahagoda, Nindana', '2006-12-22', '0751467835', '0751467835', 'Yes', 'S', 'C', 'S', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-05-19 04:50:57', 0),
(187, 'VTA_BAD726103', 'K.M.G Maleesha Rashmika', '200615003108', 'Udadeniyawatta,Nugethota,Athkandura', '2006-05-29', '0712441855', '0712441855', 'Yes', 'C', 'S', 'S', 'commerce', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-05-25 06:42:04', 0),
(188, 'VTA_BAD682151', 'R.H.Shivanga piyumi Rajarathna', '915792294v', '378/B/1, Parakkrama Rd,Thalgahawatta,Karandeniya.', '1991-03-19', '0711620735', '0712700158', 'Yes', 'C', 'A', 'A', '', 'National Certificate - Care Giver (Elder)', '', '2026-05-29 06:58:54', 0),
(189, 'VTA_BAD113349', 'W.V.G.UDESH MADHUWANTHA', '973051415V', 'DIMUTHU UDALAMATTA GALLE', '1997-10-31', '0771272463', '0771272463', 'Yes', 'S', 'C', 'S', 'arts', 'ICT Technician Online Blended Mode', 'National Certificate - Electronic Appliances Maintenance Technician', '2026-06-04 07:16:37', 0),
(191, 'VTA_BAD338218', 'Mataramba Bale Arachchige Ashinshana Poorni De Silva', '199574102017', 'No: 40, Waragaswila Watta, Hikkaduwa East, Hikkaduwa', '1995-08-28', '0760239866', '0760239866', 'Yes', 'C', 'C', 'S', 'arts', 'National Certificate - Information and Communication Technology Technician', '', '2026-06-07 05:36:20', 0),
(194, 'VTA_BAD768668', 'T.V.N.Dilshan', '200036402653', '1A,Bovitiyamulla,Wanduramba,Galle.', '2000-12-29', '0765842487', '0765842487', 'Yes', 'C', 'C', 'B', 'arts', 'National Diploma - Information & Communication Technology', '', '2026-06-09 04:50:26', 0),
(195, 'VTA_BAD906539', 'G.W.M.Y MESITH YASIRU UDANA', '200308911242', 'KALUWAGAHAADDARAWATHTHA,GODAKANDA ,GALLE', '2003-03-29', '0787772978', '0787772978', 'Yes', 'C', 'C', 'S', 'commerce', 'National Certificate - Computer Hardware & Network Technician', 'National Certificate - Electronic Appliances Maintenance Technician', '2026-06-19 03:53:07', 0),
(196, 'VTA_BAD938016', 'K.A Malintha madusha', '940150698V', 'Diyaparaduwa road,hipakanda.elpitiya', '1994-01-15', '0764761591', '0764761591', 'Yes', 'F', 'F', 'F', '', 'National Certificate - Electric Machine Winder', 'National Certificate - Electrician', '2026-07-05 05:42:00', 0),
(197, 'VTA_BAD641898', 'M. W. N. M. Abeynayake', '198962701032', '149/D, Udumulla Watta, Temple Junction, Ampegama', '1989-05-06', '0775182164', '0775182164', 'Yes', 'A', 'A', 'B', '', 'National Certificate - Preschool Teacher (Early Childhood Development)', 'National Certificate - Food and Beverage Associate', '2026-07-07 16:10:54', 0),
(198, 'VTA_BAD744992', 'U.O.P.Sewwandi', '200154200338', 'U/209,Galwalagodakanda, Narawala, Poddala', '2001-02-11', '0766864876', '0766864876', 'Yes', 'C', 'A', 'C', 'commerce', 'National Certificate - Information and Communication Technology Technician', 'National Certificate - Computer Hardware & Network Technician', '2026-07-10 12:55:51', 0),
(199, 'VTA_BAD670580', 'G.D.G Hasindu Hasaral', '200132403099', 'Aranya road kottawa,galle', '2001-11-11', '0769293789', '0769293789', 'Yes', 'S', 'C', 'S', 'commerce', 'National Certificate - Information and Communication Technology Technician', 'National Certificate - Computer Hardware & Network Technician', '2026-07-10 13:06:02', 0),
(200, 'VTA_BAD971384', 'S.P.K.S.Serasigha', '948072068v', 'Narangaha hena ,Ampegama', '1994-11-02', '0717110476', '0717110476', 'Yes', 'S', 'B', 'B', '', 'National Certificate - Food and Beverage Associate', 'National Certificate - Hotel Operations Multitasker', '2026-07-19 03:56:31', 0),
(201, 'VTA_BAD748894', 'Pilana Gamage Thakshila Deepthi Manohari', '200584301198', 'No 24 Galduwa ,Kahawa', '2005-12-08', '0718963782', '0718963782', 'Yes', 'S', 'C', 'S', '', 'National Certificate - Care Giver (Elder)', '', '2026-07-19 07:08:25', 0),
(202, 'VTA_BAD616066', 'Ashen sadeesha de silva jayasingha', '200024103839', 'Maragaha Waththa Hegoda Boossa', '2000-08-28', '0789451663', '0789451663', 'Yes', 'S', 'S', 'S', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Cookery (Commis)', '2026-08-14 10:20:31', 0),
(203, 'VTA_BAD848446', 'D.Pasindu Theekshana Sampath', '200536402557', 'Godarabagoda, Mahengoda, Baddegama', '2005-12-29', '0781654800', '0781654800', 'Yes', 'S', 'F', 'F', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Cookery (Commis)', '2026-08-24 10:31:50', 0),
(204, 'VTA_BAD767412', 'I M Abeywickrama', '200301901027', 'Madaragoda,massala,poddala', '2003-01-19', '0769405489', '0769405489', 'Yes', 'S', 'S', 'S', '', 'National Certificate - Software Developer', 'National Certificate - Professional Cookery (Commis)', '2026-08-30 16:36:09', 0),
(205, 'VTA_BAD300346', 'A.W.Lakshan Mihiranga', '200820900989', 'No 68/3, Suduwella Road, Thalgasgoda, Ambalangoda', '2008-07-27', '0702212698', '0702212698', 'Yes', 'C', 'C', 'B', 'commerce', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-09-02 14:55:05', 0),
(206, 'VTA_BAD769455', 'Ashen Iduranga', '200732303580', 'mahahengoda waththa.boralukada,baddagame', '2007-11-18', '0762235972', '0762235972', 'No', '', '', '', '', 'National Certificate - Professional Cookery (Commis)', '', '2026-09-07 17:54:44', 0),
(207, 'VTA_BAD685525', 'W.D.T .Prabodya Panchali', '200850302882', '323/C Polkandha,Meetiyagoda', '2008-01-03', '0723124396', '0723124396', 'Yes', 'C', 'F', 'S', '', 'National Diploma - Information & Communication Technology', 'National Certificate - Care Giver (Elder)', '2026-09-09 07:25:51', 0),
(208, 'VTA_BAD911521', 'J.A.githmi chathmini', '200878401621', 'No 01 delgahawatta poddala', '2008-10-10', '0711738038', '0703243930', 'Yes', 'S', 'S', 'F', '', 'National Certificate - Information and Communication Technology Technician', 'National Certificate - Information and Communication Technology Technician', '2026-09-09 14:22:31', 0),
(209, 'VTA_BAD535151', 'P.H.A.MADHUGEETHIKA', '967852635V', 'NO.371/1/A,KUDAGODAGAMA,KOSGODA.', '1996-10-11', '0770597655', '0761898103', 'Yes', 'S', 'S', 'C', 'commerce', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Cookery (Commis)', '2026-09-22 05:54:55', 0),
(210, 'VTA_BAD527276', 'Kosgahagoda durage  janujani amodya jayasundara', '200752102980', 'No119, Sunside garden ,bokaramullagoda ,uluvitike, galle.', '2007-01-21', '0775923587', '0775923587', 'Yes', 'C', 'S', 'S', 'arts', 'National Certificate - Care Giver (Elder)', 'National Certificate - Child Caregiver', '2026-09-22 06:18:34', 0),
(211, 'VTA_BAD668650', 'E.G.T.Parindya', '200384800974', 'NO:60,NEWBERILLAWATTA, HALPATHOTA , BADDEGAMA.', '2003-12-13', '0761975021', '0761975021', 'Yes', 'C', 'C', 'B', 'tech', 'National Diploma - Information & Communication Technology', 'National Certificate - Software Developer', '2026-09-23 12:28:55', 0),
(212, 'VTA_BAD457204', 'M.H.N.Kaushalya', '200884304868', 'Akkara 20, Maddevila, Ethkandura', '2008-12-08', '0726964859', '0726964859', 'Yes', 'S', 'F', 'F', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-10-01 07:06:18', 0),
(213, 'VTA_BAD988511', 'J.A Manupa Nemitha Karunarathna', '200620902705', 'B 23/1 ,Kongoda ,dorawaka , warakapola city', '2006-07-27', '0774289083', '0774289083', 'Yes', 'C', 'S', 'C', '', 'National Certificate - Multimedia Designing Associate', '', '2026-10-05 12:12:18', 0),
(214, 'VTA_BAD843943', 'M M Dilini', '200286010125', '703/3  Egodha, Ilukpitiya, batapola', '2002-12-25', '0722665010', '0722665010', 'Yes', 'S', 'S', 'F', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-10-05 17:40:10', 0),
(215, 'VTA_BAD769189', 'D. G. DAHAMI PRARTHANA', '200679001229', 'JINASARAMAWATHA,EGODAGODA, HIKKADUWA', '2006-10-16', '0740491287', '0740491287', 'Yes', 'B', 'A', 'S', 'commerce', 'National Diploma - Information & Communication Technology', 'National Diploma - Quantity Surveying', '2026-10-12 04:13:48', 0),
(216, 'VTA_BAD145373', 'Ishan pramuditha', '200601502263', 'Cinemon park ginimellagaha west gonapinuwala', '2006-01-15', '0760601649', '0762279198', 'Yes', 'F', 'F', 'S', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-10-14 00:50:03', 0),
(217, 'VTA_BAD644646', 'A.W. Lakshan Mihiranga', '200820900989', 'No 68/3, Suduwella Road, Thalgasgoda, Ambalangoda', '2008-07-27', '0702212698', '0702212698', 'Yes', 'C', 'C', 'B', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-10-15 07:27:22', 0),
(218, 'VTA_BAD624649', 'K. P. Thisari sehansa.', '201070202673', 'No. 07 galle road hikkaduwa', '2010-07-20', '0775105445', '0775105445', 'No', '', '', '', '', 'National Certificate - Multimedia Designing Associate', 'National Certificate - Multimedia Designing Associate', '2026-10-16 04:53:04', 0),
(219, 'VTA_BAD126098', 'N.G.T.K.Dias', '200715203859', '01/A, Mutiyangodawatta, Baddegama south, Baddegama', '2007-05-31', '0766015965', '0766015965', 'Yes', 'B', 'C', 'C', '', 'National Diploma - Information & Communication Technology', '', '2026-10-22 06:30:32', 0),
(220, 'VTA_BAD892097', 'W.Daham dinusara', '200831703977', 'Pahalawaththa,Ethkaura', '2008-11-12', '0764807328', '0724504830', 'Yes', 'F', 'F', 'F', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-10-24 19:56:23', 0),
(221, 'VTA_BAD622181', 'Yashodha Sasandi', '200575853321', 'Baddegama', '2005-03-05', '0786221401', '0786221401', 'Yes', 'A', 'A', 'A', '', 'National Certificate - Hotel Operations Multitasker', 'National Certificate - Hotel Operations Multitasker', '2026-10-28 08:15:29', 0),
(222, 'VTA_BAD170945', 'Chamathka Arunodi', '200575953329', 'Idigaskatiya', '2005-07-07', '0773442193', '0773442193', 'Yes', 'A', 'B', 'C', 'commerce', 'National Diploma - Information & Communication Technology', 'National Certificate - Child Caregiver', '2026-10-28 08:19:24', 0),
(223, 'VTA_BAD937195', 'k.kosalaohiha de silva', '200429903609', '102/2 walawwa halapahota badde', '2004-10-25', '0727635141', '0727635141', 'Yes', 'S', 'F', 'C', '', 'National Certificate - Multimedia Designing Associate', 'National Certificate - Information and Communication Technology Technician', '2026-10-28 13:11:24', 0),
(224, 'VTA_BAD583438', 'Ravindra', '111111111111', 'k;k', '2026-09-29', '0718249323', '0718249323', 'No', '', '', '', '', 'National Certificate - Three Wheeler Technician', 'National Certificate - Professional Cookery (Commis)', '2026-10-29 10:26:43', 0),
(225, 'VTA_BAD428219', 'Dewmini Sankalpana', '200755201702', 'prastej city,Pahala keebiya,poddala', '2007-02-21', '0721548839', '0721548839', 'Yes', 'F', 'S', 'S', '', 'ICT Technician Online Blended Mode', 'ICT Technician Online Blended Mode', '2026-10-30 16:45:30', 0),
(226, 'VTA_BAD627318', 'K.H.K.H.Dias', '200563403089', '“Sudam”Nalagasdeniya,Hikkaduwa', '1462-05-22', '0761328242', '0761328242', 'Yes', 'C', 'C', 'S', 'arts', 'National Certificate - Care Giver (Elder)', 'National Certificate - Professional Cookery (Commis)', '2026-11-01 03:44:58', 0),
(227, 'VTA_BAD351999', 'H.H.T.E.Erangika', '946452890V', 'Jayathilaka watta,Ganegama west,Baddegama', '1994-05-24', '0710484565', '0710484565', 'Yes', 'A', 'A', 'C', '', 'National Certificate - Preschool Teacher (Early Childhood Development)', 'National Certificate - Care Giver (Elder)', '2026-11-04 10:07:47', 0),
(228, 'VTA_BAD174884', 'S.S.U Sewwandi', '200163901153', 'No:180,wajirawaththa, Sembetta, Madurankuliya', '2001-05-18', '0716064867', '0716064867', 'Yes', 'C', 'C', 'A', 'commerce', 'National Diploma - Information & Communication Technology', 'National Diploma - Information & Communication Technology', '2026-11-08 06:46:19', 0),
(229, 'VTA_BAD619824', 'S.S.U Sewwandi', '200163901153', 'No:180,wajirawaththa ,Sembetta ,Madurankuliya', '2001-05-18', '0716064867', '0716064867', 'Yes', 'C', 'C', 'A', 'commerce', 'ICT Technician Online Blended Mode', 'ICT Technician Online Blended Mode', '2026-11-08 06:52:44', 0),
(230, 'VTA_BAD349890', 'W.K.L. De Silva', '200609400784', '22/8G Pagngnaloka Lane,Kaluwadumulla,Ambalangoda', '2006-04-03', '0742698188', '0742698188', 'Yes', 'S', 'S', 'F', 'arts', 'National Certificate - Multimedia Designing Associate', '', '2026-11-09 02:26:50', 0),
(231, 'VTA_BAD742852', 'Kosala Rohitha', '200429903609', '102 Walawwa Halpathota baddegama', '2004-10-25', '0727635141', '0727635141', 'Yes', 'S', 'F', 'C', '', 'National Certificate - Software Developer', 'National Certificate - Software Developer', '2026-11-09 23:10:11', 0),
(232, 'VTA_BAD556797', 'I.K.Mihiranga', '200813304310', '87/2/A,Panaluwa,Wataraka,Padukka', '2008-05-12', '0773772869', '0773772869', 'No', '', '', '', '', 'National Certificate - Information and Communication Technology Technician', 'National Certificate - Information and Communication Technology Technician', '2026-11-10 12:58:15', 0),
(233, 'VTA_BAD698067', 'I.K.Mihiranga', '200813304310', '87/2/A,Panaluwa,wataraka,padukka', '2008-05-12', '0773772869', '0773772869', 'No', '', '', '', '', 'ICT Technician Online Blended Mode', 'National Certificate - Information and Communication Technology Technician', '2026-11-10 13:03:55', 0),
(234, 'VTA_BAD556303', 'K.Wageesha Malintha Perera', '200718100157', '43/3 Bovitiyamulla,Urala,Waduraba,Galle', '2007-06-29', '0787498837', '0787498837', 'Yes', 'C', 'C', 'C', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-11-11 11:40:21', 0),
(235, 'VTA_BAD531406', 'R.M. Pruthuvi senila rathnaweera', '200800803802', 'Kaluvagaha janapadaya, Gonapinuwala', '2008-01-08', '0768248140', '0768248140', 'Yes', 'S', 'B', 'S', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-12 07:53:33', 0),
(236, 'VTA_BAD226500', 'L.P.A.S.Ashinshana', '200273802512', '233 A1,Nagoda,Galle', '2002-08-25', '0750507073', '0750507073', 'Yes', 'C', 'B', 'C', '', 'National Certificate - Hotel Operations Multitasker', 'National Certificate - Food and Beverage Associate', '2026-11-12 16:29:12', 0),
(237, 'VTA_BAD570351', 'Bandarigodage Theekshana Divyanjalee', '200672703805', 'Imbulahitiya,Agaliya.', '2006-08-14', '0751514697', '0751514697', 'Yes', 'A', 'A', 'A', '', 'National Diploma - Information & Communication Technology', 'National Diploma - Information & Communication Technology', '2026-11-15 06:53:55', 0),
(238, 'VTA_BAD729197', 'Giguruwa Gamage Shehara Shevindi', '200486001079', 'No.295,Wakwella road, Galle', '2004-12-25', '0763510236', '0763510236', 'Yes', 'B', 'C', 'C', '', 'ICT Technician Online Blended Mode', 'National Certificate - Information and Communication Technology Technician', '2026-11-15 15:32:17', 0),
(239, 'VTA_BAD462477', 'K.L.M.Sandamini', '200285102401', 'Puhulhena,Udalamatta,Galle', '2002-12-16', '0774181289', '0774181289', 'Yes', 'S', 'S', 'F', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Cookery (Commis)', '2026-11-19 08:49:18', 0),
(240, 'VTA_BAD607268', 'Jayakodi Arachchilage Ashan Seemantha Jayakodi', '200625102534', 'No 73/7 Helabagaswewa pemaduwa Anuradhapura', '2006-07-09', '0786949155', '0786949155', 'Yes', 'S', 'S', 'F', 'arts', 'National Certificate - Three Wheeler Technician', 'National Certificate - Motorcycle Technician', '2026-11-20 17:24:44', 0),
(241, 'VTA_BAD780596', 'J.A.Githmi chathmini', '200878401621', 'No 1 delgahawatta poddala', '2008-10-10', '0711738038', '0711738038', 'Yes', 'S', 'S', 'F', '', 'National Certificate - Food and Beverage Associate', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-21 06:41:49', 0),
(242, 'VTA_BAD342029', 'Dewmini Sankalpana', '200755201702', 'Walikatihena,kohomana deniya,poddala', '2007-02-21', '0721548839', '0721548839', 'Yes', 'F', 'S', 'S', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-24 17:01:23', 0),
(243, 'VTA_BAD439282', 'Dumindu chamathka', '200721601586', 'Kirthi ,poddala', '2007-08-03', '0750335107', '0750335107', 'Yes', 'B', 'C', 'F', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Cookery (Commis)', '2026-11-24 17:07:50', 0),
(244, 'VTA_BAD236176', 'A.M.K.Lakmal Aththanayaka', '200626303552', 'No:221 Kasalhilwaththa Narawala, Poddala', '2006-09-19', '0768355158', '0768355158', 'Yes', 'B', 'A', 'B', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Food and Beverage Associate', '2026-11-25 04:54:19', 0),
(245, 'VTA_BAD253686', 'K. Kalpa Gimhana', '200635503110', 'No 292 /A meepawala , poddala', '2006-12-20', '0763795856', '0763795856', 'Yes', 'C', 'A', 'C', 'tech', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Hotel Operations Multitasker', '2026-11-25 07:18:03', 0),
(246, 'VTA_BAD988354', 'M. D. ANURUDDHA THISHAN MADHUBHASHANA', '200711001989', '255/c usgoda kanda, meepawala, poddala', '2007-04-19', '0762139308', '0762139308', 'Yes', 'F', 'C', 'S', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Hotel Operations Multitasker', '2026-11-25 07:24:50', 0),
(247, 'VTA_BAD971142', 'U. J. Akila Gimhna', '200619904438', 'Horakatiya wathth naraval, poddla.', '2006-07-17', '0771966251', '0757707048', 'Yes', 'B', 'A', 'A', 'tech', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Hotel Operations Multitasker', '2026-11-25 11:54:33', 0),
(248, 'VTA_BAD310021', 'E.Isara Madhuwanthi', '199961110217', 'Near the school, Waduwelivitiya/south,Unanvitiya', '1999-04-20', '0764547952', '0764547952', 'Yes', 'C', 'B', 'C', 'arts', 'National Certificate - Preschool Teacher (Early Childhood Development)', 'National Certificate - Software Developer', '2026-11-25 14:11:27', 0),
(249, 'VTA_BAD627080', 'Lahiru lakshan', '200900603710', '422/B thanipol gaha laga batapola', '2009-01-06', '0764216356', '0765316356', 'No', '', '', '', '', 'National Certificate - Hotel Operations Multitasker', 'National Certificate - Professional Cookery (Commis)', '2026-11-25 17:30:01', 0),
(250, 'VTA_BAD515758', 'S.L.A Hasini Kaveesha Dhananjani', '200665104329', 'No.70/Jarman Harithagama,Karankatiya,Pilana,\r\nWanchawala', '2006-05-30', '0774681249', '0777654743', 'No', '', '', '', '', 'National Certificate - Preschool Teacher (Early Childhood Development)', '', '2026-11-26 11:26:17', 0),
(251, 'VTA_BAD286080', 'P. K. T. Punsara Gimhan', '200530000938', '300/1 Mulana Narawala Poddala', '2005-10-26', '0763628480', '0763628480', 'Yes', 'C', 'S', 'S', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-26 13:18:03', 0),
(252, 'VTA_BAD188051', 'K.G.A.Lakindu Tharaka Udayapala', '200919804429', '210/1 Dehaththawaththa Aluth Ihala Mapalagama (Centrel)', '2009-07-16', '0766835998', '0766835998', 'Yes', 'C', 'C', 'S', 'commerce', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-11-26 14:26:43', 0),
(253, 'VTA_BAD726295', 'H.K.Navindu Theekshana', '200625902686', '144/A, Dangaha waththa, Katuwana road, Middeniya.', '2006-09-15', '0706170608', '0706170608', 'Yes', 'A', 'A', 'B', '', 'National Certificate - Software Developer', 'National Certificate - Multimedia Designing Associate', '2026-11-27 05:00:59', 0),
(254, 'VTA_BAD648812', 'A.H.G Ashan chathuranga', '200827305041', '228/A Kahadendala \'Kahaduwa', '2026-11-29', '0770110387', '0770110387', 'No', '', '', '', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-11-28 14:17:35', 0),
(255, 'VTA_BAD197023', 'K shanika udayangani kaushalya', '199580704506', 'No, 151/ galagoda, kuleegoda, ambalangoda', '1995-11-02', '0767974219', '0767974219', 'No', '', '', '', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-29 11:00:05', 0),
(256, 'VTA_BAD948183', 'D.G Dasin dinlaka', '200731400183', '364/3/A, kategoda ,udugama .', '2007-11-09', '0767310514', '0767310514', 'Yes', 'C', 'C', 'B', '', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', 'National Certificate - Professional Baker/Commis (Pastry & Bakery)', '2026-11-30 16:56:34', 0),
(257, 'VTA_BAD611698', 'M.G.D.Kariyawasam', '200336511650', 'No:456/B Kalukandawaththa Thalgasyaya Akmeemana', '2003-12-30', '0778416932', '0778416932', 'Yes', 'S', 'S', 'F', '', 'National Certificate - Professional Cookery (Commis)', 'National Certificate - Professional Cookery (Commis)', '2026-12-02 16:27:44', 0);

-- --------------------------------------------------------

--
-- Table structure for table `success_stories`
--

CREATE TABLE `success_stories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `contact_details` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `success_stories`
--

INSERT INTO `success_stories` (`id`, `name`, `position`, `company_name`, `description`, `image_path`, `contact_details`, `youtube_url`, `course_id`, `is_active`, `created_at`) VALUES
(16, 'Punsara Samindika', 'Web Developer', 'ADDRA Web Solution Company', 'I’m Punsara Samindika, a Web Developer at ADDRA Web Solution Company and a Software Developer student at NVTI Baddegama. I create modern, responsive, and user-friendly websites.', NULL, '', 'https://youtu.be/niU1uKqBT-0', 1, 1, '2025-11-14 05:12:57'),
(18, 'Thisara Madhusanka', 'Senior Web Developer', 'ADDRA Web Solution Company', 'I was part of the 2023 Software Developer batch at NVTI Baddegama. My journey began with very little knowledge about software development, but this course completely transformed my career! The lessons were practical, the teachers were supportive, and the learning environment was amazing. Thanks to this program, I’m now working as a Senior Web Developer and UI/UX Designer. It was truly a wonderful experience that I’ll always be grateful for. Highly recommended!', 'uploads/success_stories/691740278e21e_profille image.png', 'contact.thisara@gmail.com', '', 1, 1, '2025-11-14 14:43:51'),
(27, 'Chamika Karunarathna', 'Software Engineer', 'Sanmark Solutions Pvt Ltd', 'I’m Chamika Karunarathna, a passionate Software Engineer currently working at SANMARK Web Solution Company. I specialize in building modern, user-friendly, and efficient software and web applications.\\r\\n\\r\\nMy journey in IT began at NVTI Baddegama, where I completed the Software Developer Course (2022 Batch) under the guidance of Instructor E.A.R. Lakshman, whose mentorship played a key role in shaping my career path. His support and training helped me build a strong foundation in programming and problem-solving', 'uploads/success_stories/6918a1044e175_c.jpg', '', '', 1, 1, '2025-11-15 15:49:24'),
(28, 'Dimuthu Punsara', 'Software Developer', 'RightMo Web Solutions Pvt Ltd', 'My name is Dimuthu Punsara, and I’m a Software Engineer who believes in building smart and meaningful digital experiences. My foundation in the tech world was shaped at NVTI Baddegama, where I studied Software Development in the 2022 batch. Learning under Instructor E.A.R. Lakshman gave me the confidence, knowledge, and direction to grow in this field. Today, I’m focused on turning ideas into working solutions—clean code, strong logic, and continuous improvement guide my work every day.', 'uploads/success_stories/6918a3252b4ff_d.jpg', '', '', 1, 1, '2025-11-15 15:58:29'),
(30, 'Ravindu Shehan', 'Software Developer', 'RightMo Web Solutions Pvt Ltd', 'I’m Ravindu Shehan, a committed Software Engineer in RightMo Web Solutions Pvt Ltd with a strong interest in creating modern and efficient digital solutions. My journey in IT began at NVTI Baddegama, where I completed the Software Developer Course (2022 Batch) under the expert guidance of Instructor E.A.R. Lakshman. His support and mentorship played a major role in shaping my technical skills and career direction. Today, I focus on building reliable, user-centered applications and continuously learning new technologies to stay ahead in the software industry.', 'uploads/success_stories/6918a6f23000f_s.jpg', '', '', 1, 1, '2025-11-15 16:14:42'),
(31, 'Chamudi Chathurini', 'Intern Software Engineer ', 'Eutech Cybernetic Pvt Ltd', 'I am Chamudi Chathurini, currently interning as a software engineer at Eutech Cybernetic Pvt Ltd, where I contribute to cutting-edge projects in automation and sustainability. My foundation in software development Course 2023 batch at NVTI Baddegama, under the mentorship of Instructor E.A.R. Lakshman. His guidance was instrumental in shaping my understanding of the IT field. I am now eager to apply my skills and knowledge to drive innovation and growth in the software industry.', 'uploads/success_stories/692043fa7bf2f_691c7bc7b26bd_21ee50a9-0a4b-4b73-af50-7fb5375f8734.jpeg', 'infor.chamudi@gmail.com', '', 0, 1, '2025-11-18 13:59:35'),
(32, 'Hansika Piyumali', 'Intern Software Engineer', 'Eutech Cybernetic Pvt Ltd', 'I am currently working as a Software Engineering Intern at Eutech Cybernetic Pvt Ltd, contributing to projects focused on automation and sustainability. My IT journey began with the Software Development course (2023 batch) at NVTI Baddegama, where I learned under the guidance of Instructor E.A.R. Lakshman, whose mentorship strongly shaped my technical foundation. It has been a truly wonderful experience that I’ll always be grateful for, and I highly recommend it. I am now eager to broaden my skills and contribute to meaningful advancements in the software industry.', 'uploads/success_stories/6920444c86beb_691d4d7aadfba_WhatsApp Image 2025-11-18 at 19.02.59.jpeg', '', '', 0, 1, '2025-11-19 04:54:18'),
(34, 'Dias Vihanga Nileesha', 'Music Producer ', 'Evolab Media', 'I am Vihanga Nileesha Dias, a Sri Lankan creative entrepreneur and the founder of Evolab Media, where I work as a music producer, director, actor, and scriptwriter. My journey in the multimedia field began in 2020, when I mpleted the Multimedia Course at NVTI Baddegama. I was fortunate to learn under the guidance of Mr. Indika Jagoda, whose mentorship played a defining role in shaping my career. His support, discipline, and belief in my potential built the foundation for everything I have achieved today Over the years, I have expanded my creative vision into a group of successful production houses nEvolab Media, Content Ministry, and Overduze.Each brand reflects my passion for storytelling, visual creativity, and high-quality multimedia production.Today, when people ask who runs the best multimedia production house in Sri Lanka, I am proud that my name—Vihanga Nileesha Dias—and my brands are part of that conversation. My goal is to elevate Sri Lankan multimedia to new heights by delivering innovation, originality, and world-class creative work. Above all, I remain deeply grateful to Indika Jagoda sir, because none of this would have been possible without him. His guidance shaped my path, corrected my mistakes, and pushed me forward to become the person I am today.', 'uploads/success_stories/6927c7c969d52_WhatsApp Image 2025-11-27 at 08.29.47_fe32b5ed.jpg', '0764328819', 'https://youtube.com/@evolab7456?si=OHklLvBs3M1YwMVv', 0, 1, '2025-11-25 01:28:40'),
(35, 'R.P. Sanuri Umeshika Weerasiri ', ' Video editor and Student ', ' Freelancer , University College of Rathmalana ', 'I’m Sanuri Umeshika Weerasiri, and the turning point in my life began when I stepped into the field of Multimedia Design. Guided by Mr. Indika Jagoda, I’ve not only gained subject knowledge but also learned how to grow creatively and shape my identity as a designer. I began my journey in 2024 as a student of the Multimedia Designer Programme (NVQ Level 4) at Baddegama NVTI and I am currently continuing my higher education in the same field at the University College of Rathmalana through distance learning. I confidently recommend this course, as it provides one of the best foundations to build a strong and creative future in multimedia.', 'uploads/success_stories/692534ed17bae_ssss.jpg', '0760919624', '', 0, 1, '2025-11-25 03:56:58'),
(36, 'Sachithra Chathuranga', 'Art Assistant ', '', 'My name is Sachithra Chaturanga. I am studying Multimedia at NVTI, Baddegama in 2023, when I had no idea what to do. But during the course, Dr. Indika Jagoda, who was teaching me the course, saw something special in me, and he referred me to one of the most senior art directors in Sri Lanka, Lal Harindranath. After that, everything in my life changed completely and today I am working in the film industry as an assistant art director. I am also currently working in the art department in Sri Lankan and foreign films. It must be said that the multimedia course as well as the guidance of the teacher, Indika Jagoda, has helped me to get to where I am today.', 'uploads/success_stories/69257fdff0e01_WhatsApp Image 2025-11-25 at 15.36.49_619f6c56.jpg', 'Sachithra.chathuranga100@gmail.com', '', 0, 1, '2025-11-25 04:13:01'),
(37, 'Yasas Bimsara Kodithuwakku ', 'Video Editor ', 'Tv Derana', 'I’m Yasas Kodithuwakku, a passionate Video editer currently working at Tv Derana (Macroentertainment ) Company. I specialize in Video Editer and news video editer ,My journey in media began at NVTI Baddegama, where I completed the Multimedia Degrees Course (2022 Batch) under the guidance of Instructor Indika Jagoda, whose mentorship played a key role in shaping my career path. His support and training helped me build a strong foundation in programming and problem-solving', 'uploads/success_stories/69254d3cb3df8_aaa.jpg', '0779814727', '', 0, 1, '2025-11-25 05:10:39'),
(39, 'Kamiksha Madumitha Nanayakkara', 'Video Editor', 'TV Derana', 'මාධ්‍ය ලෝකය තුළ, එක තත්පරයකින් පුළුවන් සාර්ථකත්වය හෝ අසාර්ථකත්වය තීරණය කරන්න.ඒහිදි සාර්ථකත්වය වෙනුවෙන් උපරිම වටිනාකමක් එකතුකරන මම කමික්ෂ මදුමිත Derana Macroentertainment හි Video  Editor කෙනෙක් විදියට කටයුතු කරනවා. මගේ මාධ්‍ය ගමන ආරම්භ වූයේ NVTI බද්දේගම ආයතනයේ උපදේශක ඉන්දික ජාගොඩ ගුරුතුමාගේ මඟ පෙන්වීම යටතේ Multimedia Designer පාඨමාලාව (2023 Batch) සම්පූර්ණ කිරීමෙන් සහ ඔහුගේ උපදේශකත්වය මගේ වෘත්තීය මාධ්‍ය ගමන ආරම්භයේදී ප්‍රධාන කාර්යභාරයක් ඉටු කළේය. ශ්‍රී ලංකාවේ විශාලතම මාධ්‍යය ජාලයේ සේවයකිරීමට අවශ්‍ය වේගය හා ගුණාත්මකභාවය හා ශක්තිමත් පදනම ගොඩනඟා ගැනීමට මට හැකියාව ඒ තුළින් ලැබිණි. ඒ වගේම පැය ගණනක දර්ශන ඉතා කෙටි කාලයක් තුළ විකාශනයට සුදුසු ඉහළම මට්ටමේ නිර්මාණ බවට පත් කිරීම තුළින් මිලියන ගණනක ප්‍රේක්ෂකයින්ගේ ඇස් ඉවතට ගත නොහැකි ඉන්ද්‍රජාලික මිනිත්තු කිහිපයක් බවට පත් කිරීම මෙම පාඨමාලාවෙන් ඉගෙනගත් වටිනාම දෙයයි.', 'uploads/success_stories/6925db6755e4a_Gemini_Generated_Image_bby6o9bby6o9bby6.png', '075-7369435', '', 10, 1, '2025-11-25 16:37:59'),
(41, 'Sanjana Supun', 'Full-Stack Developer', 'Super Green Plantation Pvt ltd', 'I am Supun, an aspiring Full-Stack Developer currently working at Super Green Plantation Pvt Ltd.The structured training and guidance I received at VTA, especially under the mentorship of Instructor E.A.R. Lakshman, played a key role in strengthening my problem-solving abilities and understanding of the IT field. Working on practical projects helped me gain confidence and real-world exposure. I am now focused on continuously improving my skills and building a successful career in the software industry.', '', '', '', 0, 1, '2026-01-05 16:12:29'),
(42, 'K.H.S.Kawya Geethanjalie', 'Social Media & Content Executive', 'Super Green Plantation (Pvt) Ltd', 'මම කේ.එච්.එස්. කාව්‍යා, බද්දේගම VTA ආයතනයේ 2025 මෘදුකාංග සංවර්ධන (Software Development) කණ්ඩායමේ ශිෂ්‍යාවක් වෙමි. ඊ.ඒ.ආර්. ලක්ෂ්මන් මහතාගේ සුවිශේෂී මගපෙන්වීම යටතේ, තොරතුරු තාක්ෂණය පිළිබඳ පුළුල් පදනමක් ලබා ගැනීමට මට හැකි විය. මූලික විෂය නිර්දේශයට අමතරව,Course එකේ පටන්ගැන්මේ දී ම MS Word සහ Excel සහ PowerPoint පිළිබඳ අත්‍යවශ්‍ය දැනුම මෙන්ම ප්‍රධාන වශයෙන් Web, Desktop සහ Android මෘදුකාංග සංවර්ධනය පිළිබඳව ද එතුමා අපට ගැඹුරු පුහුණුවක් ලබා දුන්නේය....තාක්ෂණික කුසලතාවලට එහා ගිය, මෙම ක්ෂේත්‍රයේ සාර්ථක වෘත්තීය ගමනක් සඳහා අත්‍යවශ්‍ය වන සමාජ සබඳතා සහ වෘත්තීය ජාලකරණයේ (Professional Networking) වැදගත්කම අපගේ උපදේශකවරයා නිරන්තරයෙන් අවධාරණය කළේය. ඒ මහතා ගේ මගපෙන්වීම නිසා අපගේ කණ්ඩායම Course එක අවසානයේ පවුලක් මෙන් සමීප විය....දැනට මම කරාපිටිය Super Green Plantation (Pvt) Ltd ප්‍රධාන කාර්යාලයේ සේවය කරමි. එහිදී මගේ ප්‍රධාන වගකීම වන්නේ සමාජ මාධ්‍ය කළමනාකරණයයි. මෙයට Facebook සහ Instagram,etc.ගිණුම් නිර්මාණය කිරීම සහ පවත්වාගෙන යාම, අන්තර්ගතයන් (Content) නිර්මාණය කිරීම සහ ප්‍රචාරණ කටයුතු (Boosting) සිදු කිරීම ඇතුළත් වේ. එසේම එම්.එස්. වර්ඩ් භාවිතයෙන් සංකීර්ණ ලේඛන සහ පෝරම නිර්මාණය කිරීම ද මම සිදු කරමි. මීට අමතරව, වෙබ් තාක්ෂණය පිළිබඳ මගේ දැනුම තවදුරටත් වර්ධනය කරගන්නා අතරතුර, ආයතනයේ වෙබ් අඩවිය සහ පද්ධති සම්බන්ධ කටයුතුවලදී ජ්‍යෙෂ්ඨ තොරතුරු තාක්ෂණ නිලධාරියාට සහය වීමට ද මම මගේ දැනුම භාවිතා කරමි. මගේ අවසාන අරමුණ වන්නේ තොරතුරු තාක්ෂණ ක්ෂේත්‍රයේ විවිධ අංශ පිළිබඳ ප්‍රවීණත්වයක් ලබා ගනිමින්, බහුවිධ දක්ෂතා සහිත වෘත්තිකයෙකු ලෙස සාර්ථක ගමනක් යාමයි. මගේ අනාගතය හැඩගැස්වීම පිළිබඳව බද්දේගම VTA ආයතනයට,Software Developer පාඨමාලාවට සහ මගේ උපදේශකවරයාට මගේ හෘදයාංගම ස්තුතිය පිරිනමමි.', 'uploads/success_stories/6967cd7bb20ce_696115ba1a9b3_PixelBin-AI-Editor-1767967146527 (233).png', '0761884189', '', 0, 1, '2026-01-09 14:50:34'),
(45, 'A. N. N Desilva', 'Full-Stack Developer', 'Prime Evoke Private Limited', 'Working as a Full-Stack Developer at Prime Evoke Private Limited has been a rewarding journey, and a major foundation for this was built during my time at VTA. The comprehensive and structured training curriculum, coupled with invaluable mentorship from Instructor E. A. R. Lakshman, significantly sharpened my technical expertise and problem-solving capabilities. The emphasis on practical, hands-on projects gave me the industry exposure and confidence required to tackle real-world development challenges. I remain committed to continuous learning and advancing my career in the software engineering industry.', 'uploads/success_stories/6adf98d4a7ff0_6adb3fc9c96cd_1000006303.jpg', '0742947980', '', 0, 1, '2026-10-23 11:06:49'),
(46, 'Ravindu Abeysekara', 'IT Coordinator & System Maintainer', 'Richerd Pieris Distributor (Arpico) (Pvt) Ltd', 'I\\\'m Ravindu Abeysekara, currently working as an IT Coordinator & System Maintainer at Richard Pieris Distributors (Pvt) Ltd, covering Katukurunda and Kalutara Centers.My journey in IT began at NVTI Baddegama, where I completed the Software Developer Course NVQ Level 4 (2025 Batch). The practical knowledge and guidance I received helped me build a strong foundation in programming and system maintenance.I am proud to say that I was also a member of the development team who developed this official website - http://nvtibaddegama.site. I would like to express my special gratitude to our instructor, Mr. E.A.R. Lakshman. He always guides us properly, closely monitors our work and gets things done perfectly. He also organizes valuable workshops by inviting industry professionals from outside, giving us real-world exposure. He is always there to provide us with great support and motivation.I am truly grateful to NVTI Baddegama for the support and training that shaped my career path.', 'uploads/success_stories/6adf989f773f0_6adece47284d2_FB_IMG_1788539691881.jpg', 'infor.abeysekara@gmail.com', '', 0, 1, '2026-10-26 03:51:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `serviceid` (`serviceid`);

--
-- Indexes for table `course`
--
ALTER TABLE `course`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `course_no` (`course_no`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `itemno` (`itemno`),
  ADD KEY `idx_itemno` (`itemno`),
  ADD KEY `idx_lab` (`lab_id`),
  ADD KEY `idx_type` (`equipment_type_id`),
  ADD KEY `idx_serial` (`serial_no`),
  ADD KEY `idx_equipment_office` (`office_id`),
  ADD KEY `idx_equipment_office_id` (`office_id`);

--
-- Indexes for table `equipment_documents`
--
ALTER TABLE `equipment_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `equipment_id` (`equipment_id`);

--
-- Indexes for table `equipment_maintenance`
--
ALTER TABLE `equipment_maintenance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_equipment` (`equipment_id`),
  ADD KEY `idx_date` (`maintenance_date`);

--
-- Indexes for table `equipment_qr`
--
ALTER TABLE `equipment_qr`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipment_id` (`equipment_id`),
  ADD UNIQUE KEY `qr_token` (`qr_token`);

--
-- Indexes for table `equipment_types`
--
ALTER TABLE `equipment_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_code` (`type_code`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_assignment` (`staff_id`,`course_no`),
  ADD KEY `idx_staff_id` (`staff_id`),
  ADD KEY `idx_course_no` (`course_no`);

--
-- Indexes for table `instructor_labs`
--
ALTER TABLE `instructor_labs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_staff_lab_course` (`staff_id`,`lab_id`,`course_no`),
  ADD KEY `idx_staff` (`staff_id`),
  ADD KEY `idx_lab` (`lab_id`),
  ADD KEY `idx_course` (`course_no`);

--
-- Indexes for table `labs`
--
ALTER TABLE `labs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lab_code` (`lab_code`),
  ADD KEY `idx_labs_course_no` (`course_no`);

--
-- Indexes for table `mail_settings`
--
ALTER TABLE `mail_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_course_module` (`course_id`);

--
-- Indexes for table `offices`
--
ALTER TABLE `offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_office_code` (`office_code`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_id` (`staff_id`),
  ADD UNIQUE KEY `service_id` (`service_id`),
  ADD KEY `idx_position` (`position`);

--
-- Indexes for table `staff_offices`
--
ALTER TABLE `staff_offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_staff_office` (`staff_id`,`office_id`),
  ADD KEY `idx_staff_offices_staff` (`staff_id`),
  ADD KEY `idx_staff_offices_office` (`office_id`);

--
-- Indexes for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `success_stories`
--
ALTER TABLE `success_stories`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `course`
--
ALTER TABLE `course`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `course_categories`
--
ALTER TABLE `course_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `equipment_documents`
--
ALTER TABLE `equipment_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `equipment_maintenance`
--
ALTER TABLE `equipment_maintenance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `equipment_qr`
--
ALTER TABLE `equipment_qr`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `equipment_types`
--
ALTER TABLE `equipment_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `instructor_labs`
--
ALTER TABLE `instructor_labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `mail_settings`
--
ALTER TABLE `mail_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=274;

--
-- AUTO_INCREMENT for table `offices`
--
ALTER TABLE `offices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `staff_offices`
--
ALTER TABLE `staff_offices`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=258;

--
-- AUTO_INCREMENT for table `success_stories`
--
ALTER TABLE `success_stories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `equipment`
--
ALTER TABLE `equipment`
  ADD CONSTRAINT `equipment_ibfk_1` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`),
  ADD CONSTRAINT `equipment_ibfk_2` FOREIGN KEY (`equipment_type_id`) REFERENCES `equipment_types` (`id`),
  ADD CONSTRAINT `fk_equipment_office` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `equipment_documents`
--
ALTER TABLE `equipment_documents`
  ADD CONSTRAINT `equipment_documents_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `equipment_maintenance`
--
ALTER TABLE `equipment_maintenance`
  ADD CONSTRAINT `equipment_maintenance_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `equipment_qr`
--
ALTER TABLE `equipment_qr`
  ADD CONSTRAINT `equipment_qr_ibfk_1` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `instructor_courses`
--
ALTER TABLE `instructor_courses`
  ADD CONSTRAINT `fk_instructor_course` FOREIGN KEY (`course_no`) REFERENCES `course` (`course_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_instructor_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `instructor_labs`
--
ALTER TABLE `instructor_labs`
  ADD CONSTRAINT `fk_instructor_labs_course` FOREIGN KEY (`course_no`) REFERENCES `course` (`course_no`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_instructor_labs_lab` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_instructor_labs_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `modules`
--
ALTER TABLE `modules`
  ADD CONSTRAINT `modules_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `course` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `staff_offices`
--
ALTER TABLE `staff_offices`
  ADD CONSTRAINT `fk_staff_offices_office` FOREIGN KEY (`office_id`) REFERENCES `offices` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_staff_offices_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
