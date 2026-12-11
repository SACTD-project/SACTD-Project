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

function e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/*
|--------------------------------------------------------------------------
| Selected Equipment
|--------------------------------------------------------------------------
*/

$equipment_id = isset($_GET['equipment_id'])
    ? (int) $_GET['equipment_id']
    : (int) ($_POST['equipment_id'] ?? 0);

$edit_id = isset($_GET['edit_id'])
    ? (int) $_GET['edit_id']
    : (int) ($_POST['edit_id'] ?? 0);

$return_itemno = trim(
    $_GET['return_itemno'] ??
    $_POST['return_itemno'] ??
    ''
);

/*
|--------------------------------------------------------------------------
| Get All Equipment
|--------------------------------------------------------------------------
*/

$equipmentList = [];

$sql = "
    SELECT
        e.id,
        e.itemno,
        e.description_model,
        e.serial_no,
        e.status,
        l.lab_name
    FROM equipment e
    JOIN labs l ON l.id = e.lab_id
    ORDER BY e.itemno ASC
";

$result = $con->query($sql);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $equipmentList[] = $row;
    }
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
        JOIN labs l ON l.id = e.lab_id
        JOIN equipment_types t ON t.id = e.equipment_type_id
        WHERE e.id = ?
        LIMIT 1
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
| If itemno was not supplied, use selected equipment itemno.
|--------------------------------------------------------------------------
*/

if ($equipment && $return_itemno === '') {
    $return_itemno = $equipment['itemno'] ?? '';
}

/*
|--------------------------------------------------------------------------
| Edit Record
|--------------------------------------------------------------------------
*/

$editRecord = null;

