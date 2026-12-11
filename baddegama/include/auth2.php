<?php

/*
|--------------------------------------------------------------------------
| NVTI Baddegama Equipment Management Session
|--------------------------------------------------------------------------
*/

if (session_status() === PHP_SESSION_NONE) {

    session_name('BDG_EQUIPMENT_SESSION');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/baddegama',
        'secure' => true,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

require_once __DIR__ . '/../../include/connection.php';

if (!isset($con) || !($con instanceof mysqli)) {
    http_response_code(500);
    exit('Database connection unavailable.');
}

$con->set_charset('utf8mb4');
require_once __DIR__ . '/../../include/connection.php';
if (!isset($con) || !($con instanceof mysqli)) { http_response_code(500); exit('Database connection unavailable.'); }
$con->set_charset('utf8mb4');

function bdg_redirect_login(string $message = ''): never {
    $url = '/baddegama/login.php';
    if ($message !== '') $url .= '?error=' . urlencode($message);
    header('Location: ' . $url); exit;
}

if (empty($_SESSION['bdg_user_id']) || empty($_SESSION['bdg_role'])) {
    bdg_redirect_login('Please login.');
}

function bdg_is_admin(): bool { return ($_SESSION['bdg_role'] ?? '') === 'admin'; }
function bdg_is_instructor(): bool { return ($_SESSION['bdg_role'] ?? '') === 'instructor'; }
function bdg_staff_id(): string { return (string)($_SESSION['bdg_staff_id'] ?? ''); }
function bdg_role(): string { return strtolower(trim((string)($_SESSION['bdg_role'] ?? ''))); }
function bdg_course_nos(): array {
    static $courses = null;
    global $con;
    if ($courses !== null) return $courses;
    $courses = [];
    if (!bdg_is_instructor()) return $courses;
    $s = $con->prepare("SELECT course_no FROM instructor_courses WHERE staff_id=? AND status='active'");
    $sid = bdg_staff_id(); $s->bind_param('s', $sid); $s->execute();
    $r = $s->get_result(); while ($x=$r->fetch_assoc()) $courses[]=$x['course_no']; $s->close();
    return array_values(array_unique($courses));
}

function bdg_allowed_courses(): array {
    global $con;
    if (bdg_is_admin()) {
        $out=[];
        $r=$con->query("SELECT course_no,course_name,nvq_level FROM course WHERE status='active' ORDER BY course_name");
        if($r) while($x=$r->fetch_assoc()) $out[]=$x;
        return $out;
    }
    $nos=bdg_course_nos();
    if(!$nos) return [];
    $ph=implode(',',array_fill(0,count($nos),'?'));
    $st=$con->prepare("SELECT course_no,course_name,nvq_level FROM course WHERE status='active' AND course_no IN ($ph) ORDER BY course_name");
    $types=str_repeat('s',count($nos)); $st->bind_param($types,...$nos); $st->execute();
    $r=$st->get_result(); $out=[]; while($x=$r->fetch_assoc()) $out[]=$x; $st->close();
    return $out;
}
function bdg_equipment_access(int $equipmentId): bool {
    global $con;
    if (bdg_is_admin()) return true;
    if (!bdg_is_instructor()) return false;
    $courses = bdg_course_nos(); if (!$courses) return false;
    $place = implode(',', array_fill(0,count($courses),'?'));
    $sql = "SELECT e.id FROM equipment e JOIN labs l ON l.id=e.lab_id WHERE e.id=? AND l.course_no IN ($place) LIMIT 1";
    $s=$con->prepare($sql); $types='i'.str_repeat('s',count($courses)); $params=[$equipmentId,...$courses];
    $s->bind_param($types,...$params); $s->execute(); $ok=$s->get_result()->num_rows>0; $s->close(); return $ok;
}
function bdg_scope_clause(string $alias='e'): array {
    if (bdg_is_admin()) return ['', [], ''];
    $courses=bdg_course_nos();
    if (!$courses) return [' AND 1=0', [], ''];
    return [' AND l.course_no IN ('.implode(',',array_fill(0,count($courses),'?')).')', $courses, str_repeat('s',count($courses))];
}
function bdg_require_admin(): void { if (!bdg_is_admin()) { http_response_code(403); exit('Access denied. Admin staff only.'); } }
function bdg_require_equipment(int $id): void { if (!bdg_equipment_access($id)) { http_response_code(403); exit('Access denied for this equipment.'); } }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
