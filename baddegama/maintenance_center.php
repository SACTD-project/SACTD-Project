<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Maintenance Center
|--------------------------------------------------------------------------
| Admin       -> all maintenance records
| Instructor  -> records for equipment in assigned instructor_labs
| Office staff-> records for equipment in assigned staff_offices
|
| This page is the Maintenance Center.
| maintenance.php remains the detailed maintenance page for one equipment.
|--------------------------------------------------------------------------
*/

$pageTitle = 'Maintenance Center';

require 'include/auth.php';
require 'include/equipment_permission.php';

function mc_h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$staffId = trim((string)($staff['staff_id'] ?? ''));

/*
 * UI-only role awareness.
 * Permission/security rules are NOT changed here.
 */
$isInstructorUser = false;
$hasAssignedLab = false;
$hasAssignedOffice = false;

$staffPosition = strtolower(trim((string)($staff['position'] ?? '')));
$staffType = strtolower(trim((string)($staff['staff_type'] ?? ($staff['type'] ?? ''))));

if (
    strpos($staffPosition, 'instructor') !== false ||
    in_array($staffType, ['instructor', 'senior instructor', 'ai', 'assistant instructor'], true)
) {
    $isInstructorUser = true;
}

if (!$isAdmin && $staffId !== '') {
    $ps = $con->prepare(
        "SELECT
            EXISTS(
                SELECT 1 FROM instructor_labs
                WHERE staff_id=? AND status='active'
            ) AS has_lab,
            EXISTS(
                SELECT 1 FROM staff_offices
                WHERE staff_id=? AND status='active'
            ) AS has_office"
    );

    if ($ps) {
        $ps->bind_param('ss', $staffId, $staffId);
        $ps->execute();
        $assignment = $ps->get_result()->fetch_assoc();
        $ps->close();

        $hasAssignedLab = !empty($assignment['has_lab']);
        $hasAssignedOffice = !empty($assignment['has_office']);
    }
}

/*
 * If the user is an Instructor/AI with a lab assignment, show the
 * Laboratory filter but hide Office/Store and generic Scope.
 * If the user is MA/office staff with an office assignment, show
 * Office/Store but hide Laboratory and generic Scope.
 *
 * For unusual non-admin accounts with no assignment, keep the
 * filters visible rather than changing access behavior.
 */
$showLaboratoryFilter = $isAdmin || $hasAssignedLab;
$showOfficeFilter = $isAdmin || $hasAssignedOffice;
$showScopeFilter = $isAdmin;

if (!$isAdmin && $staffId === '') {
    http_response_code(403);
    exit('403 - Staff ID is missing.');
}

/* -------------------------------------------------------------
   DELETE MAINTENANCE RECORD
   ------------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST'
    && ($_POST['form_action'] ?? '') === 'delete') {

    $maintenanceId = (int)($_POST['maintenance_id'] ?? 0);
    $equipmentId   = (int)($_POST['equipment_id'] ?? 0);

    if ($maintenanceId > 0 && $equipmentId > 0) {

        if ($isAdmin) {

            $stmt = $con->prepare(
                "DELETE FROM equipment_maintenance
                 WHERE id = ? AND equipment_id = ?
                 LIMIT 1"
            );

            if ($stmt) {
                $stmt->bind_param('ii', $maintenanceId, $equipmentId);
                $stmt->execute();
                $stmt->close();
            }

        } else {

            /*
             * Lab permission remains controlled by instructor_labs.
             * Office / Store permission is controlled by staff_offices.
             */
            $stmt = $con->prepare(
                "DELETE em
                 FROM equipment_maintenance em
                 INNER JOIN equipment e ON e.id = em.equipment_id
                 WHERE em.id = ?
                   AND em.equipment_id = ?
                   AND (
                        (
                            e.lab_id IS NOT NULL
                            AND EXISTS (
                                SELECT 1
                                FROM instructor_labs il
                                WHERE il.staff_id = ?
                                  AND il.lab_id = e.lab_id
                                  AND il.status = 'active'
                            )
                        )
                        OR
                        (
                            e.office_id IS NOT NULL
                            AND EXISTS (
                                SELECT 1
                                FROM staff_offices so
                                WHERE so.staff_id = ?
                                  AND so.office_id = e.office_id
                                  AND so.status = 'active'
                            )
                        )
                   )
                 LIMIT 1"
            );

            if ($stmt) {
                $stmt->bind_param(
                    'iiss',
                    $maintenanceId,
                    $equipmentId,
                    $staffId,
                    $staffId
                );
                $stmt->execute();
                $stmt->close();
            }
        }
    }

    header('Location: maintenance_center.php?deleted=1');
    exit;
}

