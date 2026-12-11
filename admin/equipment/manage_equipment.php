<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Equipment Management
| File: /admin/equipment/index.php
| Restored equipment listing page
|--------------------------------------------------------------------------
*/

$pageTitle = 'Equipment Management';

require 'include/header.php';

/* -------------------------------------------------------------
   SEARCH / FILTERS
   ------------------------------------------------------------- */

$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

$where  = [];
$params = [];
$bind   = '';

if ($q !== '') {
    $where[] = '(e.itemno LIKE ? OR e.description_model LIKE ? OR
                 e.serial_no LIKE ? OR e.ib_no LIKE ?)';
    $v = "%$q%";
    $params[] = $v;
    $params[] = $v;
    $params[] = $v;
    $params[] = $v;
    $bind .= 'ssss';
}

if ($lab > 0) {
    $where[] = 'e.lab_id = ?';
    $params[] = $lab;
    $bind .= 'i';
}

if ($type > 0) {
    $where[] = 'e.equipment_type_id = ?';
    $params[] = $type;
    $bind .= 'i';
}

$sql = "
    SELECT
        e.*,
        l.lab_code,
        l.lab_name,
        t.type_code,
        t.type_name
    FROM equipment e
    JOIN labs l
        ON l.id = e.lab_id
    JOIN equipment_types t
        ON t.id = e.equipment_type_id
";

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY e.itemno ASC';

$stmt = $con->prepare($sql);

