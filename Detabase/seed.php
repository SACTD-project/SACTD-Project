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
 * Usage: php Detabase/seed.php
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
];

echo "[0/7] Ensuring required tables exist...\n";
foreach ($tableDefinitions as $tableName => $ddl) {
    if (!$con->query($ddl)) {
        $errors++;
        echo "  ✗ Error creating table `$tableName`: " . $con->error . "\n";
    }
}
echo "  ✓ Tables verified.\n";

// ------------------------------------------------------------------
// 1. Site Settings
// ------------------------------------------------------------------
echo "[1/7] Seeding site_settings...\n";
$siteSettings = [
    'site_name'      => 'South Asian Centre for Teacher Development',
    'site_short'     => 'SACTD',
    'site_tagline'   => 'UNESCO Category 2 Centre · Meepe, Sri Lanka',
    'site_sub'       => 'Educational Research Center – UNESCO Category 2',
    'site_phone'     => '+94 11 760 1357',
    'site_phone_raw' => '+94117601357',
    'site_email'     => 'info@sactd.edu.lk',
    'site_fb'        => 'https://www.facebook.com/sactd.lk',
    'site_address'   => 'Meepe, Sri Lanka',
    'site_map'       => 'https://www.google.com/maps?q=Meepe,Sri+Lanka',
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
echo "[2/7] Seeding departments...\n";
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
echo "[3/7] Seeding site_stats...\n";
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
echo "[4/7] Seeding site_countries...\n";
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
echo "[5/7] Seeding testimonials...\n";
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
echo "[6/7] Seeding hero_slides...\n";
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
echo "[7/7] Seeding site_downloads...\n";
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

echo str_repeat('=', 40) . "\n";
if ($errors > 0) {
    fwrite(STDERR, "Seeding finished with $errors error(s).\n");
    $con->close();
    exit(1);
}

echo "Seeding complete!\n";
$con->close();