/* -------------------------------------------------------------
   FILTERS
   ------------------------------------------------------------- */
$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$scope  = trim($_GET['scope'] ?? '');
$typeId = (int)($_GET['type'] ?? 0);
$labId = (int)($_GET['lab'] ?? 0);
$officeId = (int)($_GET['office'] ?? 0);

$allowedStatuses = [
    'Completed',
    'Pending',
    'Follow-up Required',
    'Out of Service'
];

$allowedScopes = ['lab', 'office'];

$where  = [];
$params = [];
$bind   = '';

/* Permission scope */
if (!$isAdmin) {
    $where[] = "(
        (
            e.lab_id IS NOT NULL
            AND EXISTS (
                SELECT 1
                FROM instructor_labs il
                WHERE il.staff_id = ?
                  AND il.lab_id = e.lab_id
                  AND il.status = 'active'
            )
        )
        OR
        (
            e.office_id IS NOT NULL
            AND EXISTS (
                SELECT 1
                FROM staff_offices so
                WHERE so.staff_id = ?
                  AND so.office_id = e.office_id
                  AND so.status = 'active'
            )
        )
    )";

    $params[] = $staffId;
    $params[] = $staffId;
    $bind .= 'ss';
}

/* Maintenance status */
if (in_array($status, $allowedStatuses, true)) {
    $where[] = 'em.status = ?';
    $params[] = $status;
    $bind .= 's';
}

/* Equipment type */
if ($typeId > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $typeId;
    $bind .= 'i';
}

/* Laboratory filter */
if ($labId > 0) {
    $where[] = 'e.lab_id = ?';
    $params[] = $labId;
    $bind .= 'i';
}

/* Office / Store filter */
if ($officeId > 0) {
    $where[] = 'e.office_id = ?';
    $params[] = $officeId;
    $bind .= 'i';
}

/* Equipment scope */
if ($scope === 'lab') {
    $where[] = 'e.lab_id IS NOT NULL';
} elseif ($scope === 'office') {
    $where[] = 'e.office_id IS NOT NULL';
}

/* Search */
if ($search !== '') {
    $like = '%' . $search . '%';

    $where[] = "(
        e.itemno LIKE ?
        OR e.description_model LIKE ?
        OR e.serial_no LIKE ?
        OR e.ib_no LIKE ?
        OR t.type_name LIKE ?
        OR em.issue_observation LIKE ?
        OR em.action_taken LIKE ?
        OR em.parts_software LIKE ?
        OR em.technician LIKE ?
        OR em.remarks LIKE ?
        OR COALESCE(l.lab_name, '') LIKE ?
        OR COALESCE(l.lab_code, '') LIKE ?
        OR COALESCE(o.office_name, '') LIKE ?
        OR COALESCE(o.office_code, '') LIKE ?
    )";

    for ($i = 0; $i < 14; $i++) {
        $params[] = $like;
    }

    $bind .= 'ssssssssssssss';
}

$whereSql = $where ? implode(' AND ', $where) : '1=1';

/* -------------------------------------------------------------
   EQUIPMENT TYPES FOR FILTER
   ------------------------------------------------------------- */
$equipmentTypes = [];

$typeResult = $con->query(
    "SELECT id, type_code, type_name
     FROM equipment_types
     WHERE status = 'Active'
     ORDER BY type_name"
);

if ($typeResult) {
    while ($typeRow = $typeResult->fetch_assoc()) {
        $equipmentTypes[] = $typeRow;
    }
}

/* -------------------------------------------------------------
   LABS / OFFICES FOR ADMIN FILTERS
   ------------------------------------------------------------- */
$labs = [];
$offices = [];

if ($isAdmin) {
    $r = $con->query(
        "SELECT id, lab_code, lab_name
         FROM labs
         WHERE status = 'Active'
         ORDER BY lab_name"
    );
} else {
    $r = $con->prepare(
        "SELECT DISTINCT l.id, l.lab_code, l.lab_name
         FROM labs l
         INNER JOIN instructor_labs il
           ON il.lab_id = l.id
          AND il.staff_id = ?
          AND il.status = 'active'
         WHERE l.status = 'Active'
         ORDER BY l.lab_name"
    );
    if ($r) {
        $r->bind_param('s', $staffId);
        $r->execute();
        $r = $r->get_result();
    }
}
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $labs[] = $row;
    }
    if ($isAdmin) {
        $r->free();
    }
}

