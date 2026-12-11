<?php
/*
 * NVTI Baddegama - Equipment Management
 * STEP 8: Instructor Equipment Management
 *
 * Admin       -> all equipment
 * Instructor  -> equipment in assigned labs only
 *
 * Instructor actions:
 *   Add / View / Edit / Delete / Maintenance / QR / Export
 *   within assigned laboratory scope only
 * Admin actions:
 *   Add / View / Edit / Delete / Maintenance / QR / Export
 *   across all laboratories
 */
$pageTitle = 'Equipment Management';
require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);
if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);

/*
 * Office / Store access is controlled by staff_offices.
 * Equipment type is NOT used to decide ownership.
 */
function step8_can_access_office($con, $officeId, $staffId) {
    $s = $con->prepare(
        "SELECT id
         FROM staff_offices
         WHERE staff_id = ?
           AND office_id = ?
           AND status = 'active'
         LIMIT 1"
    );
    if (!$s) return false;

    $s->bind_param('si', $staffId, $officeId);
    $s->execute();
    $ok = $s->get_result()->num_rows > 0;
    $s->close();
    return $ok;
}

$officeIds = [];
$officeRows = [];
$officeResult = $con->prepare(
    "SELECT o.id, o.office_code, o.office_name, o.office_type
     FROM offices o
     INNER JOIN staff_offices so ON so.office_id = o.id
     WHERE so.staff_id = ?
       AND so.status = 'active'
       AND o.status = 'Active'
     ORDER BY o.office_type, o.office_name"
);
if ($officeResult) {
    $officeResult->bind_param('s', $staff['staff_id']);
    $officeResult->execute();
    $or = $officeResult->get_result();
    while ($row = $or->fetch_assoc()) {
        $officeIds[] = (int)$row['id'];
        $officeRows[] = $row;
    }
    $officeResult->close();
}

$isOfficeManager = count($officeIds) > 0;

if (!$isAdmin && !$isInstructor && !$isOfficeManager) {
    http_response_code(403);
    exit('403 - Equipment access is not available for this account.');
}

function step8_e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$q = trim($_GET['q'] ?? '');
$labId = (int)($_GET['lab'] ?? 0);
$typeId = (int)($_GET['type'] ?? 0);
$status = trim($_GET['status'] ?? '');

/* -------------------------------------------------------------
   Permission-aware labs and offices for the filters.
   ------------------------------------------------------------- */
$labs = [];

if ($isAdmin) {
    $result = $con->query(
        "SELECT id, lab_code, lab_name
         FROM labs
         WHERE status = 'Active'
         ORDER BY lab_name"
    );

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $labs[] = $row;
        }
    }
} else {
    /*
     * Instructor lab access is controlled ONLY by instructor_labs.
     */
    $stmt = $con->prepare(
        "SELECT DISTINCT l.id, l.lab_code, l.lab_name
         FROM labs l
         INNER JOIN instructor_labs il
           ON il.lab_id = l.id
          AND il.staff_id = ?
          AND il.status = 'active'
         WHERE l.status = 'Active'
         ORDER BY l.lab_name"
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
}

/* Admin sees all offices; other users see only assigned offices. */
$offices = [];

if ($isAdmin) {
    $result = $con->query(
        "SELECT id, office_code, office_name, office_type
         FROM offices
         WHERE status = 'Active'
         ORDER BY office_type, office_name"
    );

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $offices[] = $row;
        }
    }
} else {
    $offices = $officeRows;
}

/* -------------------------------------------------------------
   Equipment types.
   ------------------------------------------------------------- */
$types = [];
$result = $con->query(
    "SELECT id, type_name
     FROM equipment_types
     ORDER BY type_name"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $types[] = $row;
    }
}

/* -------------------------------------------------------------
   Permission-aware equipment scope.
   Admin -> all.
   Instructor -> assigned labs only.
   Office staff -> assigned offices only.
   ------------------------------------------------------------- */
$where = [];
$params = [];
$bind = '';

