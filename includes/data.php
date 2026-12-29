<?php
/**
 * SACTD content data.
 * All content is now loaded from the database via functions defined in config.php.
 * Edit content via the admin panel instead of editing this file.
 */

/* ------------------------------------------------------------------
 |  Headline numbers (homepage stats) - from database
 * ------------------------------------------------------------------ */
$STATS = get_stats();

/* ------------------------------------------------------------------
 |  Member countries - from database
 * ------------------------------------------------------------------ */
$COUNTRIES = get_countries();

/* ------------------------------------------------------------------
 |  Training areas / departments - from database
 * ------------------------------------------------------------------ */
$DEPARTMENTS = get_departments();

/**
 * Resolve an image/media path stored in the database.
 * Handles absolute URLs, local assets (`img/...` or `assets/...`), and admin uploads.
 */
function resolve_media_url(?string $value, string $uploadSubdir, string $fallbackAsset): string
{
    $value = trim((string) $value);
    if ($value === '') {
        return asset($fallbackAsset);
    }
    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }
    $clean = ltrim($value, '/');
    if (strpos($clean, 'img/') === 0) {
        return asset($clean);
    }
    if (strpos($clean, 'assets/') === 0 || strpos($clean, 'uploads/') === 0) {
        return url($clean);
    }
    return url('uploads/' . trim($uploadSubdir, '/') . '/' . $clean);
}

/* ------------------------------------------------------------------
 |  Courses / programmes
 * ------------------------------------------------------------------ */
$COURSES = [];
function load_courses(): array
{
    global $con;
    $courses = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM course WHERE status = 'active' ORDER BY id ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $courses[] = [
                    'no'         => $row['course_no'],
                    'title'      => $row['course_name'],
                    'level'      => 'Level ' . $row['nvq_level'],
                    'mode'       => $row['course_type'],
                    'duration'   => $row['course_duration'] . ' months',
                    'dept'       => $row['category'],
                    'featured'   => !empty($row['course_video']),
                    'modes'      => $row['course_type'],
                    'summary'    => $row['course_description'],
                    'overview'   => $row['course_description'],
                    'objectives' => [],
                    'modules'    => [],
                    'entry'      => array_filter(array_map('trim', explode(',', (string) $row['qualifications']))),
                    'image'      => resolve_media_url($row['course_image'] ?? '', 'course_images', 'img/course-1.jpg'),
                ];
            }
        }
    }
    return $courses;
}
$COURSES = load_courses();

/* ------------------------------------------------------------------
 |  Events (based on SACTD news & activities)
 * ------------------------------------------------------------------ */
$EVENTS = [];
function load_events(): array
{
    global $con;
    $events = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM events WHERE is_visible = 1 ORDER BY event_date DESC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $events[] = [
                    'id'      => 'evt_' . $row['id'],
                    'date'    => $row['event_date'],
                    'title'   => $row['title'],
                    'place'   => $row['location'] ?? 'SACTD, Meepe, Padukka, Sri Lanka',
                    'image'   => resolve_media_url($row['main_image'] ?? '', 'events', 'img/event-1.jpg'),
                    'excerpt' => $row['description'],
                    'body'    => preg_split('/\R{2,}/', trim($row['description'])) ?: [$row['description']],
                ];
            }
        }
    }
    return $events;
}
$EVENTS = load_events();

/* ------------------------------------------------------------------
 |  Staff / leadership
 * ------------------------------------------------------------------ */
$STAFF = [];
function load_staff(): array
{
    global $con;
    $staff = [];
    if (isset($con) && !$con->connect_error) {
        $result = $con->query("SELECT * FROM staff WHERE status = 'active' ORDER BY staff_id ASC");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $photo = !empty($row['profile_image']) ? $row['profile_image'] : ($row['profile_photo'] ?? '');
                $staff[] = [
                    'name'  => trim($row['first_name'] . ' ' . $row['last_name']),
                    'role'  => $row['position'],
                    'image' => resolve_media_url($photo, 'profile_photos', 'img/staff-1.jpg'),
                    'bio'   => $row['bio'] ?? '',
                    'lead'  => in_array($row['position'], [
                        'Director General',
                        'Deputy Director General (Admin / Finance)',
                        'Deputy Director General (Academic Affairs)',
                        'Deputy Director General (International Relations)',
                    ], true),
                ];
            }
        }
    }
    return $staff;
}
$STAFF = load_staff();

/* ------------------------------------------------------------------
 |  Staff / leadership (already loaded above)
 * ------------------------------------------------------------------ */

/* ------------------------------------------------------------------
 |  Testimonials (sample content - replace with real feedback)
 * ------------------------------------------------------------------ */
$TESTIMONIALS = get_testimonials();

/* ------------------------------------------------------------------
 |  Prospectus / downloads
 * ------------------------------------------------------------------ */
$DOWNLOADS = get_downloads();

/* ------------------------------------------------------------------ Helpers * ------------------------------------------------------------------ */
function find_course(string $no): ?array
{
    global $COURSES;
    foreach ($COURSES as $course) {
        if ($course['no'] === $no) {
            return $course;
        }
    }
    return null;
}

function find_event(string $id): ?array
{
    global $EVENTS;
    foreach ($EVENTS as $event) {
        if ($event['id'] === $id) {
            return $event;
        }
    }
    return null;
}

function courses_by_dept(string $slug): array
{
    global $COURSES;
    return array_values(array_filter($COURSES, fn($c) => $c['dept'] === $slug));
}

function department_name(string $slug): string
{
    global $DEPARTMENTS;
    return $DEPARTMENTS[$slug]['name'] ?? $slug;
}

function featured_courses(int $limit = 6): array
{
    global $COURSES;
    $featured = array_values(array_filter($COURSES, fn($c) => !empty($c['featured'])));
    if (count($featured) < $limit) {
        foreach ($COURSES as $c) {
            if (!in_array($c, $featured, true)) {
                $featured[] = $c;
            }
            if (count($featured) >= $limit) {
                break;
            }
        }
    }
    return array_slice($featured, 0, $limit);
}

function recent_events(int $limit = 3): array
{
    global $EVENTS;
    $events = $EVENTS;
    usort($events, fn($a, $b) => strcmp((string) $b['date'], (string) $a['date']));
    return array_slice($events, 0, $limit);
}
