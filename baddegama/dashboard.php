<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Role Aware Equipment Dashboard - STEP 7
|--------------------------------------------------------------------------
| Uses the Step 6 equipment permission helper.
| Admin       -> all labs / all equipment
| Instructor  -> only labs/equipment assigned through instructor_labs
|
| Expected existing tables:
|   staff, course, instructor_courses, instructor_labs,
|   labs, equipment, equipment_types, equipment_maintenance
|--------------------------------------------------------------------------
*/

$pageTitle = 'Dashboard';

require 'include/auth.php';
require 'include/equipment_permission.php';
require 'include/header.php';

$staff = nvti_current_staff($con);
if (!$staff) {
    http_response_code(403);
    die('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);
$isOfficeManager = bdg_is_office_manager();
$fullName = trim(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? ''));
if ($fullName === '') {
    $fullName = $staff['staff_id'];
}

/* Logged-in user's profile photo — resolve from staff table for ALL roles. */
$profilePhoto = '';
$lookupStaffId = trim((string)($staff['staff_id'] ?? ''));
$lookupServiceId = trim((string)($staff['service_id'] ?? ''));

/* Admin login: bdg_staff_id contains admin.serviceid (e.g. S001 / 1119).
   nvti_current_staff() returns a normalized admin record without service_id,
   so use the session value to find the matching staff.service_id. */
if ($lookupServiceId === '' && $isAdmin) {
    $lookupServiceId = trim((string)($_SESSION['bdg_staff_id'] ?? ''));
}

/* 1) Exact staff_id match — works for MA / AI / Instructor. */
if ($lookupStaffId !== '') {
    $photoStmt = $con->prepare("
        SELECT profile_photo
        FROM staff
        WHERE staff_id = ?
          AND status = 'active'
        LIMIT 1
    ");
    if ($photoStmt) {
        $photoStmt->bind_param('s', $lookupStaffId);
        $photoStmt->execute();
        $photoRow = $photoStmt->get_result()->fetch_assoc();
        $photoStmt->close();
        if ($photoRow) {
            $profilePhoto = trim((string)($photoRow['profile_photo'] ?? ''));
        }
    }
}

/* 2) service_id fallback — important for Admin / Ravi sessions. */
if ($profilePhoto === '' && $lookupServiceId !== '') {
    $photoStmt = $con->prepare("
        SELECT profile_photo
        FROM staff
        WHERE service_id = ?
          AND status = 'active'
        LIMIT 1
    ");
    if ($photoStmt) {
        $photoStmt->bind_param('s', $lookupServiceId);
        $photoStmt->execute();
        $photoRow = $photoStmt->get_result()->fetch_assoc();
        $photoStmt->close();
        if ($photoRow) {
            $profilePhoto = trim((string)($photoRow['profile_photo'] ?? ''));
        }
    }
}

/* Uploaded profile photos are stored in public_html/uploads/profile_photos/. */
if ($profilePhoto !== '') {
    $cleanPhoto = basename(str_replace('\\', '/', $profilePhoto));
    $profilePhotoUrl = '/uploads/profile_photos/' . rawurlencode($cleanPhoto);
} else {
    /* Keep existing default, but the browser fallback below also supports
       the existing Admin filename `avator1.jpg` if that file is present. */
    $profilePhotoUrl = '/uploads/profile_photos/avatar1.jpg';
}

/* -------------------------------------------------------------
   Helper: execute a simple prepared COUNT query.
   ------------------------------------------------------------- */
function nvti_step7_count($con, $sql, $bind = '', $params = []) {
    $stmt = $con->prepare($sql);
    if (!$stmt) return 0;

    if ($bind !== '') {
        $stmt->bind_param($bind, ...$params);
    }

    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return (int)($row['total'] ?? 0);
}

/* -------------------------------------------------------------
   Permission-aware equipment JOIN / WHERE.
   ------------------------------------------------------------- */
$permission = nvti_equipment_list_permission($con);
$equipmentJoin = $permission['join'];
$equipmentWhere = $permission['where'];
$equipmentParams = $permission['params'];
$equipmentBind = $permission['bind'];

$equipmentCount = nvti_step7_count(
    $con,
    "SELECT COUNT(DISTINCT e.id) AS total
     FROM equipment e
     $equipmentJoin
     WHERE $equipmentWhere",
    $equipmentBind,
    $equipmentParams
);

$activeCount = nvti_step7_count(
    $con,
    "SELECT COUNT(DISTINCT e.id) AS total
     FROM equipment e
     $equipmentJoin
     WHERE $equipmentWhere AND e.status = 'Active'",
    $equipmentBind,
    $equipmentParams
);

$maintenanceCount = nvti_step7_count(
    $con,
    "SELECT COUNT(DISTINCT em.id) AS total
     FROM equipment_maintenance em
     INNER JOIN equipment e ON e.id = em.equipment_id
     $equipmentJoin
     WHERE $equipmentWhere
       AND em.status IN ('Pending','Follow-up Required','Out of Service')",
    $equipmentBind,
    $equipmentParams
);

$damagedCount = nvti_step7_count(
    $con,
    "SELECT COUNT(DISTINCT e.id) AS total
     FROM equipment e
     $equipmentJoin
     WHERE $equipmentWhere AND e.status = 'Damaged'",
    $equipmentBind,
    $equipmentParams
);

$missingCount = nvti_step7_count(
    $con,
    "SELECT COUNT(DISTINCT e.id) AS total
     FROM equipment e
     $equipmentJoin
     WHERE $equipmentWhere AND e.status = 'Missing'",
    $equipmentBind,
    $equipmentParams
);

/* -------------------------------------------------------------
   Admin: all labs.
   Instructor: assigned labs only.
   ------------------------------------------------------------- */
$labCount = 0;
$labs = [];

if ($isAdmin) {
    $labCount = nvti_step7_count(
        $con,
        "SELECT COUNT(*) AS total FROM labs WHERE status = 'Active'"
    );

    $result = $con->query(
        "SELECT id, lab_code, lab_name, course_no, location
         FROM labs
         WHERE status = 'Active'
         ORDER BY lab_name ASC"
    );

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $labs[] = $row;
        }
    }
} else {
    /*
     * STRICT INSTRUCTOR LAB SCOPE
     *
     * instructor_courses controls course visibility only.
     * It must NOT grant laboratory/equipment access.
     * instructor_labs is the only source of lab access.
     */
    $stmt = $con->prepare(
        "SELECT DISTINCT
                l.id, l.lab_code, l.lab_name, l.course_no, l.location
         FROM labs l
         INNER JOIN instructor_labs il
           ON il.lab_id = l.id
          AND il.staff_id = ?
          AND il.status = 'active'
         WHERE l.status = 'Active'
         ORDER BY l.lab_name ASC"
    );

    if ($stmt) {
        $stmt->bind_param('s', $staff['staff_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $labs[] = $row;
        }

        $stmt->close();
    }

    $labCount = count($labs);
}

/* -------------------------------------------------------------
   Instructor courses.
   ------------------------------------------------------------- */
$courses = [];
if ($isInstructor) {
    $stmt = $con->prepare(
        "SELECT DISTINCT
                ic.course_no,
                c.course_name,
                c.nvq_level
         FROM instructor_courses ic
         LEFT JOIN course c ON c.course_no = ic.course_no
         WHERE ic.staff_id = ?
           AND ic.status = 'active'
         ORDER BY c.course_name ASC, ic.course_no ASC"
    );

    if ($stmt) {
        $stmt->bind_param('s', $staff['staff_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
        $stmt->close();
    }
}

$courseCount = count($courses);

/* -------------------------------------------------------------
   Recent permitted equipment.
   ------------------------------------------------------------- */
$recentEquipment = [];

$sql = "SELECT DISTINCT
            e.id,
            e.itemno,
            e.description_model,
            e.status,
            e.location,
            l.lab_name,
            t.type_name
        FROM equipment e
        INNER JOIN labs l ON l.id = e.lab_id
        INNER JOIN equipment_types t ON t.id = e.equipment_type_id
        $equipmentJoin
        WHERE $equipmentWhere
        ORDER BY e.updated_at DESC, e.id DESC
        LIMIT 10";

$stmt = $con->prepare($sql);
if ($stmt) {
    if ($equipmentBind !== '') {
        $stmt->bind_param($equipmentBind, ...$equipmentParams);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $recentEquipment[] = $row;
    }
    $stmt->close();
}

/* -------------------------------------------------------------
   Recent maintenance items for permitted equipment.
   ------------------------------------------------------------- */
$recentMaintenance = [];

$sql = "SELECT
            em.id,
            em.maintenance_date,
            em.status,
            em.issue_observation,
            e.id AS equipment_id,
            e.itemno,
            l.lab_name
        FROM equipment_maintenance em
        INNER JOIN equipment e ON e.id = em.equipment_id
        INNER JOIN labs l ON l.id = e.lab_id
        $equipmentJoin
        WHERE $equipmentWhere
        ORDER BY em.maintenance_date DESC, em.id DESC
        LIMIT 8";

$stmt = $con->prepare($sql);
if ($stmt) {
    if ($equipmentBind !== '') {
        $stmt->bind_param($equipmentBind, ...$equipmentParams);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $recentMaintenance[] = $row;
    }
    $stmt->close();
}
?>

<div class="max-w-7xl mx-auto">

    <!-- HERO -->
    <div class="bg-slate-900 text-white rounded-2xl p-6 mb-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="text-xs uppercase tracking-wider text-slate-400 font-semibold">
                    NVTI Baddegama • Equipment Management
                </div>
                <h1 class="<?= $isAdmin ? 'text-xl md:text-3xl' : 'text-2xl md:text-3xl' ?> font-bold mt-1">
                    <?= $isAdmin ? 'Administrator Dashboard' : ($isOfficeManager && !$isInstructor ? 'Office / Store Dashboard' : 'Instructor Dashboard') ?>
                </h1>
                <p class="text-slate-300 text-sm mt-2">
                    Welcome, <?= htmlspecialchars($fullName) ?>
                    • <?= htmlspecialchars($staff['position'] ?? '') ?>
                </p>
            </div>

            <div class="flex items-center gap-4">

                <div class="relative shrink-0">
                    <img
                        src="<?= htmlspecialchars($profilePhotoUrl) ?>"
                        alt="<?= htmlspecialchars($fullName) ?>"
                        class="w-20 h-20 rounded-full object-cover border-4 border-emerald-500 bg-white shadow-lg"
                        onerror="if(this.dataset.fallback==='1'){this.onerror=null;this.src='/uploads/profile_photos/avatar1.jpg';}else{this.dataset.fallback='1';this.src='/uploads/profile_photos/avator1.jpg';}"
                    >
                    <span class="absolute bottom-1 right-1 w-4 h-4 rounded-full bg-emerald-400 border-2 border-slate-900"></span>
                </div>

                <div class="text-right">
                    <div class="font-bold text-lg">
                        <?= htmlspecialchars($fullName) ?>
                    </div>

                    <div class="text-sm text-slate-300">
                        <?= htmlspecialchars($staff['position'] ?? '') ?>
                    </div>

                    <div class="text-xs text-slate-400 mt-1">
                        Staff ID:
                        <span class="font-semibold text-slate-200">
                            <?= htmlspecialchars($staff['staff_id']) ?>
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php if ($isInstructor): ?>
        <!-- INSTRUCTOR SCOPE -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">

            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="text-xs uppercase text-slate-400 font-semibold">My Courses</div>
                        <div class="text-2xl font-bold text-slate-900 mt-1"><?= $courseCount ?></div>
                    </div>
                    <div class="text-3xl">🎓</div>
                </div>

                <?php if ($courses): ?>
                    <div class="space-y-2">
                        <?php foreach ($courses as $course): ?>
                            <div class="border rounded-lg p-3">
                                <div class="font-semibold text-sm text-slate-800">
                                    <?= htmlspecialchars($course['course_name'] ?: 'Course') ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-1">
                                    <?= htmlspecialchars($course['course_no']) ?>
                                    <?php if ($course['nvq_level'] !== null): ?>
                                        • NVQ <?= (int)$course['nvq_level'] ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-sm text-slate-500">No active course assignment found.</div>
                <?php endif; ?>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <div class="text-xs uppercase text-slate-400 font-semibold">My Laboratories</div>
                        <div class="text-2xl font-bold text-slate-900 mt-1"><?= $labCount ?></div>
                    </div>
                    <div class="text-3xl">🏫</div>
                </div>

                <?php if ($labs): ?>
                    <div class="space-y-2">
                        <?php foreach ($labs as $lab): ?>
                            <div class="border rounded-lg p-3 flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold text-sm text-slate-800">
                                        <?= htmlspecialchars($lab['lab_name']) ?>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        <?= htmlspecialchars($lab['lab_code']) ?>
                                        <?php if (!empty($lab['course_no'])): ?>
                                            • <?= htmlspecialchars($lab['course_no']) ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <a href="equipment.php?lab=<?= (int)$lab['id'] ?>"
                                   class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                    Equipment →
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-sm text-slate-500">No laboratory assignment found.</div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- STAT CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3 mb-6">

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Labs</div>
            <div class="text-3xl font-bold mt-1"><?= $labCount ?></div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Equipment</div>
            <div class="text-3xl font-bold mt-1"><?= $equipmentCount ?></div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Active</div>
            <div class="text-3xl font-bold text-emerald-600 mt-1"><?= $activeCount ?></div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Attention</div>
            <div class="text-3xl font-bold text-amber-600 mt-1"><?= $maintenanceCount ?></div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Damaged</div>
            <div class="text-3xl font-bold text-red-600 mt-1"><?= $damagedCount ?></div>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs text-slate-500 uppercase">Missing</div>
            <div class="text-3xl font-bold text-slate-700 mt-1"><?= $missingCount ?></div>
        </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Quick Actions</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Actions are limited to the equipment scope permitted for this account.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <a href="equipment.php"
               class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                <div class="text-2xl mb-2">🖥️</div>
                <div class="font-semibold text-sm">My Equipment</div>
                <div class="text-xs text-slate-500 mt-1">View permitted assets</div>
            </a>

            <a href="download_all_qr_permission_block.php"
               class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                <div class="text-2xl mb-2">🔳</div>
                <div class="font-semibold text-sm">QR Codes</div>
                <div class="text-xs text-slate-500 mt-1">Permitted equipment only</div>
            </a>

            <?php if ($isAdmin): ?>
                <a href="bulk_qr_print.php"
                   class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 hover:bg-emerald-100 transition">
                    <div class="text-2xl mb-2">🖨️</div>
                    <div class="font-semibold text-sm text-emerald-800">Bulk QR Printing</div>
                    <div class="text-xs text-emerald-700 mt-1">Print 4 × 5 A4 QR stickers</div>
                </a>
            <?php endif; ?>

            <?php if ($isAdmin): ?>
                <a href="office_assignment.php"
                   class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="text-2xl mb-2">🏢</div>
                    <div class="font-semibold text-sm">Office Assignment</div>
                    <div class="text-xs text-slate-500 mt-1">Assign staff to Office / Store</div>
                </a>

                <a href="office_management.php"
                   class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                    <div class="text-2xl mb-2">🏛️</div>
                    <div class="font-semibold text-sm">Office Management</div>
                    <div class="text-xs text-slate-500 mt-1">Add, edit &amp; manage Offices / Stores</div>
                </a>
            <?php endif; ?>

            <a href="maintenance_center.php?status=Pending"
               class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                <div class="text-2xl mb-2">⏳</div>
                <div class="font-semibold text-sm">Pending Maintenance</div>
                <div class="text-xs text-slate-500 mt-1">Follow-up items</div>
            </a>

            <a href="equipment.php"
               class="rounded-xl border border-slate-200 p-4 hover:bg-slate-50 transition">
                <div class="text-2xl mb-2">⚠️</div>
                <div class="font-semibold text-sm">Check Equipment</div>
                <div class="text-xs text-slate-500 mt-1">Review equipment status</div>
            </a>

            <?php if ($isAdmin): ?>

                <a href="reports_center.php"
                   class="rounded-xl border border-blue-200 bg-blue-50 p-4 hover:bg-blue-100 transition">
                    <div class="text-2xl mb-2">📊</div>
                    <div class="font-semibold text-sm text-blue-800">Reports Center</div>
                    <div class="text-xs text-blue-700 mt-1">Management &amp; asset reports</div>
                </a>

            <?php elseif ($isInstructor): ?>

                <a href="instructor_reports_center.php"
                   class="rounded-xl border border-blue-200 bg-blue-50 p-4 hover:bg-blue-100 transition">
                    <div class="text-2xl mb-2">📊</div>
                    <div class="font-semibold text-sm text-blue-800">My Reports</div>
                    <div class="text-xs text-blue-700 mt-1">Instructor reports</div>
                </a>

            <?php endif; ?>

        </div>
    </div>

    <?php if ($isAdmin): ?>
        <!-- ADMIN: BULK QR PRINTING -->
        <div class="bg-white border border-slate-200 rounded-xl p-5 mb-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center text-2xl">
                        🖨️
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Bulk QR Sticker Printing</h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Generate and print equipment QR stickers in A4 format.
                            Designed for 4 × 5 stickers per page.
                        </p>
                        <p class="text-xs text-slate-400 mt-1">
                            Admin access • All equipment
                        </p>
                    </div>
                </div>

                <a href="bulk_qr_print.php"
                   class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                    🖨️ Open Bulk QR Printing
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- RECENT EQUIPMENT + MAINTENANCE -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b bg-slate-50">
                <h2 class="font-bold text-slate-900">My Equipment</h2>
                <p class="text-xs text-slate-500 mt-1">
                    <?= $isAdmin ? 'All equipment' : ($isOfficeManager ? 'Equipment from assigned laboratories and offices / stores' : 'Equipment from assigned laboratories') ?>
                </p>
            </div>

            <?php if ($recentEquipment): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-900 text-white">
                            <tr>
                                <th class="px-3 py-2 text-left">Asset</th>
                                <th class="px-3 py-2 text-left">Lab</th>
                                <th class="px-3 py-2 text-left">Status</th>
                                <th class="px-3 py-2 text-center">Open</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($recentEquipment as $item): ?>
                                <?php
                                $status = $item['status'] ?? '';
                                $statusClass = 'bg-slate-100 text-slate-700';
                                if ($status === 'Active') $statusClass = 'bg-emerald-100 text-emerald-700';
                                if ($status === 'Under Maintenance') $statusClass = 'bg-amber-100 text-amber-700';
                                if ($status === 'Damaged') $statusClass = 'bg-red-100 text-red-700';
                                if ($status === 'Missing') $statusClass = 'bg-slate-200 text-slate-800';
                                ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-3 py-2">
                                        <div class="font-semibold text-slate-800">
                                            <?= htmlspecialchars($item['itemno']) ?>
                                        </div>
                                        <div class="text-slate-500 truncate max-w-[180px]">
                                            <?= htmlspecialchars($item['description_model'] ?? '') ?>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?= htmlspecialchars($item['lab_name']) ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <span class="px-2 py-1 rounded-full font-semibold <?= $statusClass ?>">
                                            <?= htmlspecialchars($status) ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <a href="maintenance.php?equipment_id=<?= (int)$item['id'] ?>"
                                           class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="p-8 text-center text-sm text-slate-500">
                    No permitted equipment found.
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b bg-slate-50">
                <h2 class="font-bold text-slate-900">Recent Maintenance</h2>
                <p class="text-xs text-slate-500 mt-1">Latest records for permitted equipment</p>
            </div>

            <?php if ($recentMaintenance): ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($recentMaintenance as $row): ?>
                        <?php
                        $status = $row['status'] ?? '';
                        $statusClass = 'bg-slate-100 text-slate-700';
                        if ($status === 'Completed') $statusClass = 'bg-emerald-100 text-emerald-700';
                        if ($status === 'Pending') $statusClass = 'bg-amber-100 text-amber-700';
                        if ($status === 'Follow-up Required') $statusClass = 'bg-orange-100 text-orange-700';
                        if ($status === 'Out of Service') $statusClass = 'bg-red-100 text-red-700';
                        ?>
                        <a href="maintenance.php?equipment_id=<?= (int)$row['equipment_id'] ?>"
                           class="block p-4 hover:bg-slate-50">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <div class="font-semibold text-sm text-slate-800">
                                        <?= htmlspecialchars($row['itemno']) ?>
                                    </div>
                                    <div class="text-xs text-slate-500 mt-1">
                                        <?= htmlspecialchars($row['lab_name']) ?>
                                        • <?= htmlspecialchars($row['maintenance_date']) ?>
                                    </div>
                                </div>
                                <span class="px-2 py-1 rounded-full text-[11px] font-semibold <?= $statusClass ?> whitespace-nowrap">
                                    <?= htmlspecialchars($status) ?>
                                </span>
                            </div>
                            <?php if (!empty($row['issue_observation'])): ?>
                                <div class="text-xs text-slate-600 mt-2 truncate">
                                    <?= htmlspecialchars($row['issue_observation']) ?>
                                </div>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center text-sm text-slate-500">
                    No maintenance records found.
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require 'include/footer.php'; ?>