if ($isAdmin) {
    $where[] = '1=1';
} else {
    $scopeParts = [];

    if ($isInstructor) {
        $scopeParts[] = "e.lab_id IN (
            SELECT il_scope.lab_id
            FROM instructor_labs il_scope
            WHERE il_scope.staff_id = ?
              AND il_scope.status = 'active'
        )";
        $params[] = $staff['staff_id'];
        $bind .= 's';
    }

    if ($isOfficeManager) {
        $placeholders = implode(',', array_fill(0, count($officeIds), '?'));
        $scopeParts[] = "e.office_id IN ($placeholders)";

        foreach ($officeIds as $oid) {
            $params[] = $oid;
            $bind .= 'i';
        }
    }

    if (!$scopeParts) {
        $where[] = '1=0';
    } else {
        $where[] = '(' . implode(' OR ', $scopeParts) . ')';
    }
}

if ($q !== '') {
    $where[] = '(e.itemno LIKE ?
              OR e.description_model LIKE ?
              OR e.serial_no LIKE ?
              OR e.ib_no LIKE ?
              OR e.location LIKE ?)';

    $search = '%' . $q . '%';
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $params[] = $search;
    $bind .= 'sssss';
}

if ($labId > 0) {
    if (!nvti_can_access_lab($con, $labId)) {
        http_response_code(403);
        exit('403 - You do not have permission to view this laboratory.');
    }

    $where[] = 'e.lab_id = ?';
    $params[] = $labId;
    $bind .= 'i';
}

$officeId = (int)($_GET['office'] ?? 0);

if ($officeId > 0) {
    if (!$isAdmin && !step8_can_access_office($con, $officeId, $staff['staff_id'])) {
        http_response_code(403);
        exit('403 - You do not have permission to view this office / store.');
    }

    $where[] = 'e.office_id = ?';
    $params[] = $officeId;
    $bind .= 'i';
}

if ($typeId > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $typeId;
    $bind .= 'i';
}

$allowedStatuses = ['Active', 'Damaged', 'Missing', 'Disposed', 'Under Maintenance'];
if ($status !== '' && in_array($status, $allowedStatuses, true)) {
    $where[] = 'e.status = ?';
    $params[] = $status;
    $bind .= 's';
}

$sql = "SELECT DISTINCT
            e.id,
            e.itemno,
            e.ib_no,
            e.gro_no,
            e.gio_no,
            e.description_model,
            e.serial_no,
            e.qty,
            e.status,
            e.location,
            e.lab_id,
            e.office_id,
            l.lab_code,
            l.lab_name,
            o.office_code,
            o.office_name,
            o.office_type,
            t.type_name
        FROM equipment e
        LEFT JOIN labs l ON l.id = e.lab_id
        LEFT JOIN offices o ON o.id = e.office_id
        INNER JOIN equipment_types t ON t.id = e.equipment_type_id
        WHERE " . implode(' AND ', $where) . "
        ORDER BY e.itemno ASC";

$stmt = $con->prepare($sql);
$list = false;

if ($stmt) {
    if ($bind !== '') {
        $stmt->bind_param($bind, ...$params);
    }
    $stmt->execute();
    $list = $stmt->get_result();
}

/* Count current result. */
$total = $list ? $list->num_rows : 0;

$exportParams = http_build_query([
    'q' => $q,
    'lab' => $labId,
    'office' => $officeId,
    'type' => $typeId,
    'status' => $status
]);

require 'include/header.php';
?>

<style>
/* =========================================================
   NVTI Baddegama - Equipment Management UI Polish
   Existing PHP/data/permission logic preserved.
   ========================================================= */

.eq-page{
    max-width:1320px;
    margin:0 auto;
}

