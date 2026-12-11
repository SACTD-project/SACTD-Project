<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Equipment Maintenance
| Compact Professional UI
|--------------------------------------------------------------------------
*/

$pageTitle = 'Service / Maintenance History';

require 'include/auth.php';
require 'include/header.php';


/*
|--------------------------------------------------------------------------
| Selected Equipment
|--------------------------------------------------------------------------
*/

$equipment_id = isset($_GET['equipment_id'])
    ? (int) $_GET['equipment_id']
    : 0;


/*
|--------------------------------------------------------------------------
| Equipment Search / Filters
|--------------------------------------------------------------------------
*/

$equipment_id = isset($_GET['equipment_id']) ? (int)$_GET['equipment_id'] : 0;
$filter_lab = (int)($_GET['filter_lab'] ?? 0);
$filter_type = (int)($_GET['filter_type'] ?? 0);
$keyword = trim($_GET['keyword'] ?? '');

$equipmentList = [];
$labList = [];
$typeList = [];

$result = $con->query("SELECT id, lab_name, lab_code FROM labs ORDER BY lab_name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) $labList[] = $row;
}

$result = $con->query("SELECT id, type_name FROM equipment_types ORDER BY type_name ASC");
if ($result) {
    while ($row = $result->fetch_assoc()) $typeList[] = $row;
}

$sql = "SELECT e.id,e.itemno,e.description_model,e.serial_no,e.ib_no,e.status,
               e.lab_id,e.equipment_type_id,l.lab_name,t.type_name
        FROM equipment e
        JOIN labs l ON l.id=e.lab_id
        JOIN equipment_types t ON t.id=e.equipment_type_id
        WHERE 1=1";

$params = [];
$bind = '';

if ($filter_lab > 0) {
    $sql .= " AND e.lab_id=?";
    $params[] = $filter_lab;
    $bind .= 'i';
}

if ($filter_type > 0) {
    $sql .= " AND e.equipment_type_id=?";
    $params[] = $filter_type;
    $bind .= 'i';
}

if ($keyword !== '') {
    $sql .= " AND (e.itemno LIKE ? OR e.description_model LIKE ?
                   OR e.serial_no LIKE ? OR e.ib_no LIKE ?)";
    $key = '%' . $keyword . '%';
    $params[] = $key;
    $params[] = $key;
    $params[] = $key;
    $params[] = $key;
    $bind .= 'ssss';
}

$sql .= " ORDER BY e.itemno ASC";

$stmt = $con->prepare($sql);
if ($stmt) {
    if (!empty($params)) $stmt->bind_param($bind, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) $equipmentList[] = $row;
    $stmt->close();
}

/*
|--------------------------------------------------------------------------
| Selected Equipment Details
|--------------------------------------------------------------------------
*/

$equipment = null;