if ($equipment_id > 0 && $edit_id > 0) {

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
        WHERE id = ?
          AND equipment_id = ?
        LIMIT 1
    ");

    if ($stmt) {

        $stmt->bind_param(
            "ii",
            $edit_id,
            $equipment_id
        );

        $stmt->execute();

        $editRecord = $stmt->get_result()->fetch_assoc();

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

$formDate = $editRecord['maintenance_date'] ?? date('Y-m-d');
$formTechnician = $editRecord['technician'] ?? '';
$formIssue = $editRecord['issue_observation'] ?? '';
$formAction = $editRecord['action_taken'] ?? '';
$formParts = $editRecord['parts_software'] ?? '';
$formStatus = $editRecord['status'] ?? 'Completed';
$formRemarks = $editRecord['remarks'] ?? '';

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

        <div class="flex flex-wrap gap-2">

        <a
            href="export_equipment_pdf.php?id=<?= $equipment_id ?>"
            target="_blank"
            class="inline-flex items-center justify-center
                   bg-red-600 hover:bg-red-700
                   text-white text-xs font-semibold
                   px-4 py-2 rounded-lg">

            Export Full PDF

        </a>

        <a
            href="view_equipment.php?id=<?= $equipment_id ?>"
            class="inline-flex items-center justify-center
                   bg-slate-700 hover:bg-slate-800
                   text-white text-xs font-semibold
                   px-4 py-2 rounded-lg">

            ← View Equipment

        </a>

    </div>

    <?php endif; ?>

</div>



<!-- ================================================================
     EQUIPMENT SELECTOR
     ================================================================ -->

<div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">

    <form
        method="GET"
        action="maintenance.php"
        class="flex flex-col sm:flex-row gap-2 items-end">

        <div class="flex-1 w-full">

            <label class="block text-xs font-medium text-slate-600 mb-1">
                Select Equipment
            </label>

            <select
                name="equipment_id"
                onchange="this.form.submit()"
                class="w-full h-10 border border-slate-300
                       rounded-lg px-3 text-sm
                       focus:ring-2 focus:ring-indigo-200
                       focus:border-indigo-500">

                <option value="">
                    -- Select Equipment --
                </option>

                <?php foreach ($equipmentList as $item): ?>

                    <option
                        value="<?= (int)$item['id'] ?>"
                        <?= $equipment_id == $item['id'] ? 'selected' : '' ?>>

                        <?= htmlspecialchars($item['itemno']) ?>
                        -
                        <?= htmlspecialchars($item['description_model']) ?>
                        (<?= htmlspecialchars($item['lab_name']) ?>)

                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <button
            type="submit"
            class="h-10 px-5 bg-indigo-600
                   hover:bg-indigo-700 text-white
                   rounded-lg text-sm font-semibold">

            View History

        </button>

    </form>

</div>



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
                <?= $editRecord ? 'Edit Maintenance Record' : '+ Add Maintenance Record' ?>
            </h2>

        </div>


        <form
            method="POST"
            action="actions/maintenance_action.php"
            class="p-4">

            <input
                type="hidden"
                name="action"
                value="<?= $editRecord ? 'update' : 'save' ?>">

            <input
                type="hidden"
                name="equipment_id"
                value="<?= (int)$equipment_id ?>">

            <input
                type="hidden"
                name="edit_id"
                value="<?= (int)$edit_id ?>">

            <input
                type="hidden"
                name="return_itemno"
                value="<?= e($return_itemno) ?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Maintenance Date
                    </label>

                    <input
                        type="date"
                        name="maintenance_date"
                        value="<?= e($formDate) ?>"
                        required
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Technician
                    </label>

                    <input
                        type="text"
                        name="technician"
                        value="<?= e($formTechnician) ?>"
                        placeholder="Technician / Instructor"
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">
                </div>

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
                               resize-y"><?= e($formIssue) ?></textarea>
                </div>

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
                               resize-y"><?= e($formAction) ?></textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Parts / Software
                    </label>

                    <input
                        type="text"
                        name="parts_software"
                        value="<?= e($formParts) ?>"
                        placeholder="RAM, SSD, Windows, Driver..."
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full h-10 border border-slate-300
                               rounded-lg px-3 text-sm">

                        <option value="Completed"
                            <?= $formStatus === 'Completed' ? 'selected' : '' ?>>
                            Completed
                        </option>

                        <option value="Pending"
                            <?= $formStatus === 'Pending' ? 'selected' : '' ?>>
                            Pending
                        </option>

                        <option value="Follow-up Required"
                            <?= $formStatus === 'Follow-up Required' ? 'selected' : '' ?>>
                            Follow-up Required
                        </option>

                        <option value="Out of Service"
                            <?= $formStatus === 'Out of Service' ? 'selected' : '' ?>>
                            Out of Service
                        </option>

                    </select>
                </div>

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
                               resize-y"><?= e($formRemarks) ?></textarea>
                </div>

            </div>

            <div class="mt-3 flex flex-wrap gap-2">

                <button
                    type="submit"
                    class="inline-flex items-center
                           justify-center
                           bg-emerald-600 hover:bg-emerald-700
                           text-white px-5 py-2
                           rounded-lg text-sm font-semibold">

                    <?= $editRecord
                        ? 'Update Maintenance Record'
                        : 'Save Maintenance Record' ?>

                </button>

                <?php if ($editRecord): ?>

                    <a
                        href="maintenance.php?equipment_id=<?= (int)$equipment_id ?>&return_itemno=<?= urlencode($return_itemno) ?>"
                        class="inline-flex items-center justify-center
                               bg-slate-600 hover:bg-slate-700
                               text-white px-5 py-2
                               rounded-lg text-sm font-semibold">

                        Cancel Edit

                    </a>

                <?php endif; ?>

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
                        <th class="px-3 py-2 text-center">Action</th>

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
                                <div class="flex flex-wrap justify-center gap-1">

                                    <a
                                        href="maintenance.php?equipment_id=<?= (int)$equipment_id ?>&edit_id=<?= (int)$row['id'] ?>&return_itemno=<?= urlencode($return_itemno) ?>"
                                        class="bg-indigo-600 hover:bg-indigo-700
                                               text-white px-3 py-1
                                               rounded text-[11px] font-semibold">
                                        Edit
                                    </a>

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

                                        <input
                                            type="hidden"
                                            name="return_itemno"
                                            value="<?= e($return_itemno) ?>">

                                        <button
                                            type="submit"
                                            class="bg-red-600 hover:bg-red-700
                                                   text-white px-3 py-1
                                                   rounded text-[11px] font-semibold">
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