.eq-hero{
    position:relative;
    overflow:hidden;
    border-radius:16px;
    padding:24px 26px;
    margin-bottom:18px;
    background:linear-gradient(135deg,#0f2748 0%,#173e70 60%,#1e5b8f 100%);
    color:#fff;
    box-shadow:0 10px 28px rgba(15,39,72,.12);
}

.eq-hero:after{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    right:-55px;
    top:-70px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}

.eq-kicker{
    font-size:9px;
    letter-spacing:1.3px;
    text-transform:uppercase;
    font-weight:800;
    opacity:.8;
}

.eq-title{
    margin:4px 0 5px;
    font-size:27px;
    font-weight:900;
    letter-spacing:-.4px;
}

.eq-subtitle{
    margin:0;
    font-size:11px;
    line-height:1.5;
    opacity:.9;
}

.eq-badges{
    display:flex;
    flex-wrap:wrap;
    gap:7px;
    margin-top:12px;
}

.eq-badge{
    padding:5px 9px;
    border-radius:999px;
    background:rgba(255,255,255,.12);
    border:1px solid rgba(255,255,255,.12);
    font-size:9px;
}

.eq-panel{
    border:1px solid #dbe4ee;
    border-radius:13px;
    background:#fff;
    box-shadow:0 4px 14px rgba(15,39,72,.035);
}

.eq-panel-head{
    padding:14px 16px;
    border-bottom:1px solid #e2e8f0;
}

.eq-panel-head h2{
    margin:0;
    color:#0f2748;
    font-size:15px;
}

.eq-panel-head p{
    margin:3px 0 0;
    color:#64748b;
    font-size:9px;
}

.eq-access{
    border-left:4px solid #0f2748;
    background:#f8fafc;
    border-radius:8px;
}

.eq-filter{
    box-shadow:0 4px 14px rgba(15,39,72,.035);
}

.eq-table{
    border-collapse:separate !important;
    border-spacing:0;
}

.eq-table thead th{
    background:#0f2748 !important;
    font-size:8px !important;
    letter-spacing:.15px;
    white-space:nowrap;
}

.eq-table tbody tr{
    transition:background .15s ease;
}

.eq-table tbody tr:hover td{
    background:#f8fafc !important;
}

.eq-action{
    transition:transform .15s ease,opacity .15s ease;
}

.eq-action:hover{
    transform:translateY(-1px);
}

.eq-qr-bar{
    border:1px solid #b7e4cd !important;
    box-shadow:0 4px 14px rgba(15,118,78,.045);
}

@media(max-width:700px){
    .eq-title{font-size:23px}
    .eq-hero{padding:20px}
}
</style>


<div class="eq-page">

    <section class="eq-hero">
        <div class="eq-kicker">NVTI Baddegama • Equipment Asset Management</div>

        <div class="eq-title">
            <?= $isAdmin ? 'Equipment Management' : 'My Equipment' ?>
        </div>

        <p class="eq-subtitle">
            <?php if ($isAdmin): ?>
                Central equipment register for asset administration, verification and operational control.
            <?php elseif ($isInstructor && $isOfficeManager): ?>
                Equipment records from your assigned laboratories and offices / stores.
            <?php elseif ($isInstructor): ?>
                Equipment records from laboratories explicitly assigned to your instructor account.
            <?php else: ?>
                Equipment records from offices / stores explicitly assigned to your account.
            <?php endif; ?>
        </p>

        <div class="eq-badges">
            <span class="eq-badge">📦 <?= (int)$total ?> Record<?= $total === 1 ? '' : 's' ?></span>
            <?php if ($isAdmin): ?>
                <span class="eq-badge">🔐 Administrator</span>
                <span class="eq-badge">🏢 All Laboratories</span>
                <span class="eq-badge">✏️ Full Management</span>
            <?php else: ?>
                <span class="eq-badge">🔐 Assigned Scope</span>
                <?php if ($isInstructor): ?>
                    <span class="eq-badge">🏢 <?= count($labs) ?> Assigned Lab<?= count($labs) === 1 ? '' : 's' ?></span>
                <?php endif; ?>
                <?php if ($isOfficeManager): ?>
                    <span class="eq-badge">🏢 <?= count($offices) ?> Assigned Office<?= count($offices) === 1 ? '' : 's' ?></span>
                <?php endif; ?>
                <span class="eq-badge">✏️ Equipment Manager</span>
            <?php endif; ?>
        </div>
    </section>

    <div class="flex flex-wrap justify-end gap-2 mb-5">
        <?php if ($isAdmin || $isInstructor || $isOfficeManager): ?>
            <a href="add_equipment.php"
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold">
                + Add Equipment
            </a>
        <?php endif; ?>

        <a href="export_search_csv.php?<?= step8_e($exportParams) ?>"
           class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-semibold">
            Export CSV
        </a>

        <a href="export_search_pdf.php?<?= step8_e($exportParams) ?>"
           target="_blank"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">
            Export PDF
        </a>
    </div>

    <!-- ROLE / ACCESS INFO -->
    <div class="eq-panel eq-access p-4 mb-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="text-sm font-semibold text-slate-700">Current Access</div>
                <div class="text-sm text-slate-500 mt-1">
                    <?php if ($isAdmin): ?>
                        Administrator — all laboratories and equipment
                    <?php else: ?>
                        Instructor — assigned laboratory equipment only
                    <?php endif; ?>
                </div>
            </div>

            <div class="flex flex-wrap gap-2 text-xs">
                <span class="px-3 py-2 rounded-full bg-blue-50 text-blue-700 font-semibold">
                    <?= $total ?> item(s)
                </span>

                <?php if (!$isAdmin && $isInstructor): ?>
                    <span class="px-3 py-2 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                        <?= count($labs) ?> assigned lab(s)
                    </span>
                <?php endif; ?>
                <?php if (!$isAdmin && $isOfficeManager): ?>
                    <span class="px-3 py-2 rounded-full bg-blue-50 text-blue-700 font-semibold">
                        <?= count($offices) ?> assigned office/store(s)
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!$isAdmin && count($labs) === 0 && !$isOfficeManager): ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 mb-5">
            <div class="font-bold">No assigned laboratory or office/store found</div>
            <p class="text-sm mt-1">An Admin must assign a laboratory through Instructor → Lab Assignment or an office/store through the staff office assignment.</p>
        </div>
    <?php endif; ?>

    <!-- SEARCH / FILTER -->
    <form method="get" class="eq-panel eq-filter p-4 mb-5">
        <div class="grid lg:grid-cols-5 md:grid-cols-2 gap-3 items-end">

            <div class="lg:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Search Equipment
                </label>
                <input type="text"
                       name="q"
                       value="<?= step8_e($q) ?>"
                       placeholder="Asset ID, serial, IB no, model, location..."
                       class="w-full border border-slate-300 rounded-lg px-3 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-200">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Laboratory
                </label>
                <select name="lab"
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="0">All My Labs</option>
                    <?php foreach ($labs as $lab): ?>
                        <option value="<?= (int)$lab['id'] ?>"
                            <?= $labId === (int)$lab['id'] ? 'selected' : '' ?>>
                            <?= step8_e($lab['lab_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Office / Store
                </label>
                <select name="office"
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="0">All My Offices / Stores</option>
                    <?php foreach ($offices as $office): ?>
                        <option value="<?= (int)$office['id'] ?>"
                            <?= $officeId === (int)$office['id'] ? 'selected' : '' ?>>
                            <?= step8_e($office['office_name']) ?> (<?= step8_e($office['office_type']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Equipment Type
                </label>
                <select name="type"
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="0">All Types</option>
                    <?php foreach ($types as $type): ?>
                        <option value="<?= (int)$type['id'] ?>"
                            <?= $typeId === (int)$type['id'] ? 'selected' : '' ?>>
                            <?= step8_e($type['type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Status
                </label>
                <select name="status"
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="">All Status</option>
                    <?php foreach ($allowedStatuses as $itemStatus): ?>
                        <option value="<?= step8_e($itemStatus) ?>"
                            <?= $status === $itemStatus ? 'selected' : '' ?>>
                            <?= step8_e($itemStatus) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 mt-3">
            <button type="submit"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-lg font-semibold">
                Search
            </button>

            <a href="equipment.php"
               class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-5 py-2.5 rounded-lg font-semibold">
                Clear
            </a>
        </div>
    </form>

    <!-- SELECTED QR ACTIONS -->
    <div id="qrSelectionBar"
         class="eq-qr-bar bg-emerald-50 rounded-xl p-4 mb-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <div class="font-bold text-emerald-900">QR Selection</div>
                <div class="text-sm text-emerald-700 mt-1">
                    Select only the equipment items you want to download or print.
                    Selection applies to the current filtered list.
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span id="selectedEquipmentCount"
                      class="px-3 py-2 rounded-full bg-white border border-emerald-200
                             text-emerald-800 text-sm font-bold">
                    0 selected
                </span>

                <button type="button"
                        id="selectVisibleBtn"
                        class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                    Select All Visible
                </button>

                <button type="button"
                        id="clearSelectionBtn"
                        class="bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 px-4 py-2 rounded-lg text-sm font-semibold">
                    Clear
                </button>

                <button type="button"
                        id="downloadSelectedQRBtn"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    Download Selected QR
                </button>

                <button type="button"
                        id="printSelectedQRBtn"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    Print Selected A4
                </button>
            </div>
        </div>

        <div id="qrSelectionStatus" class="hidden mt-3 text-sm text-emerald-800 font-semibold"></div>
    </div>

    <!-- EQUIPMENT TABLE -->
    <div class="eq-panel overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap justify-between gap-2">
            <div>
                <h2 class="font-bold text-lg text-slate-900">
                    <?= $isAdmin ? 'All Equipment' : 'My Assigned Equipment' ?>
                </h2>
                <p class="text-sm text-slate-500">
                    <?= $total ?> equipment record(s) found
                </p>
            </div>
        </div>

        <?php if ($list && $list->num_rows > 0): ?>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-950 text-white">
                        <tr>
                            <th class="px-4 py-3 text-center w-12">
                                <input type="checkbox"
                                       id="selectAllEquipment"
                                       class="w-4 h-4 rounded border-slate-300">
                            </th>
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Asset ID</th>
                            <th class="px-4 py-3 text-left">Scope / Location</th>
                            <th class="px-4 py-3 text-left">Equipment</th>
                            <th class="px-4 py-3 text-left">Serial / IB</th>
                            <th class="px-4 py-3 text-center">GRO No</th><th class="px-4 py-3 text-center">GIO No</th><th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                    <?php $n = 1; while ($row = $list->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3 text-center">
                                <input type="checkbox"
                                       class="equipment-checkbox w-4 h-4 rounded border-slate-300"
                                       value="<?= (int)$row['id'] ?>"
                                       data-itemno="<?= step8_e($row['itemno']) ?>"
                                       data-description="<?= step8_e($row['description_model']) ?>"
                                       data-lab="<?= step8_e($row['lab_name']) ?>"
                                       data-type="<?= step8_e($row['type_name']) ?>"
                                       data-qty="<?= max(1, (int)($row['qty'] ?? 1)) ?>">
                            </td>

                            <td class="px-4 py-3 text-slate-400">
                                <?= $n++ ?>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 whitespace-nowrap">
                                    <?= step8_e($row['itemno']) ?>
                                </div>
                                <div class="text-xs text-slate-400">
                                    <?= step8_e($row['ib_no']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <?php if (!empty($row['lab_id'])): ?>
                                    <div class="font-semibold text-slate-800">
                                        🏫 <?= step8_e($row['lab_name']) ?>
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        <?= step8_e($row['lab_code']) ?> • Lab Equipment
                                    </div>
                                <?php elseif (!empty($row['office_id'])): ?>
                                    <div class="font-semibold text-slate-800">
                                        🏢 <?= step8_e($row['office_name']) ?>
                                    </div>
                                    <div class="text-xs text-slate-400">
                                        <?= step8_e($row['office_code']) ?> • <?= step8_e($row['office_type']) ?> Equipment
                                    </div>
                                <?php else: ?>
                                    <span class="text-red-500">Unassigned</span>
                                <?php endif; ?>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-800">
                                    <?= step8_e($row['description_model']) ?>
                                </div>
                                <div class="text-xs text-slate-400">
                                    <?= step8_e($row['type_name']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div><?= step8_e($row['serial_no']) ?></div>
                                <div class="text-xs text-slate-400">
                                    <?= step8_e($row['location']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?= step8_e($row['gro_no'] ?? '') ?: '<span class="text-slate-400">—</span>' ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?= step8_e($row['gio_no'] ?? '') ?: '<span class="text-slate-400">—</span>' ?>
                            </td>

                            <td class="px-4 py-3 text-center font-semibold">
                                <?= str_pad((string)((int)($row['qty'] ?? 1)), 2, '0', STR_PAD_LEFT) ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <?php
                                $statusClass = 'bg-slate-100 text-slate-700';
                                if ($row['status'] === 'Active') {
                                    $statusClass = 'bg-emerald-100 text-emerald-700';
                                } elseif ($row['status'] === 'Damaged' || $row['status'] === 'Missing') {
                                    $statusClass = 'bg-red-100 text-red-700';
                                } elseif ($row['status'] === 'Under Maintenance') {
                                    $statusClass = 'bg-amber-100 text-amber-700';
                                }
                                ?>
                                <span class="inline-block px-2.5 py-1 rounded-full text-xs font-semibold <?= $statusClass ?>">
                                    <?= step8_e($row['status']) ?>
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-center gap-1.5 min-w-[190px]">

                                    <a href="view_equipment.php?id=<?= (int)$row['id'] ?>"
                                       class="eq-action bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        View
                                    </a>

                                    <?php if ($isAdmin || $isInstructor || $isOfficeManager): ?>
                                        <a href="edit.php?id=<?= (int)$row['id'] ?>"
                                           class="eq-action bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                            Edit
                                        </a>
                                    <?php endif; ?>

                                    <a href="maintenance.php?equipment_id=<?= (int)$row['id'] ?>"
                                       class="eq-action bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        Maintenance
                                    </a>

                                    <a href="generate_qr.php?id=<?= (int)$row['id'] ?>"
                                       class="eq-action bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        QR
                                    </a>

                                    <?php if ($isAdmin || $isInstructor || $isOfficeManager): ?>
                                        <form method="post"
                                              action="actions/equipment.php"
                                              class="inline"
                                              onsubmit="return confirm('Delete this equipment and its maintenance history?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit"
                                                    class="eq-action bg-red-600 hover:bg-red-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold"
                                                    title="Delete">
                                                🗑
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="p-12 text-center">
                <div class="text-5xl mb-3">🖥️</div>
                <h3 class="font-bold text-lg text-slate-800">
                    No equipment found
                </h3>
                <p class="text-slate-500 mt-1">
                    Try changing the search keyword or filters.
                </p>
            </div>

        <?php endif; ?>
    </div>

</div>

<!-- Selected QR client-side tools -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script>
(function () {
    'use strict';

    var checkboxes = Array.prototype.slice.call(
        document.querySelectorAll('.equipment-checkbox')
    );

    var selectAll = document.getElementById('selectAllEquipment');
    var selectVisibleBtn = document.getElementById('selectVisibleBtn');
    var clearSelectionBtn = document.getElementById('clearSelectionBtn');
    var downloadBtn = document.getElementById('downloadSelectedQRBtn');
    var printBtn = document.getElementById('printSelectedQRBtn');
    var countBox = document.getElementById('selectedEquipmentCount');
    var statusBox = document.getElementById('qrSelectionStatus');

    function selectedItems() {
        return checkboxes
            .filter(function (cb) { return cb.checked; })
            .map(function (cb) {
                return {
                    id: cb.value,
                    itemno: cb.getAttribute('data-itemno') || '',
                    description: cb.getAttribute('data-description') || '',
                    lab: cb.getAttribute('data-lab') || '',
                    type: cb.getAttribute('data-type') || '',
                    qty: cb.getAttribute('data-qty') || '1',
                    url: 'https://nvtibaddegama.site/equipment/?itemno=' +
                         encodeURIComponent(cb.getAttribute('data-itemno') || '')
                };
            });
    }

    function updateSelectionUI() {
        var selected = selectedItems();
        var total = checkboxes.length;

        countBox.textContent = selected.length + ' selected';

        downloadBtn.disabled = selected.length === 0;
        printBtn.disabled = selected.length === 0;

        if (selectAll) {
            selectAll.checked = total > 0 && selected.length === total;
            selectAll.indeterminate = selected.length > 0 && selected.length < total;
        }

        if (selected.length > 0) {
            statusBox.textContent =
                selected.length + ' equipment item(s) selected. Only these items will be included.';
            statusBox.classList.remove('hidden');
        } else {
            statusBox.classList.add('hidden');
        }
    }

    checkboxes.forEach(function (cb) {
        cb.addEventListener('change', updateSelectionUI);
    });

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(function (cb) {
                cb.checked = selectAll.checked;
            });
            updateSelectionUI();
        });
    }

    selectVisibleBtn.addEventListener('click', function () {
        checkboxes.forEach(function (cb) {
            cb.checked = true;
        });
        updateSelectionUI();
    });

    clearSelectionBtn.addEventListener('click', function () {
        checkboxes.forEach(function (cb) {
            cb.checked = false;
        });
        updateSelectionUI();
    });

    function wait(ms) {
        return new Promise(function (resolve) {
            setTimeout(resolve, ms);
        });
    }

    function createQRCanvas(item) {
        return new Promise(function (resolve, reject) {
            var holder = document.createElement('div');
            holder.style.position = 'fixed';
            holder.style.left = '-10000px';
            holder.style.top = '-10000px';
            document.body.appendChild(holder);

            new QRCode(holder, {
                text: item.url,
                width: 400,
                height: 400,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });

            var attempts = 0;

            function checkCanvas() {
                var canvas = holder.querySelector('canvas');

                if (canvas) {
                    var copy = document.createElement('canvas');
                    copy.width = 400;
                    copy.height = 400;
                    copy.getContext('2d').drawImage(canvas, 0, 0, 400, 400);

                    document.body.removeChild(holder);
                    resolve(copy);
                    return;
                }

                attempts++;

                if (attempts >= 40) {
                    document.body.removeChild(holder);
                    reject(new Error('QR generation failed for ' + item.itemno));
                    return;
                }

                setTimeout(checkCanvas, 50);
            }

            checkCanvas();
        });
    }

    function makeSticker(item, qrCanvas) {
        var c = document.createElement('canvas');
        c.width = 600;
        c.height = 760;

        var x = c.getContext('2d');

        x.fillStyle = '#ffffff';
        x.fillRect(0, 0, 600, 760);

        x.strokeStyle = '#d7dee8';
        x.lineWidth = 3;
        x.strokeRect(8, 8, 584, 744);

        x.textAlign = 'center';

        x.fillStyle = '#0f2748';
        x.font = 'bold 25px Arial';
        x.fillText('NATIONAL VOCATIONAL TRAINING INSTITUTE', 300, 48);

        x.fillStyle = '#64748b';
        x.font = 'bold 17px Arial';
        x.fillText('NVTI BADDEGAMA', 300, 76);

        x.font = '15px Arial';
        x.fillText('EQUIPMENT ASSET IDENTIFICATION', 300, 101);

        x.fillStyle = '#0f2748';
        x.font = 'bold 30px Arial';
        x.fillText(item.itemno, 300, 145);

        x.drawImage(qrCanvas, 100, 170, 400, 400);

        x.fillStyle = '#172b4d';
        x.font = 'bold 22px Arial';

        var description = String(item.description || '');
        if (description.length > 36) {
            description = description.substring(0, 36) + '...';
        }

        x.fillText(description, 300, 615);

        x.fillStyle = '#64748b';
        x.font = '17px Arial';

        var labType = item.lab + ' • ' + item.type;
        if (labType.length > 58) {
            labType = labType.substring(0, 58) + '...';
        }

        x.fillText(labType, 300, 645);

        x.fillStyle = '#087f5b';
        x.font = 'bold 18px Arial';
        x.fillText('Quantity: ' + String(item.qty).padStart(2, '0'), 300, 680);

        x.fillStyle = '#94a3b8';
        x.font = '12px Arial';
        x.fillText('Scan QR to view equipment information', 300, 716);

        return c;
    }

    async function buildSelectedStickers(items, progressCallback) {
        var stickers = [];

        for (var i = 0; i < items.length; i++) {
            var qrCanvas = await createQRCanvas(items[i]);
            var sticker = makeSticker(items[i], qrCanvas);

            stickers.push({
                item: items[i],
                canvas: sticker
            });

            if (progressCallback) {
                progressCallback(i + 1, items.length, items[i].itemno);
            }

            await wait(30);
        }

        return stickers;
    }

    downloadBtn.addEventListener('click', async function () {
        var items = selectedItems();

        if (!items.length) {
            alert('Please select at least one equipment item.');
            return;
        }

        downloadBtn.disabled = true;
        printBtn.disabled = true;
        statusBox.classList.remove('hidden');

        try {
            var zip = new JSZip();

            var stickers = await buildSelectedStickers(items, function (done, total, itemno) {
                statusBox.textContent =
                    'Creating QR ' + done + ' of ' + total + ': ' + itemno;
            });

            for (var i = 0; i < stickers.length; i++) {
                var base64 = stickers[i].canvas
                    .toDataURL('image/png')
                    .split(',')[1];

                zip.file(
                    stickers[i].item.itemno + '-QR-Sticker.png',
                    base64,
                    {base64: true}
                );
            }

            statusBox.textContent = 'Creating ZIP file...';

            var blob = await zip.generateAsync({
                type: 'blob',
                compression: 'DEFLATE',
                compressionOptions: {level: 6}
            });

            var url = URL.createObjectURL(blob);
            var a = document.createElement('a');

            a.href = url;
            a.download =
                'NVTI-Baddegama-Selected-QR-' +
                new Date().toISOString().slice(0, 10) +
                '.zip';

            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);

            statusBox.textContent =
                stickers.length + ' selected QR sticker(s) downloaded successfully.';
        } catch (error) {
            console.error(error);
            statusBox.textContent = 'QR generation failed: ' + error.message;
            alert('QR generation failed.\n\n' + error.message);
        } finally {
            updateSelectionUI();
        }
    });

    printBtn.addEventListener('click', async function () {
        var items = selectedItems();

        if (!items.length) {
            alert('Please select at least one equipment item.');
            return;
        }

        downloadBtn.disabled = true;
        printBtn.disabled = true;
        statusBox.classList.remove('hidden');

        try {
            var stickers = await buildSelectedStickers(items, function (done, total, itemno) {
                statusBox.textContent =
                    'Preparing print ' + done + ' of ' + total + ': ' + itemno;
            });

            var printWindow = window.open('', '_blank');

            if (!printWindow) {
                throw new Error('Popup blocked. Please allow popups for this page.');
            }

            var html = '';
            html += '<!doctype html><html><head><meta charset="utf-8">';
            html += '<title>NVTI Baddegama - Selected QR Stickers</title>';
            html += '<style>';
            html += '@page{size:A4 portrait;margin:8mm;}';
            html += 'body{margin:0;font-family:Arial,sans-serif;}';
            html += '.sheet{display:grid;grid-template-columns:repeat(4,1fr);';
            html += 'grid-template-rows:repeat(5,1fr);gap:3mm;';
            html += 'width:194mm;height:281mm;}';
            html += '.sticker{width:100%;height:100%;display:flex;';
            html += 'align-items:center;justify-content:center;overflow:hidden;}';
            html += '.sticker img{width:100%;height:100%;object-fit:contain;}';
            html += '</style></head><body>';

            for (var p = 0; p < stickers.length; p++) {
                if (p % 20 === 0) {
                    if (p > 0) html += '</div>';
                    html += '<div class="sheet">';
                }

                html += '<div class="sticker">';
                html += '<img src="' +
                    stickers[p].canvas.toDataURL('image/png') +
                    '">';
                html += '</div>';
            }

            if (stickers.length > 0) {
                html += '</div>';
            }

            html += '<script>window.onload=function(){setTimeout(function(){window.print();},500);};<\/script>';
            html += '</body></html>';

            printWindow.document.open();
            printWindow.document.write(html);
            printWindow.document.close();

            statusBox.textContent =
                stickers.length + ' selected QR sticker(s) prepared for A4 printing.';
        } catch (error) {
            console.error(error);
            statusBox.textContent = 'Print preparation failed: ' + error.message;
            alert('Print preparation failed.\n\n' + error.message);
        } finally {
            updateSelectionUI();
        }
    });

    updateSelectionUI();
})();
</script>

<?php
if ($stmt) {
    $stmt->close();
}
require 'include/footer.php';
?>