if (!$stmt) {
    die('Database error: ' . htmlspecialchars($con->error));
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$list = $stmt->get_result();

/* -------------------------------------------------------------
   FILTER DATA
   ------------------------------------------------------------- */

$labs = $con->query("
    SELECT id, lab_name
    FROM labs
    ORDER BY lab_name
");

$types = $con->query("
    SELECT id, type_name
    FROM equipment_types
    ORDER BY type_name
");

/* -------------------------------------------------------------
   EXPORT / QR FILTER PARAMETERS
   ------------------------------------------------------------- */

$exportParams = http_build_query([
    'q'    => $q,
    'lab'  => $lab,
    'type' => $type
]);

$totalShown = $list->num_rows;
?>

<div class="max-w-7xl mx-auto">

    <!-- =========================================================
         PAGE HEADER
         ========================================================= -->

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Equipment Management
            </h1>

            <p class="text-slate-500">
                Search, select, export, maintain and generate QR labels.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            <a
                href="export_search_csv.php?<?= htmlspecialchars($exportParams) ?>"
                class="bg-slate-700 hover:bg-slate-800
                       text-white px-4 py-2 rounded-lg
                       font-semibold">
                Export CSV
            </a>

            <a
                href="export_search_pdf.php?<?= htmlspecialchars($exportParams) ?>"
                target="_blank"
                class="bg-red-600 hover:bg-red-700
                       text-white px-4 py-2 rounded-lg
                       font-semibold">
                Export PDF
            </a>

            <a
                href="download_all_qr.php?<?= htmlspecialchars($exportParams) ?>"
                class="bg-amber-500 hover:bg-amber-600
                       text-white px-4 py-2 rounded-lg
                       font-semibold">
                Download All QR
            </a>

            <a
                href="add_equipment.php"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white px-4 py-2 rounded-lg
                       font-semibold">
                + Add Equipment
            </a>

        </div>
    </div>


    <!-- =========================================================
         SEARCH / FILTER
         ========================================================= -->

    <form
        method="get"
        class="bg-white rounded-xl shadow p-4 mb-1">

        <div class="bg-white rounded-xl shadow p-4 mb-1">

    <div class="flex items-end gap-2">

        <!-- Search -->
        <div class="flex-1">
            <label class="block text-xs font-semibold text-slate-600 mb-1">
                Search Equipment
            </label>

            <input
                type="text"
                name="q"
                value="<?= htmlspecialchars($q) ?>"
                placeholder="Search item, serial, IB no, model..."
                class="w-full border border-slate-300
                       rounded-lg p-2.5
                       focus:ring-2 focus:ring-indigo-200
                       focus:border-indigo-500">
        </div>


        <!-- Laboratory -->
        <div class="w-64">
            <label class="block text-xs font-semibold text-slate-600 mb-1">
                Laboratory
            </label>

            <select
                name="lab"
                class="w-full border border-slate-300
                       rounded-lg p-2.5">

                <option value="0">All Labs</option>

                <?php if ($labs): ?>
                    <?php while ($r = $labs->fetch_assoc()): ?>

                        <option
                            value="<?= (int)$r['id'] ?>"
                            <?= $lab === (int)$r['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($r['lab_name']) ?>

                        </option>

                    <?php endwhile; ?>
                <?php endif; ?>

            </select>
        </div>


        <!-- Equipment Type -->
        <div class="w-64">
            <label class="block text-xs font-semibold text-slate-600 mb-1">
                Equipment Type
            </label>

            <select
                name="type"
                class="w-full border border-slate-300
                       rounded-lg p-2.5">

                <option value="0">All Types</option>

                <?php if ($types): ?>
                    <?php while ($r = $types->fetch_assoc()): ?>

                        <option
                            value="<?= (int)$r['id'] ?>"
                            <?= $type === (int)$r['id'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($r['type_name']) ?>

                        </option>

                    <?php endwhile; ?>
                <?php endif; ?>

            </select>
        </div>


        <!-- Search Button -->
        <button
            type="submit"
            class="bg-indigo-600 hover:bg-indigo-700
                   text-white px-5 py-2.5
                   rounded-lg font-semibold
                   whitespace-nowrap">

            Search

        </button>


        <!-- Clear Button -->
        <a
            href="index.php"
            class="bg-slate-200 hover:bg-slate-300
                   text-slate-800 px-5 py-2.5
                   rounded-lg font-semibold
                   whitespace-nowrap">

            Clear

        </a>

    </div>


    <!-- Record Count -->
    <div class="text-right text-sm text-slate-500 mt-2">
        <?= $totalShown ?> equipment record(s)
    </div>

</div>
    </form>


    <!-- =========================================================
         EQUIPMENT TABLE
         ========================================================= -->

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="px-4 py-3 border-b bg-slate-50
                    flex flex-wrap items-center
                    justify-between gap-2">

            <div>
                <h2 class="font-bold text-slate-900">
                    Equipment List
                </h2>

                <p class="text-xs text-slate-500">
                    Select an equipment item to view, edit, export,
                    maintain or generate its QR label.
                </p>
            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-900 text-white">

                    <tr>

                        <th class="p-3 text-center w-12">
                            #
                        </th>

                        <th class="p-3 text-left">
                            Asset ID
                        </th>

                        <th class="p-3 text-left">
                            Laboratory
                        </th>

                        <th class="p-3 text-left">
                            Equipment
                        </th>

                        <th class="p-3 text-left">
                            Serial / IB
                        </th>

                        <th class="p-3 text-center">
                            Qty
                        </th>

                        <th class="p-3 text-center">
                            Status
                        </th>

                        <th class="p-3 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                <?php if ($list->num_rows > 0): ?>

                    <?php $rowNo = 1; ?>

                    <?php while ($r = $list->fetch_assoc()): ?>

                        <?php
                        $status = strtolower(
                            trim($r['status'] ?? '')
                        );

                        $statusClass =
                            $status === 'active'
                            ? 'bg-green-100 text-green-700'
                            : 'bg-slate-100 text-slate-700';
                        ?>

                        <tr
                            class="border-t hover:bg-slate-50">

                            <td class="p-1 text-center
                                       text-slate-400">
                                <?= $rowNo++ ?>
                            </td>


                            <td class="p-1">

                                <div class="font-bold
                                            text-slate-900
                                            whitespace-nowrap">

                                    <?= htmlspecialchars(
                                        $r['itemno']
                                    ) ?>

                                </div>

                                <div class="text-[11px]
                                            text-slate-400">

                                    <?= htmlspecialchars(
                                        $r['type_code'] ?? ''
                                    ) ?>

                                </div>

                            </td>


                            <td class="p-1">

                                <div class="font-medium
                                            text-slate-800">

                                    <?= htmlspecialchars(
                                        $r['lab_name']
                                    ) ?>

                                </div>

                                <div class="text-xs
                                            text-slate-400">

                                    <?= htmlspecialchars(
                                        $r['lab_code']
                                    ) ?>

                                </div>

                            </td>


                            <td class="p-1">

                                <div class="font-semibold
                                            text-slate-800">

                                    <?= htmlspecialchars(
                                        $r['description_model']
                                    ) ?>

                                </div>

                                <div class="text-xs
                                            text-slate-400">

                                    <?= htmlspecialchars(
                                        $r['type_name']
                                    ) ?>

                                </div>

                            </td>


                            <td class="p-1">

                                <div class="text-slate-700">
                                    <?= htmlspecialchars(
                                        $r['serial_no'] ?? ''
                                    ) ?>
                                </div>

                                <div class="text-xs
                                            text-slate-400">

                                    IB:
                                    <?= htmlspecialchars(
                                        $r['ib_no'] ?? ''
                                    ) ?>

                                </div>

                            </td>


                            <td class="p-1 text-center
                                       font-semibold">

                                <?= str_pad(
                                    (string)(
                                        (int)($r['qty'] ?? 1)
                                    ),
                                    2,
                                    '0',
                                    STR_PAD_LEFT
                                ) ?>

                            </td>


                            <td class="p-1 text-center">

                                <span
                                    class="<?= $statusClass ?>
                                           px-2.5 py-1 rounded-full
                                           text-xs font-semibold">

                                    <?= htmlspecialchars(
                                        $r['status']
                                    ) ?>

                                </span>

                            </td>


                            <td class="p-1">

                             <div class="flex items-center justify-center gap-1 whitespace-nowrap">
                            
                                <a
                                    href="view_equipment.php?id=<?= (int)$r['id'] ?>"
                                    class="bg-blue-600 hover:bg-blue-700
                                           text-white px-2 py-1 rounded text-xs font-semibold">
                                    View
                                </a>
                            
                                <a
                                    href="edit_equipment.php?id=<?= (int)$r['id'] ?>"
                                    class="bg-indigo-600 hover:bg-indigo-700
                                           text-white px-2 py-1 rounded text-xs font-semibold">
                                    Edit
                                </a>
                            
                               
                            
                                <a
                                    href="export_equipment_pdf.php?id=<?= (int)$r['id'] ?>"
                                    target="_blank"
                                    class="bg-red-600 hover:bg-red-700
                                           text-white px-2 py-1 rounded text-xs font-semibold">
                                    PDF
                                </a>
                            
                                <a
                                    href="generate_qr.php?id=<?= (int)$r['id'] ?>"
                                    class="bg-emerald-600 hover:bg-emerald-700
                                           text-white px-2 py-1 rounded text-xs font-semibold">
                                    QR
                                </a>
                            
                                <a
                                    href="maintenance.php?equipment_id=<?= (int)$r['id'] ?>"
                                    class="bg-amber-500 hover:bg-amber-600
                                           text-white px-2 py-1 rounded text-xs font-semibold">
                                    Maintenance
                                </a>
                            
                                <form
                                    method="post"
                                    action="actions/equipment_action.php"
                                    class="inline m-0"
                                    onsubmit="return confirm('Delete this equipment and its maintenance history?');">
                            
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                            
                                    <button
                                        type="submit"
                                            title="Delete Equipment"
                                            aria-label="Delete Equipment"
                                            class="bg-red-400 hover:bg-red-600
                                                   text-red-600 hover:text-red-700
                                                   w-8 h-8 rounded
                                                   flex items-center justify-center
                                                   text-base font-semibold">
                                        
                                            🗑️

                                    </button>
                            
                                </form>
                            
                            </div>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="8"
                            class="p-12 text-center">

                            <div class="text-4xl mb-3">
                                🖥️
                            </div>

                            <div class="font-bold
                                        text-slate-800">

                                No Equipment Found

                            </div>

                            <div class="text-sm
                                        text-slate-500 mt-1">

                                Try another search or filter.

                            </div>

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<?php require 'include/footer.php'; ?>