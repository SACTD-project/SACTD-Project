-- SACTD Live Site Content Migration - Part 3: Projects, Downloads, Pages
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
USE `sactd_db`;

INSERT INTO `projects` (`title`, `excerpt`, `categories`, `image`, `link`, `sort_order`, `is_active`) VALUES
  ('SACTD Partners with SLFPA to Advance Knowledge of Special Education Teachers in Inclusive Sexuality and Reproductive Health Education', 'Conferences · Events · Marketing · Meetings · Programme', 'Conferences, Events, Marketing, Meetings, Programme', 'assets/img/event-1.jpg', 'https://sactd.edu.lk/project/sactd-partner-with-slfpa/', 1, 1),
  ('SACTD UNESCO Category 2 Centre and Zikura International College, Maldives Explore Strategic Partnership for Teacher Capacity and Institutional Development', 'Meetings', 'Meetings', 'assets/img/event-2.jpg', 'https://sactd.edu.lk/project/sactd-unesco-category-2-centre-and-zikura-international-college-maldives-explore-strategic-partnership-for-teacher-capacity-and-institutional-development/', 2, 1),
  ('Nine Pakistani Education Institutions Engage with SACTD', 'Conferences · Events · Marketing · Meetings', 'Conferences, Events, Marketing, Meetings', 'assets/img/event-3.jpg', 'https://sactd.edu.lk/project/nine-pakistani-education-institutions-engage-with-sactd/', 3, 1),
  ('SACTD UNESCO C2C Renewal & Endowed Chair Ceremony', 'Branding · Events · Programme', 'Branding, Events, Programme', 'assets/img/event-4.jpg', 'https://sactd.edu.lk/project/sactd-unesco-c2c-renewal-and-endowed-chair-ceremony/', 4, 1);

INSERT INTO `site_pages` (`slug`, `title`, `content`, `meta_description`, `sort_order`, `is_active`) VALUES
  ('about', 'About SACTD', 'The South Asian Centre for Teacher Development (SACTD) is a UNESCO Category 2 Centre located in Meepe, Sri Lanka. Established under the auspices of UNESCO and the Government of Sri Lanka, SACTD is committed to enhancing teacher education across South Asia. Our mission aligns with Sustainable Development Goal 4, focusing on inclusive, equitable, and quality education for all.', 'About SACTD - UNESCO Category 2 Centre in Meepe, Sri Lanka', 1, 1),
  ('contact', 'Contact SACTD', 'Get in touch with the South Asian Centre for Teacher Development. Phone: +94-117601353 / +94-117601357. Email: info@sactd.edu.lk. Address: Meepe, Padukka, Sri Lanka. Hours: Mon – Fri 8:30am – 4:30pm.', 'Contact SACTD - Phone, Email, Address, Location', 2, 1),
  ('programmes', 'Programmes & Academic Calendar', 'SACTD offers certificate, diploma, higher diploma, and short courses for teacher trainers across South Asia. Academic Calendar 2025 includes workshops, surveys, and training programmes.', 'SACTD Programmes and Academic Calendar', 3, 1),
  ('news', 'News & Events', 'Latest news, events, workshops, and activities from SACTD and its regional network.', 'SACTD News and Events', 4, 1);

SELECT 'Live site content migration complete.' AS message;