if ($isAdmin) {
    $r = $con->query(
        "SELECT id, office_code, office_name, office_type
         FROM offices
         WHERE status = 'Active'
         ORDER BY office_type, office_name"
    );
} else {
    $r = $con->prepare(
        "SELECT DISTINCT o.id, o.office_code, o.office_name, o.office_type
         FROM offices o
         INNER JOIN staff_offices so
           ON so.office_id = o.id
          AND so.staff_id = ?
          AND so.status = 'active'
         WHERE o.status = 'Active'
         ORDER BY o.office_type, o.office_name"
    );
    if ($r) {
        $r->bind_param('s', $staffId);
        $r->execute();
        $r = $r->get_result();
    }
}
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $offices[] = $row;
    }
}

/* -------------------------------------------------------------
   MAIN RECORD QUERY
   ------------------------------------------------------------- */
$sql = "
    SELECT
        em.id AS maintenance_id,
        em.equipment_id,
        em.maintenance_date,
        em.issue_observation,
        em.action_taken,
        em.parts_software,
        em.technician,
        em.maintenance_cost,
        em.status,
        em.remarks,

        e.itemno,
        e.description_model,
        e.serial_no,
        e.ib_no,
        e.status AS equipment_status,

        l.lab_name,
        l.lab_code,

        o.office_name,
        o.office_code,
        o.office_type,

        t.type_name,
        t.type_code

    FROM equipment_maintenance em

    INNER JOIN equipment e
        ON e.id = em.equipment_id

    LEFT JOIN labs l
        ON l.id = e.lab_id

    LEFT JOIN offices o
        ON o.id = e.office_id

    INNER JOIN equipment_types t
        ON t.id = e.equipment_type_id

    WHERE {$whereSql}

    ORDER BY em.maintenance_date DESC, em.id DESC
";

$stmt = $con->prepare($sql);
$records = [];

if ($stmt) {

    if ($bind !== '') {
        $stmt->bind_param($bind, ...$params);
    }

    if ($stmt->execute()) {
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $records[] = $row;
        }
    }

    $stmt->close();
}

$totalRecords = count($records);

/* Admin / role-aware maintenance summary cards.
 * These are calculated from the same permission-filtered records already
 * loaded above, so no permission rules or database structure are changed.
 */
$maintenanceSummary = [
    'Completed' => 0,
    'Pending' => 0,
    'Follow-up Required' => 0,
    'Out of Service' => 0,
];

foreach ($records as $summaryRow) {
    $summaryStatus = trim((string)($summaryRow['status'] ?? ''));
    if (isset($maintenanceSummary[$summaryStatus])) {
        $maintenanceSummary[$summaryStatus]++;
    }
}

require 'include/header.php';
?>

<style>
.mc-wrap{
    max-width:1400px;
    margin:0 auto;
}

.mc-card{
    background:#fff;
    border:1px solid #e2e8f0;
    border-radius:14px;
}

.mc-btn{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    padding:9px 14px;
    border-radius:8px;
    font-size:12px;
    font-weight:700;
    text-decoration:none;
    border:0;
    cursor:pointer;
}

.mc-indigo{
    background:#4f46e5;
    color:#fff;
}
.mc-indigo:hover{
    background:#4338ca;
    color:#fff;
}

.mc-green{
    background:#059669;
    color:#fff;
}
.mc-green:hover{
    background:#047857;
    color:#fff;
}

.mc-red{
    background:#dc2626;
    color:#fff;
}
.mc-red:hover{
    background:#b91c1c;
    color:#fff;
}

.mc-light{
    background:#fff;
    color:#334155;
    border:1px solid #cbd5e1;
}
.mc-light:hover{
    background:#f8fafc;
}

.mc-input{
    width:100%;
    box-sizing:border-box;
    border:1px solid #cbd5e1;
    border-radius:8px;
    padding:10px 12px;
    font-size:13px;
    outline:none;
    background:#fff;
}

.mc-input:focus{
    border-color:#6366f1;
    box-shadow:0 0 0 3px rgba(99,102,241,.12);
}

