<?php
/*
 * NVTI Baddegama - Equipment Management
 * STEP 8: Instructor Equipment Management
 *
 * Admin       -> all equipment
 * Instructor  -> equipment in assigned labs only
 *
 * Instructor actions:
 *   View / Maintenance / QR
 * Admin actions:
 *   View / Edit / Maintenance / QR / Delete / Add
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

if (!$isAdmin && !$isInstructor) {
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
   Permission-aware labs for the filter.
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
    $stmt = $con->prepare(
        "SELECT DISTINCT l.id, l.lab_code, l.lab_name
         FROM labs l
         LEFT JOIN instructor_labs il
           ON il.lab_id = l.id
          AND il.staff_id = ?
          AND il.status = 'active'
         LEFT JOIN instructor_courses ic
           ON ic.course_no = l.course_no
          AND ic.staff_id = ?
          AND ic.status = 'active'
         WHERE l.status = 'Active'
           AND (il.id IS NOT NULL OR
                (ic.id IS NOT NULL AND
                 (SELECT COUNT(*) FROM labs l2
                  WHERE l2.course_no = l.course_no
                    AND l2.status = 'Active') = 1))
         ORDER BY l.lab_name"
    );

    if ($stmt) {
        $stmt->bind_param('ss', $staff['staff_id'], $staff['staff_id']);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $labs[] = $row;
        }
        $stmt->close();
    }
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
   Permission JOIN.
   The helper adds an instructor_labs JOIN for instructors.
   ------------------------------------------------------------- */
$permission = nvti_equipment_list_permission($con);
$permissionJoin = $permission['join'];
$permissionWhere = $permission['where'];
$permissionParams = $permission['params'];
$permissionBind = $permission['bind'];

$where = [$permissionWhere];
$params = $permissionParams;
$bind = $permissionBind;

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
    /* Instructor can only select an assigned lab. */
    if (!nvti_can_access_lab($con, $labId)) {
        http_response_code(403);
        exit('403 - You do not have permission to view this laboratory.');
    }

    $where[] = 'e.lab_id = ?';
    $params[] = $labId;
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
            e.description_model,
            e.serial_no,
            e.qty,
            e.status,
            e.location,
            l.lab_code,
            l.lab_name,
            t.type_name
        FROM equipment e
        INNER JOIN labs l ON l.id = e.lab_id
        INNER JOIN equipment_types t ON t.id = e.equipment_type_id
        {$permissionJoin}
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
    'type' => $typeId,
    'status' => $status
]);

require 'include/header.php';
?>

<div class="max-w-7xl mx-auto">

    <div class="flex flex-wrap items-start justify-between gap-4 mb-5">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                <?= $isAdmin ? 'Equipment Management' : 'My Equipment' ?>
            </h1>
            <p class="text-slate-500 mt-1">
                <?php if ($isAdmin): ?>
                    Manage all NVTI Baddegama equipment and laboratories.
                <?php else: ?>
                    Equipment from your assigned laboratories only.
                <?php endif; ?>
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="add_equipment.php"
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold">
                + Add Equipment
            </a>

            <?php if ($isAdmin): ?>
                <a href="export_all_equipment_csv.php?<?= step8_e($exportParams) ?>"
                   class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-semibold">
                    Export CSV
                </a>
                <a href="export_all_equipment_pdf.php?<?= step8_e($exportParams) ?>"
                   target="_blank"
                   class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">
                    Export PDF
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- ROLE / ACCESS INFO -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5">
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

                <?php if (!$isAdmin): ?>
                    <span class="px-3 py-2 rounded-full bg-emerald-50 text-emerald-700 font-semibold">
                        <?= count($labs) ?> assigned lab(s)
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (!$isAdmin && count($labs) === 0): ?>
        <div class="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 mb-5">
            <div class="font-bold">No assigned laboratory found</div>
            <p class="text-sm mt-1">Your course may be assigned, but no physical laboratory is assigned to this instructor yet. An Admin must assign your lab from <strong>Instructor → Course → Lab Assignment</strong>.</p>
        </div>
    <?php endif; ?>

    <!-- SEARCH / FILTER -->
    <form method="get" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5">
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

    <!-- EQUIPMENT TABLE -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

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
                            <th class="px-4 py-3 text-left">#</th>
                            <th class="px-4 py-3 text-left">Asset ID</th>
                            <th class="px-4 py-3 text-left">Laboratory</th>
                            <th class="px-4 py-3 text-left">Equipment</th>
                            <th class="px-4 py-3 text-left">Serial / IB</th>
                            <th class="px-4 py-3 text-center">Qty</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                    <?php $n = 1; while ($row = $list->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50">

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
                                <div class="font-semibold text-slate-800">
                                    <?= step8_e($row['lab_name']) ?>
                                </div>
                                <div class="text-xs text-slate-400">
                                    <?= step8_e($row['lab_code']) ?>
                                </div>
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
                                       class="bg-blue-600 hover:bg-blue-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        View
                                    </a>

                                    <a href="edit.php?id=<?= (int)$row['id'] ?>"
                                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        Edit
                                    </a>

                                    <a href="maintenance.php?equipment_id=<?= (int)$row['id'] ?>"
                                       class="bg-amber-500 hover:bg-amber-600 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        Maintenance
                                    </a>

                                    <a href="generate_qr.php?id=<?= (int)$row['id'] ?>"
                                       class="bg-emerald-600 hover:bg-emerald-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold">
                                        QR
                                    </a>

                                    <form method="post"
                                              action="actions/equipment.php"
                                              class="inline"
                                              onsubmit="return confirm('Delete this equipment and its maintenance history?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-2.5 py-1.5 rounded-md text-xs font-semibold"
                                                    title="Delete">
                                                🗑
                                            </button>
                                        </form>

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

<?php
if ($stmt) {
    $stmt->close();
}
require 'include/footer.php';
?>
