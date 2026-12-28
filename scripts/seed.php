<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('This script can only be executed from the command line (CLI).');
}

/**
 * SACTD Database Seeder
 * Seeds all public site tables with initial data so nothing is hard-coded.
 * Safe to run multiple times (idempotent upserts).
 *
 * Usage: php scripts/seed.php
 */

require_once dirname(__DIR__) . '/include/connection.php';

if (!isset($con) || $con->connect_error) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$errors = 0;

echo "SACTD Database Seeder\n";
echo str_repeat('=', 40) . "\n";

// ------------------------------------------------------------------
// 0. Ensure required public site tables exist
// ------------------------------------------------------------------
$tableDefinitions = [
    'site_settings' => "CREATE TABLE IF NOT EXISTS `site_settings` (
        `id` TINYINT UNSIGNED NOT NULL PRIMARY KEY,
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
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'departments' => "CREATE TABLE IF NOT EXISTS `departments` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `slug` VARCHAR(50) NOT NULL UNIQUE,
        `name` VARCHAR(100) NOT NULL,
        `blurb` TEXT NOT NULL,
        `icon` VARCHAR(50) NOT NULL DEFAULT 'book',
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'site_stats' => "CREATE TABLE IF NOT EXISTS `site_stats` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `value` VARCHAR(50) NOT NULL,
        `label` VARCHAR(100) NOT NULL,
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'site_countries' => "CREATE TABLE IF NOT EXISTS `site_countries` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(100) NOT NULL,
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'testimonials' => "CREATE TABLE IF NOT EXISTS `testimonials` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `quote` TEXT NOT NULL,
        `name` VARCHAR(100) NOT NULL,
        `meta` VARCHAR(100) NOT NULL DEFAULT '',
        `stars` TINYINT UNSIGNED NOT NULL DEFAULT 5,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'hero_slides' => "CREATE TABLE IF NOT EXISTS `hero_slides` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `tag` VARCHAR(100) NOT NULL DEFAULT '',
        `title` VARCHAR(200) NOT NULL,
        `text` TEXT NOT NULL,
        `image` VARCHAR(500) NOT NULL DEFAULT '',
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'site_downloads' => "CREATE TABLE IF NOT EXISTS `site_downloads` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `file_url` VARCHAR(500) NOT NULL,
        `type` VARCHAR(20) NOT NULL DEFAULT 'PDF',
        `sort_order` INT UNSIGNED NOT NULL DEFAULT 0,
        `is_active` TINYINT(1) NOT NULL DEFAULT 1,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'job_openings' => "CREATE TABLE IF NOT EXISTS `job_openings` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `title` VARCHAR(200) NOT NULL,
        `department` VARCHAR(120) NOT NULL DEFAULT 'Administration',
        `location` VARCHAR(120) NOT NULL DEFAULT 'Meepe, Padukka, Sri Lanka',
        `employment_type` VARCHAR(50) NOT NULL DEFAULT 'Full-time',
        `closing_date` DATE DEFAULT NULL,
        `description` TEXT NOT NULL,
        `status` ENUM('open','draft','closed') NOT NULL DEFAULT 'open',
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'job_applications' => "CREATE TABLE IF NOT EXISTS `job_applications` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `job_id` INT UNSIGNED NOT NULL,
        `applicant_name` VARCHAR(150) NOT NULL,
        `applicant_email` VARCHAR(150) NOT NULL,
        `applicant_phone` VARCHAR(50) DEFAULT NULL,
        `cover_note` TEXT DEFAULT NULL,
        `cv_path` VARCHAR(255) DEFAULT NULL,
        `status` ENUM('new','shortlisted','reviewed','rejected') NOT NULL DEFAULT 'new',
        `applied_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",

    'activity_log' => "CREATE TABLE IF NOT EXISTS `activity_log` (
        `id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        `actor` VARCHAR(100) NOT NULL,
        `action` VARCHAR(60) NOT NULL,
        `object_type` VARCHAR(60) NOT NULL,
        `description` VARCHAR(500) NOT NULL,
        `ip_address` VARCHAR(45) DEFAULT NULL,
        `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
];

echo "[0/10] Ensuring required tables exist...\n";
foreach ($tableDefinitions as $tableName => $ddl) {
    if (!$con->query($ddl)) {
        $errors++;
        echo "  ✗ Error creating table `$tableName`: " . $con->error . "\n";
    }
}

// Ensure login-required columns exist on `staff` table (if `staff` table exists)
$staffCheck = $con->query("SHOW TABLES LIKE 'staff'");
if ($staffCheck && $staffCheck->num_rows > 0) {
    $staffColumns = [
        'nic'           => 'VARCHAR(15) DEFAULT NULL',
        'contact_no'    => 'VARCHAR(15) DEFAULT NULL',
        'email'         => 'VARCHAR(100) DEFAULT NULL',
        'gender'        => 'VARCHAR(10) DEFAULT NULL',
        'password'      => 'VARCHAR(255) DEFAULT NULL',
        'profile_photo' => 'VARCHAR(255) DEFAULT NULL',
        'login_status'  => 'TINYINT(1) DEFAULT 0',
        'course_no'     => 'INT(11) DEFAULT NULL',
    ];
    foreach ($staffColumns as $col => $def) {
        $colCheck = $con->query("SHOW COLUMNS FROM `staff` LIKE '$col'");
        if ($colCheck && $colCheck->num_rows === 0) {
            if (!$con->query("ALTER TABLE `staff` ADD COLUMN `$col` $def")) {
                $errors++;
                echo "  ✗ Error adding `staff`.`$col`: " . $con->error . "\n";
            }
        }
    }
}
echo "  ✓ Tables verified.\n";

// ------------------------------------------------------------------
// 1. Site Settings
// ------------------------------------------------------------------
echo "[1/10] Seeding site_settings...\n";
$siteSettings = [
    'site_name'      => 'South Asian Centre for Teacher Development',
    'site_short'     => 'SACTD',
    'site_tagline'   => 'UNESCO Category 2 Centre · Meepe, Padukka, Sri Lanka',
    'site_sub'       => 'Educational Research Center – UNESCO Category 2',
    'site_phone'     => '+94 11 760 1357',
    'site_phone_raw' => '+94117601357',
    'site_email'     => 'info@sactd.edu.lk',
    'site_fb'        => 'https://www.facebook.com/sactd.lk',
    'site_address'   => 'Meepe, Padukka, Sri Lanka',
    'site_map'       => 'https://www.google.com/maps?q=Meepe,Padukka,Sri+Lanka',
    'prospectus_url' => 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf',
];

$cols = array_keys($siteSettings);
$values = array_values($siteSettings);
$placeholders = implode(', ', array_fill(0, count($cols), '?'));
$updateParts = array_map(static function (string $col): string {
    return "`$col` = VALUES(`$col`)";
}, $cols);
$types = str_repeat('s', count($cols));

$sql = "INSERT INTO site_settings (id, " . implode(', ', $cols) . ")
        VALUES (1, $placeholders)
        ON DUPLICATE KEY UPDATE " . implode(', ', $updateParts);
$stmt = $con->prepare($sql);
if ($stmt) {
    $stmt->bind_param($types, ...$values);
    if ($stmt->execute()) {
        echo "  ✓ Site settings seeded.\n";
    } else {
        $errors++;
        echo "  ✗ Error: " . $stmt->error . "\n";
    }
    $stmt->close();
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 2. Departments
// ------------------------------------------------------------------
echo "[2/10] Seeding departments...\n";
$departments = [
    ['inclusive',  'Inclusive Education',         'Equip every teacher to support diverse learners, including children with special educational needs.', 'heart',   1],
    ['digital',    'Digital & Blended Learning',  'Build competence in online, offline and multilingual digital learning resources.',                     'monitor', 2],
    ['pedagogy',   'Pedagogy & Curriculum',       'Modern, learner-centred teaching methods, assessment and curriculum design.',                          'book',    3],
    ['leadership', 'Teacher Leadership & Policy', 'Prepare educators for school leadership, mentoring and education policy roles.',                       'users',   4],
    ['health',     'Health & Wellbeing Education','Comprehensive sexuality, health and wellbeing education for schools.',                                 'shield',  5],
    ['research',   'Research & Innovation',       'Evidence-based educational research, innovation and knowledge sharing.',                               'flask',   6],
];

$stmt = $con->prepare(
    "INSERT INTO departments (slug, name, blurb, icon, sort_order) VALUES (?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE name = VALUES(name), blurb = VALUES(blurb), icon = VALUES(icon), sort_order = VALUES(sort_order)"
);
if ($stmt) {
    $ok = true;
    foreach ($departments as $dept) {
        $stmt->bind_param('ssssi', ...$dept);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Departments seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 3. Site Stats
// ------------------------------------------------------------------
echo "[3/10] Seeding site_stats...\n";
$stats = [
    [1, 'UNESCO', 'Category 2 Centre',        1],
    [2, '8',      'Member Countries',         2],
    [3, '10+',    'Years of expertise',       3],
    [4, '12.9M+', 'Teachers in SAARC region', 4],
];

$stmt = $con->prepare(
    "INSERT INTO site_stats (id, value, label, sort_order) VALUES (?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE value = VALUES(value), label = VALUES(label), sort_order = VALUES(sort_order)"
);
if ($stmt) {
    $ok = true;
    foreach ($stats as $s) {
        $stmt->bind_param('issi', ...$s);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Site stats seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 4. Site Countries
// ------------------------------------------------------------------
echo "[4/10] Seeding site_countries...\n";
$countries = [
    [1, 'Afghanistan', 1],
    [2, 'Bangladesh',  2],
    [3, 'Bhutan',      3],
    [4, 'India',       4],
    [5, 'Maldives',    5],
    [6, 'Nepal',       6],
    [7, 'Pakistan',    7],
    [8, 'Sri Lanka',   8],
];

$stmt = $con->prepare(
    "INSERT INTO site_countries (id, name, sort_order) VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE name = VALUES(name), sort_order = VALUES(sort_order)"
);
if ($stmt) {
    $ok = true;
    foreach ($countries as $c) {
        $stmt->bind_param('isi', ...$c);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Countries seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 5. Testimonials
// ------------------------------------------------------------------
echo "[5/10] Seeding testimonials...\n";
$testimonials = [
    [1, 'The problem-based learning workshop completely changed how I plan my lessons. My students now ask better questions and work together far more than before.', 'Participant, PBL Seminar 2025',            'Secondary school teacher', 5, 1, 1],
    [2, 'The inclusive education programme gave me practical strategies I could use in class the very next day. The trainers were knowledgeable and supportive.',      'Participant, Inclusive Education',         'Primary school teacher',   5, 1, 2],
    [3, 'As a teacher educator, the digital and blended learning diploma helped me redesign my own courses and support teachers in my district.',                       'Participant, Digital & Blended Learning',  'Teacher educator',         5, 1, 3],
];

$stmt = $con->prepare(
    "INSERT INTO testimonials (id, quote, name, meta, stars, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE quote = VALUES(quote), name = VALUES(name), meta = VALUES(meta), stars = VALUES(stars), is_active = VALUES(is_active), sort_order = VALUES(sort_order)"
);
if ($stmt) {
    $ok = true;
    foreach ($testimonials as $t) {
        $stmt->bind_param('isssiii', ...$t);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Testimonials seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 6. Hero Slides
// ------------------------------------------------------------------
echo "[6/10] Seeding hero_slides...\n";
$heroSlides = [
    [1, 'UNESCO Category 2 Centre', 'Welcome to the South Asian Centre for Teacher Development', 'A regional centre dedicated to transforming teacher education across South Asia, contributing to Sustainable Development Goal 4.', 'img/hero-1.jpg', 1, 1],
    [2, 'Regional Training',        'Advancing Teacher Development Across South Asia',            'Localised, high-quality teacher training that empowers educators through accessible, interactive and multilingual learning.',     'img/hero-2.jpg', 2, 1],
    [3, 'A decade of expertise',    'Building Partnerships for Quality Education',                'Working with member countries, universities and development partners to strengthen teaching and learning across the region.',     'img/hero-3.jpg', 3, 1],
    [4, 'Research & Innovation',    'Evidence-Based Teacher Professional Development',            'Research, seminars and workshops that turn evidence into better classroom practice for every learner.',                           'img/hero-4.jpg', 4, 1],
];

$stmt = $con->prepare(
    "INSERT INTO hero_slides (id, tag, title, text, image, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE tag = VALUES(tag), title = VALUES(title), text = VALUES(text), image = VALUES(image), sort_order = VALUES(sort_order), is_active = VALUES(is_active)"
);
if ($stmt) {
    $ok = true;
    foreach ($heroSlides as $h) {
        $stmt->bind_param('issssii', ...$h);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Hero slides seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 7. Downloads
// ------------------------------------------------------------------
echo "[7/10] Seeding site_downloads...\n";
$downloads = [
    [1, 'SACTD Prospectus 2026', 'https://sactd.edu.lk/wp-content/uploads/2026/02/SACTD-Prospectus-2026.pdf', 'PDF', 1, 1],
];

$stmt = $con->prepare(
    "INSERT INTO site_downloads (id, title, file_url, type, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE title = VALUES(title), file_url = VALUES(file_url), type = VALUES(type), sort_order = VALUES(sort_order), is_active = VALUES(is_active)"
);
if ($stmt) {
    $ok = true;
    foreach ($downloads as $d) {
        $stmt->bind_param('isssii', ...$d);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Downloads seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 8. Courses / Programmes (SACTD Teacher Development Programmes)
// ------------------------------------------------------------------
echo "[8/10] Seeding course (SACTD programmes)...\n";
$courses = [
    ['SCT-TD01', 'Certificate in Inclusive Education for Teachers', 4, 'Hybrid', 'Practising school teachers and teacher educators', 6, 'Free / Sponsored', 'Develop the knowledge and classroom strategies needed to include learners with special educational needs in mainstream teaching.', 'img/course-1.jpg', 'active', 'inclusive', 'featured'],
    ['SCT-TD02', 'Diploma in Digital & Blended Learning', 5, 'Online', 'Teachers, teacher educators, and curriculum specialists', 12, 'Free / Sponsored', 'Design, deliver and evaluate effective digital and blended lessons using low-cost, multilingual tools.', 'img/course-2.jpg', 'active', 'digital', 'featured'],
    ['SCT-TD03', 'Certificate in Problem-Based Learning Pedagogy', 4, 'Hybrid', 'Primary and secondary school teachers', 4, 'Free / Sponsored', 'Move from textbook-first teaching to authentic, problem-based classroom learning aligned with UNESCO SDG 4.', 'img/course-3.jpg', 'active', 'pedagogy', 'featured'],
    ['SCT-TD04', 'Certificate in Teacher Leadership & Education Policy', 5, 'Hybrid', 'Experienced teachers, principals, and education officers', 6, 'Free / Sponsored', 'Prepare experienced teachers for mentoring, middle leadership and education policy engagement roles.', 'img/course-4.jpg', 'active', 'leadership', 'featured'],
    ['SCT-TD05', 'Certificate in Health & Wellbeing Education', 4, 'Part-time', 'School teachers, counsellors, and special education staff', 4, 'Free / Sponsored', 'Deliver age-appropriate health, sexuality and wellbeing education with confidence and sensitivity.', 'img/course-5.jpg', 'active', 'health', 'featured'],
    ['SCT-TD06', 'Certificate in Educational Research & Innovation', 5, 'Online', 'Teacher educators, researchers, and graduate teachers', 6, 'Free / Sponsored', 'Learn practical classroom research methods to test and share innovations in your own teaching.', 'img/course-6.jpg', 'active', 'research', 'featured'],
    ['SCT-TD07', 'Diploma in Early Childhood Teacher Development', 5, 'Full-time', 'Early childhood educators and preschool teachers', 12, 'Free / Sponsored', 'Build play-based, inclusive early childhood teaching skills tailored to South Asian classrooms.', 'img/course-7.jpg', 'active', 'inclusive', null],
    ['SCT-TD08', 'Certificate in Multilingual Classroom Practice', 4, 'Online', 'Teachers working in multilingual classrooms', 4, 'Free / Sponsored', 'Practical methods for supporting learners across home languages and regional languages of instruction.', 'img/course-8.jpg', 'active', 'pedagogy', null],
];

$stmt = $con->prepare(
    "INSERT INTO course (course_no, course_name, nvq_level, course_type, qualifications, course_duration, course_fee, course_description, course_image, status, category, course_video)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       course_name = VALUES(course_name),
       nvq_level = VALUES(nvq_level),
       course_type = VALUES(course_type),
       qualifications = VALUES(qualifications),
       course_duration = VALUES(course_duration),
       course_fee = VALUES(course_fee),
       course_description = VALUES(course_description),
       course_image = VALUES(course_image),
       status = VALUES(status),
       category = VALUES(category),
       course_video = VALUES(course_video)"
);
if ($stmt) {
    $ok = true;
    foreach ($courses as $c) {
        $stmt->bind_param('ssississssss', ...$c);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Courses seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 9. Events (Live news & projects from sactd.edu.lk)
// ------------------------------------------------------------------
echo "[9/10] Seeding events (from sactd.edu.lk)...\n";
$events = [
    [1, 'SACTD Partners with SLFPA for Inclusive Health Education', '2026-08-10', 'SACTD entered a partnership with the Family Planning Association of Sri Lanka (SLFPA) to advance the knowledge of special education teachers in inclusive sexuality and reproductive health education.', 'img/event-6.jpg', 1],
    [2, 'SACTD & Zikura International College, Maldives – Strategic Partnership', '2026-07-17', 'SACTD UNESCO Category 2 Centre and Zikura International College, Maldives explored a strategic partnership for teacher capacity building and institutional development.', 'img/event-7.jpg', 1],
    [3, 'Nine Pakistani Education Institutions Engage with SACTD', '2026-07-01', 'Delegates from nine Pakistani education institutions engaged with SACTD to strengthen regional teacher education networks and collaborative training programmes.', 'img/event-5.jpg', 1],
    [4, 'SACTD UNESCO Category 2 Centre Renewal & Endowed Chair Ceremony', '2026-06-08', 'Ceremony marking the formal renewal of SACTD as a UNESCO Category 2 Centre under the auspices of UNESCO and the Government of Sri Lanka, alongside the Endowed Chair initiative.', 'img/event-1.jpg', 1],
    [5, 'Strengthening Global Partnerships – SACTD Welcomes INRULED Delegation', '2026-01-27', 'SACTD welcomed a delegation from UNESCO INRULED to deepen international collaboration in rural teacher education, research, and digital pedagogy.', 'img/event-4.jpg', 1],
    [6, 'SERSA Technical Session – 20 December 2025', '2026-01-02', 'Regional technical session and workshop bringing together teacher educators and researchers across South Asia to share classroom innovations.', 'img/event-3.jpg', 1],
    [7, 'Unlocking the Power of Problem-Based Learning – UNESCO Seminar & Workshop 2025', '2025-08-04', 'A two-day SACTD-UNESCO seminar and interactive workshop focused on problem-based learning methodologies for South Asian educators.', 'img/event-2.jpg', 1],
];

$stmt = $con->prepare(
    "INSERT INTO events (id, title, event_date, description, main_image, is_visible)
     VALUES (?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       title = VALUES(title),
       event_date = VALUES(event_date),
       description = VALUES(description),
       main_image = VALUES(main_image),
       is_visible = VALUES(is_visible)"
);
if ($stmt) {
    $ok = true;
    foreach ($events as $ev) {
        $stmt->bind_param('issssi', ...$ev);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Events seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 10. Staff / Leadership (from sactd.edu.lk/our-team/)
// ------------------------------------------------------------------
echo "[10/10] Seeding staff (SACTD leadership)...\n";
$staffMembers = [
    ['SACTD-001', 'Mr. H.T. Kamal',  'Pathmasiri',     'Director General',                                    'A senior member of the Sri Lanka Administrative Service with 32 years of experience in senior management, including service as Cabinet Secretary, Government Agent/District Secretary and Director General of SLIATE.', 'img/staff-1.jpg', 'active', 'staff'],
    ['SACTD-002', 'Mr. H.M. Saliya', 'Dharmawardane',  'Deputy Director General (Admin / Finance)',           'An experienced administrator with an MPA and professional qualifications in public financial management and procurement, with appointments to boards of several state institutions.', 'img/staff-2.jpg', 'active', 'staff'],
    ['SACTD-003', 'Dr. Jayantha',    'Wattavidanage',  'Deputy Director General (Academic Affairs)',          'B.Sc., M.Phil., Ph.D., Fi. Biol., EDTV. A former Director of the Centre for Educational Technology and Media at the Open University of Sri Lanka, with wide experience in science education and STEAM.', 'img/staff-3.jpg', 'active', 'staff'],
    ['SACTD-004', 'Dr. Dharmathilake','Wijekoon',      'Director (Academic Affairs)',                         'BA (Hons), MSc Urban Environmental Management, PhD in Project Risk Management. Former Additional Director General (Research and Development) at SLIDA with 31 years of experience as a trainer.', 'img/staff-4.jpg', 'active', 'staff'],
    ['SACTD-005', 'Mrs. Samantha K.','Jayasuriya',     'Deputy Director General (International Relations)',   'A retired Ambassador and consultant in international affairs with over 22 years in the Sri Lanka Foreign Service, with expertise in multilateral diplomacy and sustainable development.', 'img/staff-5.jpg', 'active', 'staff'],
    ['SACTD-006', 'Mr. Dhammika',    'Karangoda',      'Director (Digital Transformation)',                   'A member of the Information and Communication Technology Service in Sri Lanka, with a Master\'s in IT & Management (UK) and training in e-Governance, data warehousing and open-source web technologies.', 'img/staff-6.jpg', 'active', 'staff'],
];

$stmt = $con->prepare(
    "INSERT INTO staff (service_id, first_name, last_name, position, bio, profile_image, status, type)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       first_name = VALUES(first_name),
       last_name = VALUES(last_name),
       position = VALUES(position),
       bio = VALUES(bio),
       profile_image = VALUES(profile_image),
       status = VALUES(status),
       type = VALUES(type)"
);
if ($stmt) {
    $ok = true;
    foreach ($staffMembers as $st) {
        $stmt->bind_param('ssssssss', ...$st);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Staff seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

// ------------------------------------------------------------------
// 11. Job Openings (from sactd.edu.lk HireZoot)
// ------------------------------------------------------------------
echo "[11/11] Seeding job_openings...\n";
$jobs = [
    [
        1,
        'Deputy Director General (Admin and Finance)',
        'Administration & Finance',
        'Meepe, Padukka, Sri Lanka',
        'Full-time',
        '2026-06-30',
        'Lead administrative operations, financial governance, procurement, and institutional compliance at the South Asian Centre for Teacher Development (UNESCO Category 2 Centre).',
        'open',
    ],
];

$stmt = $con->prepare(
    "INSERT INTO job_openings (id, title, department, location, employment_type, closing_date, description, status)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE
       title = VALUES(title),
       department = VALUES(department),
       location = VALUES(location),
       employment_type = VALUES(employment_type),
       closing_date = VALUES(closing_date),
       description = VALUES(description),
       status = VALUES(status)"
);
if ($stmt) {
    $ok = true;
    foreach ($jobs as $j) {
        $stmt->bind_param('isssssss', ...$j);
        if (!$stmt->execute()) {
            $ok = false;
            $errors++;
            echo "  ✗ Error: " . $stmt->error . "\n";
        }
    }
    $stmt->close();
    if ($ok) {
        echo "  ✓ Job openings seeded.\n";
    }
} else {
    $errors++;
    echo "  ✗ Error: " . $con->error . "\n";
}

echo str_repeat('=', 40) . "\n";
if ($errors > 0) {
    fwrite(STDERR, "Seeding finished with $errors error(s).\n");
    $con->close();
    exit(1);
}

echo "Seeding complete!\n";
$con->close();