if ($equipment_id > 0) {

    $stmt = $con->prepare("
        SELECT
            e.*,
            l.lab_name,
            l.lab_code,
            t.type_name
        FROM equipment e
        JOIN labs l
            ON l.id = e.lab_id
        JOIN equipment_types t
            ON t.id = e.equipment_type_id
        WHERE e.id = ?
    ");

    if ($stmt) {

        $stmt->bind_param("i", $equipment_id);
        $stmt->execute();

        $equipment = $stmt->get_result()->fetch_assoc();

        $stmt->close();
    }
}


/*
|--------------------------------------------------------------------------
| Maintenance History
|--------------------------------------------------------------------------
*/

$history = [];

if ($equipment_id > 0) {

    $stmt = $con->prepare("
        SELECT
            id,
            maintenance_date,
            issue_observation,
            action_taken,
            parts_software,
            technician,
            status,
            remarks
        FROM equipment_maintenance
        WHERE equipment_id = ?
        ORDER BY maintenance_date DESC, id DESC
    ");

    if ($stmt) {

        $stmt->bind_param("i", $equipment_id);
        $stmt->execute();

        $historyResult = $stmt->get_result();

        while ($row = $historyResult->fetch_assoc()) {
            $history[] = $row;
        }

        $stmt->close();
    }
}


/*
|--------------------------------------------------------------------------
| All Maintenance / Repair Records
|--------------------------------------------------------------------------
| Loaded only when ?show_all=1 is requested.
*/

$show_all = isset($_GET['show_all']) && $_GET['show_all'] === '1';

$repair_keyword = trim($_GET['repair_keyword'] ?? '');
$repair_lab     = (int)($_GET['repair_lab'] ?? 0);
$repair_type    = (int)($_GET['repair_type'] ?? 0);
$repair_status  = trim($_GET['repair_status'] ?? '');
$date_from      = trim($_GET['date_from'] ?? '');
$date_to        = trim($_GET['date_to'] ?? '');

$allRepairs = [];

if ($show_all) {

    $repairSql = "
        SELECT
            m.id,
            m.maintenance_date,
            m.issue_observation,
            m.action_taken,
            m.parts_software,
            m.technician,
            m.status,
            m.remarks,
            e.itemno,
            e.description_model,
            e.serial_no,
            l.lab_name,
            t.type_name
        FROM equipment_maintenance m
        JOIN equipment e
            ON e.id = m.equipment_id
        JOIN labs l
            ON l.id = e.lab_id
        JOIN equipment_types t
            ON t.id = e.equipment_type_id
        WHERE 1=1
    ";

    $repairParams = [];
    $repairBind = '';

    if ($repair_keyword !== '') {
        $repairSql .= "
            AND (
                e.itemno LIKE ?
                OR e.description_model LIKE ?
                OR e.serial_no LIKE ?
                OR e.ib_no LIKE ?
                OR m.issue_observation LIKE ?
                OR m.action_taken LIKE ?
                OR m.parts_software LIKE ?
                OR m.technician LIKE ?
            )
        ";

        $search = '%' . $repair_keyword . '%';

        for ($i = 0; $i < 8; $i++) {
            $repairParams[] = $search;
        }

        $repairBind .= 'ssssssss';
    }

    if ($repair_lab > 0) {
        $repairSql .= " AND e.lab_id = ?";
        $repairParams[] = $repair_lab;
        $repairBind .= 'i';
    }

    if ($repair_type > 0) {
        $repairSql .= " AND e.equipment_type_id = ?";
        $repairParams[] = $repair_type;
        $repairBind .= 'i';
    }

    if ($repair_status !== '') {
        $repairSql .= " AND m.status = ?";
        $repairParams[] = $repair_status;
        $repairBind .= 's';
    }

    if ($date_from !== '') {
        $repairSql .= " AND m.maintenance_date >= ?";
        $repairParams[] = $date_from;
        $repairBind .= 's';
    }

    if ($date_to !== '') {
        $repairSql .= " AND m.maintenance_date <= ?";
        $repairParams[] = $date_to;
        $repairBind .= 's';
    }

    $repairSql .= "
        ORDER BY m.maintenance_date DESC, m.id DESC
    ";

    $repairStmt = $con->prepare($repairSql);

    if ($repairStmt) {
        if (!empty($repairParams)) {
            $repairStmt->bind_param(
                $repairBind,
                ...$repairParams
            );
        }

        $repairStmt->execute();

        $repairResult = $repairStmt->get_result();

        while ($row = $repairResult->fetch_assoc()) {
            $allRepairs[] = $row;
        }

        $repairStmt->close();
    }
}

?>

<!-- ================================================================
     PAGE HEADER
     ================================================================ -->

<div class="flex flex-wrap items-center justify-between gap-3 mb-4">

    <div>

        <h1 class="text-2xl font-bold text-slate-900">
            Service / Maintenance History
        </h1>

        <p class="text-xs text-slate-500 mt-1">
            Record and manage equipment maintenance history.
        </p>

    </div>


    <?php if ($equipment_id > 0): ?>

        <a
            href="view_equipment.php?id=<?= $equipment_id ?>"
            class="inline-flex items-center justify-center
                   bg-slate-700 hover:bg-slate-800
                   text-white text-xs font-semibold
                   px-4 py-2 rounded-lg">

            ← View Equipment

        </a>

    <?php endif; ?>

</div>



<!-- ================================================================
     EQUIPMENT FILTER + SELECTOR
     ================================================================ -->

<div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">

    <form method="GET" action="maintenance.php">

        <!-- FILTER ROW -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-2 items-end">

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">
                    Course / Lab
                </label>
                <select name="filter_lab"
                        class="w-full h-10 border border-slate-300 rounded-lg px-3 text-sm">
                    <option value="0">All Courses / Labs</option>
                    <?php foreach ($labList as $lab): ?>
                        <option value="<?= (int)$lab['id'] ?>"
                            <?= $filter_lab == (int)$lab['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($lab['lab_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">
                    Equipment Type
                </label>
                <select name="filter_type"
                        class="w-full h-10 border border-slate-300 rounded-lg px-3 text-sm">
                    <option value="0">All Equipment Types</option>
                    <?php foreach ($typeList as $typeItem): ?>
                        <option value="<?= (int)$typeItem['id'] ?>"
                            <?= $filter_type == (int)$typeItem['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($typeItem['type_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">
                    Search Keyword
                </label>
                <input type="text"
                       name="keyword"
                       value="<?= htmlspecialchars($keyword) ?>"
                       placeholder="Asset ID, model, serial, IB no..."
                       class="w-full h-10 border border-slate-300 rounded-lg px-3 text-sm">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                        class="h-10 px-4 bg-indigo-600 hover:bg-indigo-700
                               text-white rounded-lg text-sm font-semibold">
                    Search
                </button>

                <a href="maintenance.php"
                   class="h-10 px-4 inline-flex items-center
                          bg-slate-200 hover:bg-slate-300 text-slate-800
                          rounded-lg text-sm font-semibold">
                    Clear
                </a>
            </div>

        </div>

        <!-- EQUIPMENT SELECTOR -->
        <div class="mt-3">
            <label class="block text-xs font-medium text-slate-600 mb-1">
                Select Equipment
            </label>

            <div class="flex gap-2">
                <select name="equipment_id"
                        class="flex-1 h-10 border border-slate-300 rounded-lg px-3 text-sm">
                    <option value="">-- Select Equipment --</option>

                    <?php foreach ($equipmentList as $item): ?>
                        <option value="<?= (int)$item['id'] ?>"
                            <?= $equipment_id == (int)$item['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($item['itemno']) ?>
                            - <?= htmlspecialchars($item['description_model']) ?>
                            • <?= htmlspecialchars($item['type_name']) ?>
                            • <?= htmlspecialchars($item['lab_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit"
                        class="h-10 px-5 bg-indigo-600 hover:bg-indigo-700
                               text-white rounded-lg text-sm font-semibold whitespace-nowrap">
                    View History
                </button>
            </div>
        </div>

        <div class="flex flex-wrap justify-between items-center gap-2 mt-2">

            <div class="text-xs text-slate-500">
                <?= count($equipmentList) ?> equipment item(s) found
            </div>

            <a href="maintenance.php?show_all=1"
               class="inline-flex items-center
                      bg-orange-500 hover:bg-orange-600
                      text-white text-xs font-semibold
                      px-4 py-2 rounded-lg">
                🛠 View All Repairs
            </a>

        </div>

    </form>
</div>


<?php if ($show_all): ?>

<!-- ================================================================
     ALL MAINTENANCE / REPAIR RECORDS
     ================================================================ -->

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden mb-4">

    <div class="px-4 py-3 border-b bg-slate-50
                flex flex-wrap justify-between items-center gap-2">

        <div>
            <h2 class="text-base font-bold text-slate-900">
                All Maintenance / Repair Records
            </h2>

            <p class="text-xs text-slate-500">
                View all recorded service and repair history.
            </p>
        </div>

        <div class="text-xs text-slate-500">
            <?= count($allRepairs) ?> record(s) found
        </div>

    </div>


    <!-- ALL REPAIR FILTERS -->

    <form method="GET"
          action="maintenance.php"
          class="p-3 bg-slate-50 border-b">

        <input type="hidden"
               name="show_all"
               value="1">

        <div class="grid grid-cols-1 md:grid-cols-6 gap-2">

            <input type="text"
                   name="repair_keyword"
                   value="<?= htmlspecialchars($repair_keyword) ?>"
                   placeholder="Asset ID, model, issue, technician..."
                   class="h-9 border border-slate-300
                          rounded-lg px-3 text-xs">

            <select name="repair_lab"
                    class="h-9 border border-slate-300
                           rounded-lg px-2 text-xs">

                <option value="0">
                    All Courses / Labs
                </option>

                <?php foreach ($labList as $lab): ?>

                    <option value="<?= (int)$lab['id'] ?>"
                        <?= $repair_lab == (int)$lab['id']
                            ? 'selected'
                            : '' ?>>

                        <?= htmlspecialchars($lab['lab_name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <select name="repair_type"
                    class="h-9 border border-slate-300
                           rounded-lg px-2 text-xs">

                <option value="0">
                    All Types
                </option>

                <?php foreach ($typeList as $typeItem): ?>

                    <option value="<?= (int)$typeItem['id'] ?>"
                        <?= $repair_type == (int)$typeItem['id']
                            ? 'selected'
                            : '' ?>>

                        <?= htmlspecialchars($typeItem['type_name']) ?>

                    </option>

                <?php endforeach; ?>

            </select>


            <select name="repair_status"
                    class="h-9 border border-slate-300
                           rounded-lg px-2 text-xs">

                <option value="">
                    All Status
                </option>

                <option value="Completed"
                    <?= $repair_status === 'Completed'
                        ? 'selected'
                        : '' ?>>
                    Completed
                </option>

                <option value="Pending"
                    <?= $repair_status === 'Pending'
                        ? 'selected'
                        : '' ?>>
                    Pending
                </option>

                <option value="Follow-up Required"
                    <?= $repair_status === 'Follow-up Required'
                        ? 'selected'
                        : '' ?>>
                    Follow-up Required
                </option>

                <option value="Out of Service"
                    <?= $repair_status === 'Out of Service'
                        ? 'selected'
                        : '' ?>>
                    Out of Service
                </option>

            </select>


            <button type="submit"
                    class="h-9 bg-indigo-600 hover:bg-indigo-700
                           text-white rounded-lg
                           text-xs font-semibold">
                Search
            </button>


            <a href="maintenance.php?show_all=1"
               class="h-9 inline-flex items-center justify-center
                      bg-slate-200 hover:bg-slate-300
                      text-slate-800 rounded-lg
                      text-xs font-semibold">
                Clear
            </a>

        </div>


        <div class="flex flex-wrap gap-2 mt-2">

            <div>
                <input type="date"
                       name="date_from"
                       value="<?= htmlspecialchars($date_from) ?>"
                       class="h-9 border border-slate-300
                              rounded-lg px-3 text-xs">
            </div>

            <div>
                <input type="date"
                       name="date_to"
                       value="<?= htmlspecialchars($date_to) ?>"
                       class="h-9 border border-slate-300
                              rounded-lg px-3 text-xs">
            </div>

        </div>

    </form>


    <!-- ALL REPAIR TABLE -->

    <?php if (!empty($allRepairs)): ?>

        <div class="overflow-x-auto">

            <table class="w-full text-xs">

                <thead class="bg-slate-900 text-white">

                    <tr>

                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Date</th>
                        <th class="px-3 py-2 text-left">Asset ID</th>
                        <th class="px-3 py-2 text-left">Course / Lab</th>
                        <th class="px-3 py-2 text-left">Equipment</th>
                        <th class="px-3 py-2 text-left">Issue / Observation</th>
                        <th class="px-3 py-2 text-left">Action Taken</th>
                        <th class="px-3 py-2 text-left">Parts / Software</th>
                        <th class="px-3 py-2 text-left">Technician</th>
                        <th class="px-3 py-2 text-left">Status</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    <?php foreach ($allRepairs as $index => $repair): ?>

                        <?php
                        $repairStatus = $repair['status'] ?? '';

                        $repairStatusClass =
                            'bg-slate-100 text-slate-700';

                        if ($repairStatus === 'Completed') {
                            $repairStatusClass =
                                'bg-green-100 text-green-700';
                        } elseif ($repairStatus === 'Pending') {
                            $repairStatusClass =
                                'bg-yellow-100 text-yellow-700';
                        } elseif ($repairStatus === 'Follow-up Required') {
                            $repairStatusClass =
                                'bg-orange-100 text-orange-700';
                        } elseif ($repairStatus === 'Out of Service') {
                            $repairStatusClass =
                                'bg-red-100 text-red-700';
                        }
                        ?>

                        <tr class="hover:bg-slate-50">

                            <td class="px-3 py-2 text-slate-400">
                                <?= $index + 1 ?>
                            </td>

                            <td class="px-3 py-2 whitespace-nowrap">
                                <?= htmlspecialchars(
                                    $repair['maintenance_date']
                                ) ?>
                            </td>

                            <td class="px-3 py-2 font-semibold whitespace-nowrap">
                                <?= htmlspecialchars(
                                    $repair['itemno']
                                ) ?>
                            </td>

                            <td class="px-3 py-2">
                                <?= htmlspecialchars(
                                    $repair['lab_name']
                                ) ?>
                            </td>

                            <td class="px-3 py-2">
                                <?= htmlspecialchars(
                                    $repair['description_model']
                                ) ?>

                                <div class="text-[10px] text-slate-400">
                                    <?= htmlspecialchars(
                                        $repair['type_name']
                                    ) ?>
                                </div>
                            </td>

                            <td class="px-3 py-2 max-w-[220px]">
                                <div class="truncate"
                                     title="<?= htmlspecialchars(
                                         $repair['issue_observation'] ?? ''
                                     ) ?>">
                                    <?= htmlspecialchars(
                                        $repair['issue_observation'] ?? ''
                                    ) ?>
                                </div>
                            </td>

                            <td class="px-3 py-2 max-w-[220px]">
                                <div class="truncate"
                                     title="<?= htmlspecialchars(
                                         $repair['action_taken'] ?? ''
                                     ) ?>">
                                    <?= htmlspecialchars(
                                        $repair['action_taken'] ?? ''
                                    ) ?>
                                </div>
                            </td>

                            <td class="px-3 py-2">
                                <?= htmlspecialchars(
                                    $repair['parts_software'] ?? ''
                                ) ?>
                            </td>

                            <td class="px-3 py-2 whitespace-nowrap">
                                <?= htmlspecialchars(
                                    $repair['technician'] ?? ''
                                ) ?>
                            </td>

                            <td class="px-3 py-2">

                                <span class="<?= $repairStatusClass ?>
                                             px-2 py-1 rounded-full
                                             font-semibold whitespace-nowrap">

                                    <?= htmlspecialchars($repairStatus) ?>

                                </span>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="py-10 text-center">

            <div class="text-3xl mb-2">
                🔧
            </div>

            <h3 class="font-semibold text-slate-800">
                No Maintenance / Repair Records Found
            </h3>

            <p class="text-xs text-slate-500 mt-1">
                Try changing the search or filter values.
            </p>

        </div>

    <?php endif; ?>

</div>

<?php endif; ?>


<?php if ($equipment): ?>


<!-- ================================================================
     COMPACT EQUIPMENT SUMMARY
     ================================================================ -->

<div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">

    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="min-w-0">

            <div class="text-[11px] text-slate-400 uppercase font-semibold">
                Selected Equipment
            </div>

            <div class="text-lg font-bold text-slate-900">
                <?= htmlspecialchars($equipment['itemno']) ?>
            </div>

            <div class="text-xs text-slate-500">
                <?= htmlspecialchars($equipment['description_model']) ?>
            </div>

        </div>


        <div class="flex flex-wrap gap-x-8 gap-y-2 text-xs">

            <div>
                <span class="text-slate-400">Lab:</span>
                <span class="font-medium text-slate-800">
                    <?= htmlspecialchars($equipment['lab_name']) ?>
                </span>
            </div>

            <div>
                <span class="text-slate-400">Serial:</span>
                <span class="font-medium text-slate-800">
                    <?= htmlspecialchars($equipment['serial_no']) ?>
                </span>
            </div>

            <div>
                <span class="text-slate-400">Status:</span>

                <?php
                $equipmentStatus = $equipment['status'] ?? 'Active';

                $equipmentStatusClass =
                    strtolower($equipmentStatus) === 'active'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-slate-100 text-slate-700';
                ?>

                <span class="<?= $equipmentStatusClass ?>
                             px-2 py-1 rounded-full
                             font-semibold">

                    <?= htmlspecialchars($equipmentStatus) ?>

                </span>

            </div>

        </div>

    </div>

</div>



<!-- ================================================================
     ADD RECORD + QUICK INFO
     ================================================================ -->

<div class="grid grid-cols-1 xl:grid-cols-3 gap-4 mb-4">


    <!-- ADD MAINTENANCE -->

    <div class="xl:col-span-2
                bg-white border border-slate-200
                rounded-xl overflow-hidden">

        <div class="px-4 py-3 border-b bg-slate-50">

            <h2 class="text-base font-bold text-slate-900">
                + Add Maintenance Record
            </h2>

        </div>


        <form
            method="POST"
            action="actions/maintenance_action.php"
            class="p-4">

            <input
                type="hidden"
                name="action"
                value="save">

            <input
                type="hidden"
                name="equipment_id"
                value="<?= (int)$equipment_id ?>">


            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">


                <!-- DATE -->

                <div>

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Maintenance Date
                    </label>

                    <input
                        type="date"
                        name="maintenance_date"
                        value="<?= date('Y-m-d') ?>"
                        required
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">

                </div>


                <!-- TECHNICIAN -->

                <div>

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Technician
                    </label>

                    <input
                        type="text"
                        name="technician"
                        placeholder="Technician / Instructor"
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">

                </div>


                <!-- ISSUE -->

                <div class="md:col-span-2">

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Issue / Observation
                    </label>

                    <textarea
                        name="issue_observation"
                        rows="2"
                        placeholder="Describe the issue or observation..."
                        class="w-full border border-slate-300
                               rounded-lg px-3 py-2 text-sm
                               resize-y"></textarea>

                </div>


                <!-- ACTION -->

                <div class="md:col-span-2">

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Action Taken
                    </label>

                    <textarea
                        name="action_taken"
                        rows="2"
                        placeholder="Describe the maintenance / repair performed..."
                        class="w-full border border-slate-300
                               rounded-lg px-3 py-2 text-sm
                               resize-y"></textarea>

                </div>


                <!-- PARTS -->

                <div>

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Parts / Software
                    </label>

                    <input
                        type="text"
                        name="parts_software"
                        placeholder="RAM, SSD, Windows, Driver..."
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">

                </div>


                <!-- STATUS -->

                <div>

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">

                        <option value="Completed">
                            Completed
                        </option>

                        <option value="Pending">
                            Pending
                        </option>

                        <option value="Follow-up Required">
                            Follow-up Required
                        </option>

                        <option value="Out of Service">
                            Out of Service
                        </option>

                    </select>

                </div>


                <!-- REMARKS -->

                <div class="md:col-span-2">

                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Remarks
                    </label>

                    <textarea
                        name="remarks"
                        rows="2"
                        placeholder="Additional remarks..."
                        class="w-full border border-slate-300
                               rounded-lg px-3 py-2 text-sm
                               resize-y"></textarea>

                </div>

            </div>


            <div class="mt-3">

                <button
                    type="submit"
                    class="inline-flex items-center
                           justify-center
                           bg-emerald-600 hover:bg-emerald-700
                           text-white px-5 py-2
                           rounded-lg text-sm font-semibold">

                    Save Maintenance Record

                </button>

            </div>

        </form>

    </div>



    <!-- QUICK EQUIPMENT CARD -->

    <div class="bg-slate-900 text-white
                rounded-xl p-5">

        <div class="text-xs text-slate-400 uppercase font-semibold">
            Equipment Summary
        </div>

        <div class="text-2xl font-bold mt-2">
            <?= htmlspecialchars($equipment['itemno']) ?>
        </div>

        <div class="text-sm text-slate-300 mt-1">
            <?= htmlspecialchars($equipment['description_model']) ?>
        </div>


        <div class="border-t border-slate-700 my-4"></div>


        <div class="space-y-3 text-xs">

            <div class="flex justify-between gap-3">
                <span class="text-slate-400">Lab</span>
                <span class="text-right">
                    <?= htmlspecialchars($equipment['lab_name']) ?>
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-slate-400">Type</span>
                <span class="text-right">
                    <?= htmlspecialchars($equipment['type_name']) ?>
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-slate-400">IB No</span>
                <span class="text-right">
                    <?= htmlspecialchars($equipment['ib_no']) ?>
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-slate-400">Serial</span>
                <span class="text-right">
                    <?= htmlspecialchars($equipment['serial_no']) ?>
                </span>
            </div>

            <div class="flex justify-between gap-3">
                <span class="text-slate-400">Records</span>
                <span class="font-bold">
                    <?= count($history) ?>
                </span>
            </div>

        </div>


        <a
            href="view_equipment.php?id=<?= $equipment_id ?>"
            class="block text-center mt-5
                   bg-white text-slate-900
                   hover:bg-slate-100
                   rounded-lg py-2
                   text-xs font-semibold">

            View Full Equipment Details

        </a>

    </div>

</div>



<!-- ================================================================
     MAINTENANCE HISTORY
     ================================================================ -->

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

    <div class="px-4 py-3 border-b bg-slate-50
                flex flex-wrap justify-between items-center gap-2">

        <div>

            <h2 class="text-base font-bold text-slate-900">
                Maintenance History
            </h2>

            <p class="text-xs text-slate-500">
                <?= count($history) ?> record(s) found
            </p>

        </div>

        <a
            href="view_equipment.php?id=<?= $equipment_id ?>"
            class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">

            View Equipment →

        </a>

    </div>


    <?php if (count($history) > 0): ?>

        <div class="overflow-x-auto">

            <table class="w-full text-xs">

                <thead class="bg-slate-900 text-white">

                    <tr>

                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left whitespace-nowrap">Date</th>
                        <th class="px-3 py-2 text-left">Issue / Observation</th>
                        <th class="px-3 py-2 text-left">Action Taken</th>
                        <th class="px-3 py-2 text-left">Parts / Software</th>
                        <th class="px-3 py-2 text-left">Technician</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-center">Delete</th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    <?php foreach ($history as $index => $row): ?>

                        <?php
                        $status = $row['status'] ?? '';

                        $statusClass = 'bg-slate-100 text-slate-700';

                        if ($status === 'Completed') {
                            $statusClass = 'bg-green-100 text-green-700';
                        } elseif ($status === 'Pending') {
                            $statusClass = 'bg-yellow-100 text-yellow-700';
                        } elseif ($status === 'Follow-up Required') {
                            $statusClass = 'bg-orange-100 text-orange-700';
                        } elseif ($status === 'Out of Service') {
                            $statusClass = 'bg-red-100 text-red-700';
                        }
                        ?>

                        <tr class="hover:bg-slate-50">

                            <td class="px-3 py-2 text-slate-400">
                                <?= $index + 1 ?>
                            </td>


                            <td class="px-3 py-2 font-medium whitespace-nowrap">

                                <?= htmlspecialchars(
                                    $row['maintenance_date']
                                ) ?>

                            </td>


                            <td class="px-3 py-2 max-w-[220px]">

                                <div class="truncate"
                                     title="<?= htmlspecialchars(
                                         $row['issue_observation'] ?? ''
                                     ) ?>">

                                    <?= htmlspecialchars(
                                        $row['issue_observation'] ?? ''
                                    ) ?>

                                </div>

                            </td>


                            <td class="px-3 py-2 max-w-[220px]">

                                <div class="truncate"
                                     title="<?= htmlspecialchars(
                                         $row['action_taken'] ?? ''
                                     ) ?>">

                                    <?= htmlspecialchars(
                                        $row['action_taken'] ?? ''
                                    ) ?>

                                </div>

                            </td>


                            <td class="px-3 py-2">

                                <?= htmlspecialchars(
                                    $row['parts_software'] ?? ''
                                ) ?>

                            </td>


                            <td class="px-3 py-2 whitespace-nowrap">

                                <?= htmlspecialchars(
                                    $row['technician'] ?? ''
                                ) ?>

                            </td>


                            <td class="px-3 py-2">

                                <span class="<?= $statusClass ?>
                                             px-2 py-1 rounded-full
                                             font-semibold whitespace-nowrap">

                                    <?= htmlspecialchars($status) ?>

                                </span>

                            </td>


                            <td class="px-3 py-2 text-center">

                                <form
                                    method="POST"
                                    action="actions/maintenance_action.php"
                                    onsubmit="return confirm('Delete this maintenance record?');">

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="delete">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$row['id'] ?>">

                                    <input
                                        type="hidden"
                                        name="equipment_id"
                                        value="<?= (int)$equipment_id ?>">

                                    <button
                                        type="submit"
                                        class="bg-red-600 hover:bg-red-700
                                               text-white px-3 py-1
                                               rounded text-[11px] font-semibold">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="py-10 text-center">

            <div class="text-3xl mb-2">
                🔧
            </div>

            <h3 class="font-semibold text-slate-800">
                No Maintenance Records
            </h3>

            <p class="text-xs text-slate-500 mt-1">
                Add the first maintenance record using the form above.
            </p>

        </div>

    <?php endif; ?>

</div>


<?php else: ?>


<!-- ================================================================
     NO EQUIPMENT SELECTED
     ================================================================ -->

<div class="bg-white border border-slate-200
            rounded-xl py-16 text-center">

    <div class="text-4xl mb-3">
        🖥️
    </div>

    <h2 class="text-lg font-bold text-slate-800">
        Select an Equipment Item
    </h2>

    <p class="text-xs text-slate-500 mt-1">
        Select an equipment item above to view and manage its maintenance history.
    </p>

</div>


<?php endif; ?>


<?php require 'include/footer.php'; ?>