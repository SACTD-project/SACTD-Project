-- SACTD Public Site Tables Migration
-- Adds database-driven tables for site settings, departments, testimonials, countries, stats, hero slides, and downloads.
-- Run once against the SACTD database.

CREATE TABLE IF NOT EXISTS site_settings (
    id TINYINT UNSIGNED NOT NULL PRIMARY KEY,
    site_name VARCHAR(200) NOT NULL DEFAULT 'South Asian Centre for Teacher Development',
    site_short VARCHAR(20) NOT NULL DEFAULT 'SACTD',
    site_tagline VARCHAR(200) NOT NULL DEFAULT 'UNESCO Category 2 Centre · Meepe, Sri Lanka',
    site_sub VARCHAR(200) NOT NULL DEFAULT 'Educational Research Center – UNESCO Category 2',
    site_phone VARCHAR(50) NOT NULL DEFAULT '+94 11 760 1357',
    site_phone_raw VARCHAR(50) NOT NULL DEFAULT '+94117601357',
    site_email VARCHAR(100) NOT NULL DEFAULT 'info@sactd.edu.lk',
    site_address VARCHAR(200) NOT NULL DEFAULT 'Meepe, Sri Lanka',
    site_map VARCHAR(500) NOT NULL DEFAULT 'https://www.google.com/maps?q=Meepe,Sri+Lanka',
    site_fb VARCHAR(200) NOT NULL DEFAULT 'https://www.facebook.com/sactd.lk',
    prospectus_url VARCHAR(500) NOT NULL DEFAULT 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf',
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_settings (id) VALUES (1) ON DUPLICATE KEY UPDATE id = VALUES(id);

-- Departments / training areas table
CREATE TABLE IF NOT EXISTS departments (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    blurb TEXT NOT NULL,
    icon VARCHAR(50) NOT NULL DEFAULT 'book',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO departments (slug, name, blurb, icon, sort_order) VALUES
('inclusive', 'Inclusive Education', 'Equip every teacher to support diverse learners, including children with special educational needs.', 'heart', 1),
('digital', 'Digital & Blended Learning', 'Build competence in online, offline and multilingual digital learning resources.', 'monitor', 2),
('pedagogy', 'Pedagogy & Curriculum', 'Modern, learner-centred teaching methods, assessment and curriculum design.', 'book', 3),
('leadership', 'Teacher Leadership & Policy', 'Prepare educators for school leadership, mentoring and education policy roles.', 'users', 4),
('health', 'Health & Wellbeing Education', 'Comprehensive sexuality, health and wellbeing education for schools.', 'shield', 5),
('research', 'Research & Innovation', 'Evidence-based educational research, innovation and knowledge sharing.', 'flask', 6)
ON DUPLICATE KEY UPDATE slug = VALUES(slug);

-- Headline stats table
CREATE TABLE IF NOT EXISTS site_stats (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    value VARCHAR(50) NOT NULL,
    label VARCHAR(100) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_stats (value, label, sort_order) VALUES
('UNESCO', 'Category 2 Centre', 1),
('8', 'Member Countries', 2),
('10+', 'Years of expertise', 3),
('12.9M+', 'Teachers in SAARC region', 4)
ON DUPLICATE KEY UPDATE value = VALUES(value);

-- Member countries table
CREATE TABLE IF NOT EXISTS site_countries (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_countries (name, sort_order) VALUES
('Afghanistan', 1),
('Bangladesh', 2),
('Bhutan', 3),
('India', 4),
('Maldives', 5),
('Nepal', 6),
('Pakistan', 7),
('Sri Lanka', 8)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Testimonials table
CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    quote TEXT NOT NULL,
    name VARCHAR(100) NOT NULL,
    meta VARCHAR(100) NOT NULL DEFAULT '',
    stars TINYINT UNSIGNED NOT NULL DEFAULT 5,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO testimonials (quote, name, meta, stars, is_active, sort_order) VALUES
('The problem-based learning workshop completely changed how I plan my lessons. My students now ask better questions and work together far more than before.', 'Participant, PBL Seminar 2025', 'Secondary school teacher', 5, 1, 1),
('The inclusive education programme gave me practical strategies I could use in class the very next day. The trainers were knowledgeable and supportive.', 'Participant, Inclusive Education', 'Primary school teacher', 5, 1, 2),
('As a teacher educator, the digital and blended learning diploma helped me redesign my own courses and support teachers in my district.', 'Participant, Digital & Blended Learning', 'Teacher educator', 5, 1, 3)
ON DUPLICATE KEY UPDATE quote = VALUES(quote);

-- Hero slides table
CREATE TABLE IF NOT EXISTS hero_slides (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    tag VARCHAR(100) NOT NULL DEFAULT '',
    title VARCHAR(200) NOT NULL,
    text TEXT NOT NULL,
    image VARCHAR(500) NOT NULL DEFAULT '',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO hero_slides (tag, title, text, image, sort_order, is_active) VALUES
('UNESCO Category 2 Centre', 'Welcome to the South Asian Centre for Teacher Development', 'A regional centre dedicated to transforming teacher education across South Asia, contributing to Sustainable Development Goal 4.', 'assets/img/hero-1.jpg', 1, 1),
('Regional Training', 'Advancing Teacher Development Across South Asia', 'Localised, high-quality teacher training that empowers educators through accessible, interactive and multilingual learning.', 'assets/img/hero-2.jpg', 2, 1),
('A decade of expertise', 'Building Partnerships for Quality Education', 'Working with member countries, universities and development partners to strengthen teaching and learning across the region.', 'assets/img/hero-3.jpg', 3, 1),
('Research & Innovation', 'Evidence-Based Teacher Professional Development', 'Research, seminars and workshops that turn evidence into better classroom practice for every learner.', 'assets/img/hero-4.jpg', 4, 1)
ON DUPLICATE KEY UPDATE tag = VALUES(tag);

-- Downloads table
CREATE TABLE IF NOT EXISTS site_downloads (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    file_url VARCHAR(500) NOT NULL,
    type VARCHAR(20) NOT NULL DEFAULT 'PDF',
    sort_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO site_downloads (title, file_url, type, sort_order, is_active) VALUES
('SACTD Prospectus 2026', 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf', 'PDF', 1, 1)
ON DUPLICATE KEY UPDATE title = VALUES(title);