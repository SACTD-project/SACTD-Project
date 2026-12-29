-- SACTD Live Site Content Migration - Part 2: Data
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
USE `sactd_db`;

UPDATE `site_settings` SET
  `site_name` = 'South Asian Centre for Teacher Development',
  `site_short` = 'SACTD',
  `site_tagline` = 'Educational Research Center – UNESCO Category 2',
  `site_sub` = 'UNESCO Category 2 Centre · Meepe, Sri Lanka',
  `site_phone` = '+94 11 760 1357',
  `site_phone_raw` = '+94117601357',
  `site_email` = 'info@sactd.edu.lk',
  `site_address` = 'South Asian Centre for Teacher Development, Meepe, Padukka, Sri Lanka',
  `site_map` = 'https://www.google.com/maps?q=Meepe,Padukka,Sri+Lanka',
  `site_fb` = 'https://www.facebook.com/sactd.lk',
  `site_facebook` = 'https://www.facebook.com/sactd.lk',
  `site_x` = 'https://x.com/SACTD_LK',
  `site_youtube` = 'https://www.youtube.com/@southasiancentreforteacherdeve',
  `site_instagram` = 'https://www.instagram.com/sactd_lk/?hl=en',
  `site_linkedin` = 'https://www.linkedin.com/in/south-asian-centre-for-teacher-development-245248331/',
  `opening_hours` = 'Monday to Friday: 8.30 am – 4.30 pm',
  `site_logo` = 'assets/img/logo.png',
  `site_favicon` = 'images/favicon.png'
WHERE `id` = 1;

UPDATE `hero_slides` SET
  `tag` = 'UNESCO Category 2 Centre',
  `title` = 'South Asian Centre for Teacher Development (SACTD)',
  `text` = 'Educational Research Center – UNESCO Category 2 Centre based in Meepe, Sri Lanka.',
  `image` = 'assets/img/hero-1.jpg',
  `sort_order` = 1,
  `is_active` = 1
WHERE `id` = 1;

UPDATE `hero_slides` SET
  `tag` = 'Regional Training',
  `title` = 'Advancing Teacher Development Across South Asia',
  `text` = 'Localised, high-quality teacher training that empowers educators through accessible, interactive and multilingual learning.',
  `image` = 'assets/img/hero-2.jpg',
  `sort_order` = 2,
  `is_active` = 1
WHERE `id` = 2;

UPDATE `hero_slides` SET
  `tag` = 'A Decade of Expertise',
  `title` = 'Building Partnerships for Quality Education',
  `text` = 'Working with member countries, universities and development partners to strengthen teaching and learning across the region.',
  `image` = 'assets/img/hero-3.jpg',
  `sort_order` = 3,
  `is_active` = 1
WHERE `id` = 3;

UPDATE `hero_slides` SET
  `tag` = 'Research & Innovation',
  `title` = 'Evidence-Based Teacher Professional Development',
  `text` = 'Research, seminars and workshops that turn evidence into better classroom practice for every learner.',
  `image` = 'assets/img/hero-4.jpg',
  `sort_order` = 4,
  `is_active` = 1
WHERE `id` = 4;

UPDATE `site_stats` SET `value` = '12.9M+', `label` = 'Teachers in SAARC region' WHERE `id` = 4;