.mc-pill{
    display:inline-block;
    padding:4px 9px;
    border-radius:999px;
    font-size:11px;
    font-weight:700;
}

.mc-completed{background:#dcfce7;color:#15803d}
.mc-pending{background:#fef3c7;color:#a16207}
.mc-follow{background:#ffedd5;color:#c2410c}
.mc-out{background:#fee2e2;color:#b91c1c}

.mc-lab{background:#e0f2fe;color:#0369a1}
.mc-office{background:#ede9fe;color:#6d28d9}

.mc-table{
    min-width:1080px;
    border-collapse:separate;
    border-spacing:0;
}

.mc-action-col{
    min-width:176px;
    width:176px;
}

.mc-actions{
    display:flex;
    flex-wrap:nowrap;
    align-items:center;
    justify-content:center;
    gap:5px;
}

.mc-actions form{margin:0}

.mc-record-row td{border-bottom:1px solid #edf2f7}
.mc-equipment-id{font-size:12px;font-weight:800;letter-spacing:.01em}
.mc-db-id{font-size:10px;color:#94a3b8;margin-top:2px}
.mc-detail-title{font-size:12px;font-weight:800;color:#1e293b}
.mc-detail-sub{font-size:11px;color:#64748b;margin-top:2px}
.mc-location{font-size:11px;line-height:1.35;color:#475569;margin-top:5px;max-width:175px;white-space:normal}
.mc-text-cell{max-width:175px;line-height:1.4;color:#334155}
.mc-action-note{font-size:9px;color:#94a3b8;margin-top:4px}


.mc-hero{
    background:linear-gradient(135deg,#0f172a 0%,#172554 55%,#312e81 100%);
    color:#fff;
    border-radius:18px;
    padding:24px;
    box-shadow:0 12px 30px rgba(15,23,42,.12);
    position:relative;
    overflow:hidden;
}
.mc-hero:after{
    content:"";
    position:absolute;
    width:220px;
    height:220px;
    right:-80px;
    top:-100px;
    border-radius:999px;
    background:rgba(255,255,255,.07);
}
.mc-hero-icon{
    width:52px;
    height:52px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.14);
    font-size:25px;
    flex-shrink:0;
}
.mc-stat{
    background:#fff;
    border:1px solid #e2e8f0;
    border-radius:14px;
    padding:16px;
    min-height:104px;
    box-shadow:0 4px 14px rgba(15,23,42,.04);
}
.mc-stat-label{
    font-size:11px;
    font-weight:800;
    color:#64748b;
    text-transform:uppercase;
    letter-spacing:.04em;
}
.mc-stat-number{
    font-size:27px;
    line-height:1;
    font-weight:800;
    margin-top:10px;
    color:#0f172a;
}
.mc-filter-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    margin-bottom:14px;
}
.mc-table tbody tr:nth-child(even){
    background:#f8fafc;
}
.mc-table tbody tr:hover{
    background:#eef2ff;
}
.mc-table th{
    white-space:nowrap;
    font-size:11px;
    letter-spacing:.02em;
}
.mc-table td{
    vertical-align:top;
}
.mc-record-count{
    display:inline-flex;
    align-items:center;
    gap:7px;
    padding:7px 11px;
    border-radius:999px;
    background:#eef2ff;
    color:#3730a3;
    font-size:12px;
    font-weight:800;
}

/* Professional single-row maintenance filters on desktop */
.mc-filter-form{
    display:flex;
    align-items:flex-end;
    gap:12px;
    width:100%;
    flex-wrap:nowrap;
}
.mc-filter-form > div{min-width:0; flex:1 1 150px;}
.mc-filter-form .mc-filter-search{flex:2.4 1 330px;}
.mc-filter-form .mc-filter-type{flex:1.15 1 175px;}
.mc-filter-form .mc-filter-lab,
.mc-filter-form .mc-filter-office{flex:1.25 1 185px;}
.mc-filter-form .mc-filter-status{flex:1.15 1 175px;}
.mc-filter-form .mc-filter-scope{flex:1 1 145px;}
.mc-filter-form .mc-filter-submit{flex:0 0 145px;}
.mc-filter-form .mc-input{height:42px;}
.mc-filter-form .mc-btn{height:42px; width:100%; white-space:nowrap;}
@media(max-width:1199px){
    .mc-filter-form{flex-wrap:wrap;}
    .mc-filter-form > div,
    .mc-filter-form .mc-filter-search,
    .mc-filter-form .mc-filter-type,
    .mc-filter-form .mc-filter-lab,
    .mc-filter-form .mc-filter-office,
    .mc-filter-form .mc-filter-status,
    .mc-filter-form .mc-filter-scope,
    .mc-filter-form .mc-filter-submit{flex:1 1 220px;}
    .mc-filter-form .mc-filter-search{flex-basis:320px;}
}

@media(min-width:1200px){
    .mc-action-col{
        position:sticky;
        right:0;
        z-index:3;
        background:#fff;
        box-shadow:-6px 0 10px rgba(15,23,42,.06);
    }

    .mc-action-head{
        position:sticky;
        right:0;
        z-index:4;
        background:#0f172a;
    }
}

@media(max-width:800px){
    .mc-table{
        min-width:1080px;
    }
    .mc-hero{padding:18px}
    .mc-stat{min-height:96px;padding:13px}
    .mc-stat-number{font-size:23px}
}
</style>

<div class="mc-wrap">

    <?php if (isset($_GET['deleted'])): ?>
        <div class="mb-4 bg-emerald-50 border border-emerald-200
                    text-emerald-800 rounded-xl px-4 py-3 text-sm font-semibold">
            Maintenance record deleted successfully.
        </div>
    <?php endif; ?>

    <!-- PROFESSIONAL MAINTENANCE HERO -->
    <div class="mc-hero mb-5">
        <div class="relative z-10 flex flex-wrap items-center justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="mc-hero-icon">🔧</div>
                <div>
                    <div class="text-[11px] uppercase tracking-[.16em] text-indigo-200 font-bold">
                        NVTI Baddegama • Equipment Management
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold mt-1">
                        Maintenance Center
                    </h1>
                    <p class="text-sm text-slate-300 mt-1">
                        Monitor, review and manage equipment maintenance activity.
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <?php if ($isAdmin): ?>
                    <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-xs font-bold">
                        🛡️ Administrator View
                    </span>
                <?php elseif ($hasAssignedOffice): ?>
                    <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-xs font-bold">
                        🏢 Office / Store View
                    </span>
                <?php else: ?>
                    <span class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-white/10 border border-white/10 text-xs font-bold">
                        🧪 Laboratory View
                    </span>
                <?php endif; ?>

                <a href="equipment.php" class="mc-btn bg-white text-slate-900 hover:bg-slate-100">
                    Equipment Register
                </a>
            </div>
        </div>
    </div>

    <!-- MAINTENANCE STATUS SUMMARY -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-3 mb-5">
        <div class="mc-stat">
            <div class="mc-stat-label">Total Records</div>
            <div class="mc-stat-number"><?= $totalRecords ?></div>
            <div class="text-xs text-slate-400 mt-2">Current permitted view</div>
        </div>

        <div class="mc-stat">
            <div class="mc-stat-label">Completed</div>
            <div class="mc-stat-number text-emerald-600"><?= $maintenanceSummary['Completed'] ?></div>
            <div class="text-xs text-slate-400 mt-2">Completed maintenance</div>
        </div>

        <div class="mc-stat">
            <div class="mc-stat-label">Pending</div>
            <div class="mc-stat-number text-amber-600"><?= $maintenanceSummary['Pending'] ?></div>
            <div class="text-xs text-slate-400 mt-2">Needs attention</div>
        </div>

        <div class="mc-stat">
            <div class="mc-stat-label">Follow-up</div>
            <div class="mc-stat-number text-orange-600"><?= $maintenanceSummary['Follow-up Required'] ?></div>
            <div class="text-xs text-slate-400 mt-2">Requires follow-up</div>
        </div>

        <div class="mc-stat">
            <div class="mc-stat-label">Out of Service</div>
            <div class="mc-stat-number text-red-600"><?= $maintenanceSummary['Out of Service'] ?></div>
            <div class="text-xs text-slate-400 mt-2">Currently unavailable</div>
        </div>
    </div>

    <!-- FILTERS -->
    <div class="mc-card p-4 sm:p-5 mb-5">

        <div class="mc-filter-head">
            <div>
                <div class="font-bold text-slate-900">Filter Maintenance Records</div>
                <div class="text-xs text-slate-500 mt-1">Use the filters below to quickly locate a maintenance history record.</div>
            </div>
            <button type="button" onclick="mcClearFilters()" class="mc-btn mc-light">
                Reset Filters
            </button>
        </div>

        <form method="GET" action="maintenance_center.php" class="mc-filter-form">

            <div class="mc-filter-search">
                <label class="block text-xs font-bold text-slate-600 mb-1">Search</label>
                <input type="text" name="q" value="<?= mc_h($search) ?>" class="mc-input" placeholder="Asset ID, serial, equipment, issue, technician...">
            </div>

            <div class="mc-filter-type">
                <label class="block text-xs font-bold text-slate-600 mb-1">Equipment Type</label>
                <select name="type" class="mc-input">
                    <option value="">All Equipment Types</option>
                    <?php foreach ($equipmentTypes as $type): ?>
                        <option value="<?= (int)$type['id'] ?>" <?= $typeId === (int)$type['id'] ? 'selected' : '' ?>><?= mc_h($type['type_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($showLaboratoryFilter): ?>
            <div class="mc-filter-lab">
                <label class="block text-xs font-bold text-slate-600 mb-1">Laboratory</label>
                <select name="lab" class="mc-input">
                    <option value="">All Laboratories</option>
                    <?php foreach ($labs as $lab): ?>
                        <option value="<?= (int)$lab['id'] ?>" <?= $labId === (int)$lab['id'] ? 'selected' : '' ?>><?= mc_h($lab['lab_name']) ?> (<?= mc_h($lab['lab_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <?php if ($showOfficeFilter): ?>
            <div class="mc-filter-office">
                <label class="block text-xs font-bold text-slate-600 mb-1">Office / Store</label>
                <select name="office" class="mc-input">
                    <option value="">All Offices / Stores</option>
                    <?php foreach ($offices as $office): ?>
                        <option value="<?= (int)$office['id'] ?>" <?= $officeId === (int)$office['id'] ? 'selected' : '' ?>><?= mc_h($office['office_name']) ?> (<?= mc_h($office['office_code']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="mc-filter-status">
                <label class="block text-xs font-bold text-slate-600 mb-1">Maintenance Status</label>
                <select name="status" class="mc-input">
                    <option value="">All Statuses</option>
                    <?php foreach ($allowedStatuses as $s): ?>
                        <option value="<?= mc_h($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= mc_h($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if ($showScopeFilter): ?>
            <div class="mc-filter-scope">
                <label class="block text-xs font-bold text-slate-600 mb-1">Scope</label>
                <select name="scope" class="mc-input">
                    <option value="">All Scopes</option>
                    <option value="lab" <?= $scope === 'lab' ? 'selected' : '' ?>>Laboratory</option>
                    <option value="office" <?= $scope === 'office' ? 'selected' : '' ?>>Office / Store</option>
                </select>
            </div>
            <?php endif; ?>

            <div class="mc-filter-submit">
                <label class="block text-xs font-bold text-transparent mb-1 select-none">Action</label>
                <button type="submit" class="mc-btn mc-indigo">Search / Filter</button>
            </div>
        </form>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            var labSelect = document.querySelector('select[name="lab"]');
            var officeSelect = document.querySelector('select[name="office"]');
            var scopeSelect = document.querySelector('select[name="scope"]');

            if (labSelect && officeSelect && scopeSelect) {
                labSelect.addEventListener('change', function () {
                    if (this.value !== '') {
                        officeSelect.value = '';
                        scopeSelect.value = 'lab';
                    }
                });

                officeSelect.addEventListener('change', function () {
                    if (this.value !== '') {
                        labSelect.value = '';
                        scopeSelect.value = 'office';
                    }
                });

                scopeSelect.addEventListener('change', function () {
                    if (this.value === 'lab') {
                        officeSelect.value = '';
                    } else if (this.value === 'office') {
                        labSelect.value = '';
                    }
                });
            }
        });
        </script>

        <div class="mt-3 mb-2 text-xs text-slate-500">
            <?php if ($isAdmin): ?>
                Admin view: all Laboratory and Office / Store filters are available.
            <?php elseif ($hasAssignedLab && !$hasAssignedOffice): ?>
                Instructor / AI view: filters are limited to your assigned laboratory.
            <?php elseif ($hasAssignedOffice && !$hasAssignedLab): ?>
                Office / Store view: filters are limited to your assigned office.
            <?php endif; ?>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
            <?php if ($search !== ''): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Search: <strong><?= mc_h($search) ?></strong>
                </span>
            <?php endif; ?>

            <?php if ($typeId > 0): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Type: <strong>
                    <?php
                    foreach ($equipmentTypes as $type) {
                        if ((int)$type['id'] === $typeId) {
                            echo mc_h($type['type_name']);
                            break;
                        }
                    }
                    ?>
                    </strong>
                </span>
            <?php endif; ?>

            <?php if ($labId > 0): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Laboratory: <strong>
                    <?php foreach ($labs as $lab) {
                        if ((int)$lab['id'] === $labId) {
                            echo mc_h($lab['lab_name']);
                            break;
                        }
                    } ?>
                    </strong>
                </span>
            <?php endif; ?>

            <?php if ($officeId > 0): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Office / Store: <strong>
                    <?php foreach ($offices as $office) {
                        if ((int)$office['id'] === $officeId) {
                            echo mc_h($office['office_name']);
                            break;
                        }
                    } ?>
                    </strong>
                </span>
            <?php endif; ?>

            <?php if (in_array($status, $allowedStatuses, true)): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Status: <strong><?= mc_h($status) ?></strong>
                </span>
            <?php endif; ?>

            <?php if (in_array($scope, $allowedScopes, true)): ?>
                <span class="px-2 py-1 rounded-md bg-slate-100">
                    Scope: <strong>
                        <?= $scope === 'lab' ? 'Laboratory' : 'Office / Store' ?>
                    </strong>
                </span>
            <?php endif; ?>

            <?php if ($search === '' && $typeId <= 0 && $labId <= 0 && $officeId <= 0 && !in_array($status, $allowedStatuses, true) && !in_array($scope, $allowedScopes, true)): ?>
                <span>Showing all permitted maintenance records.</span>
            <?php endif; ?>
        </div>

        <script>
        function mcClearFilters() {
            window.location.href = 'maintenance_center.php';
        }
        </script>
    </div>

    <!-- RECORDS -->
    <div class="mc-card overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200 bg-white">

            <div class="flex flex-wrap items-center justify-between gap-3">

                <div>
                    <div class="flex items-center gap-2">
                        <div class="font-bold text-slate-900">Maintenance Records</div>
                        <span class="mc-record-count"><?= $totalRecords ?> records</span>
                    </div>

                    <div class="text-xs text-slate-500 mt-1">
                        Review service history, issues, actions and current maintenance status.
                    </div>
                </div>

                <div class="text-xs text-slate-500">
                    <span class="font-semibold text-slate-700">Last loaded view:</span> current database records
                </div>

            </div>

        </div>

        <?php if ($records): ?>

            <div class="overflow-x-auto">

                <table class="mc-table w-full text-xs">

                    <thead class="bg-slate-900 text-white">

                        <tr>

                            <th class="px-3 py-3 text-left">#</th>
                            <th class="px-3 py-3 text-left">Service Date</th>
                            <th class="px-3 py-3 text-left">Equipment ID</th>
                            <th class="px-3 py-3 text-left">Equipment Details</th>
                            <th class="px-3 py-3 text-left">Location</th>
                            <th class="px-3 py-3 text-left">Issue / Observation</th>
                            <th class="px-3 py-3 text-left">Action Taken</th>
                            <th class="px-3 py-3 text-left">Technician</th>
                            <th class="px-3 py-3 text-left">Maintenance Cost</th>
                            <th class="px-3 py-3 text-left">Status</th>
                            <th class="px-3 py-3 text-center mc-action-head">Action</th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                    <?php foreach ($records as $index => $row): ?>

                        <?php

                        $recordStatus = (string)($row['status'] ?? '');

                        if ($recordStatus === 'Completed') {
                            $statusClass = 'mc-pill mc-completed';
                        } elseif ($recordStatus === 'Pending') {
                            $statusClass = 'mc-pill mc-pending';
                        } elseif ($recordStatus === 'Follow-up Required') {
                            $statusClass = 'mc-pill mc-follow';
                        } else {
                            $statusClass = 'mc-pill mc-out';
                        }

                        $isOffice = !empty($row['office_name']);

                        if ($isOffice) {
                            $scopeClass = 'mc-pill mc-office';
                            $scopeText = 'Office / Store';
                            $location = trim(
                                ($row['office_name'] ?? '') .
                                ' • ' .
                                ($row['office_code'] ?? '')
                            );
                        } else {
                            $scopeClass = 'mc-pill mc-lab';
                            $scopeText = 'Laboratory';
                            $location = trim(
                                ($row['lab_name'] ?? '') .
                                ' • ' .
                                ($row['lab_code'] ?? '')
                            );
                        }

                        ?>

                        <tr class="mc-record-row hover:bg-slate-50">

                            <td class="px-3 py-3 text-slate-500">
                                <?= $index + 1 ?>
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                <?= mc_h($row['maintenance_date']) ?>
                            </td>

                            <td class="px-3 py-3">

                                <div class="mc-equipment-id whitespace-nowrap">
                                    <?= mc_h($row['itemno']) ?>
                                </div>
                                <div class="mc-db-id">DB ID <?= (int)$row['equipment_id'] ?></div>

                            </td>

                            <td class="px-3 py-3">

                                <div class="mc-detail-title">
                                    <?= mc_h($row['type_name']) ?>
                                </div>
                                <div class="mc-detail-sub">
                                    <?= mc_h($row['description_model']) ?>
                                </div>
                                <?php if (!empty($row['serial_no'])): ?>
                                    <div class="mc-action-note">SN: <?= mc_h($row['serial_no']) ?></div>
                                <?php endif; ?>

                            </td>

                            <td class="px-3 py-3">

                                <div class="mb-1">
                                    <span class="<?= $scopeClass ?>">
                                        <?= mc_h($scopeText) ?>
                                    </span>
                                </div>

                                <div class="mc-location">
                                    <?= mc_h($location) ?>
                                </div>

                            </td>

                            <td class="px-3 py-3">
                                <div class="mc-text-cell" title="<?= mc_h($row['issue_observation']) ?>">
                                    <?= mc_h($row['issue_observation']) ?>
                                </div>
                            </td>

                            <td class="px-3 py-3">
                                <div class="mc-text-cell" title="<?= mc_h($row['action_taken']) ?>">
                                    <?= mc_h($row['action_taken']) ?>
                                </div>
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">
                                <?= mc_h($row['technician']) ?>
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap font-semibold">
                                LKR <?= number_format((float)($row['maintenance_cost'] ?? 0), 2) ?>
                            </td>

                            <td class="px-3 py-3 whitespace-nowrap">

                                <span class="<?= $statusClass ?>">
                                    <?= mc_h($recordStatus) ?>
                                </span>

                            </td>

                            <td class="px-3 py-3 mc-action-col">

                                <div class="mc-actions">

                                    <!-- ADD / VIEW MAINTENANCE -->
                                    <a
                                        href="maintenance.php?equipment_id=<?= (int)$row['equipment_id'] ?>"
                                        class="mc-btn mc-green !py-2 !px-2 !text-[10px]"
                                    >
                                        Add / View
                                    </a>

                                    <!-- EDIT -->
                                    <a
                                        href="maintenance.php?equipment_id=<?= (int)$row['equipment_id'] ?>&edit_id=<?= (int)$row['maintenance_id'] ?>"
                                        class="mc-btn mc-indigo !py-2 !px-2 !text-[10px]"
                                    >
                                        Edit
                                    </a>

                                    <!-- DELETE -->
                                    <form
                                        method="POST"
                                        action="maintenance_center.php"
                                        onsubmit="return confirm('Delete this maintenance record? This cannot be undone.');"
                                    >

                                        <input type="hidden"
                                               name="form_action"
                                               value="delete">

                                        <input type="hidden"
                                               name="maintenance_id"
                                               value="<?= (int)$row['maintenance_id'] ?>">

                                        <input type="hidden"
                                               name="equipment_id"
                                               value="<?= (int)$row['equipment_id'] ?>">

                                        <button
                                            type="submit"
                                            class="mc-btn mc-red !py-2 !px-2 !text-[10px]"
                                        >
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="py-16 text-center">

                <div class="text-4xl mb-3">🔧</div>

                <h3 class="font-bold text-slate-800">
                    No Maintenance Records
                </h3>

                <p class="text-sm text-slate-500 mt-1">
                    No maintenance records match your current filters.
                </p>

                <div class="mt-5">
                    <a href="equipment.php"
                       class="mc-btn mc-green">
                        Open Equipment
                    </a>
                </div>

            </div>

        <?php endif; ?>

    </div>

</div>

<?php require 'include/footer.php'; ?>
