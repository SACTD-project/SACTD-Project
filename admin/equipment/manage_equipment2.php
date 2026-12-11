<?php
$pageTitle='Manage Equipment';
require 'include/header.php';

$q    = trim($_GET['q'] ?? '');
$lab  = (int)($_GET['lab'] ?? 0);
$type = (int)($_GET['type'] ?? 0);

$where = [];
$params = [];
$bind = '';

if ($q !== '') {
    $where[] = '(e.itemno LIKE ? OR e.description_model LIKE ? OR e.serial_no LIKE ? OR e.ib_no LIKE ?)';
    $v = "%$q%";
    array_push($params, $v, $v, $v, $v);
    $bind .= 'ssss';
}

if ($lab) {
    $where[] = 'e.lab_id=?';
    $params[] = $lab;
    $bind .= 'i';
}

if ($type) {
    $where[] = 'e.equipment_type_id=?';
    $params[] = $type;
    $bind .= 'i';
}

$sql = 'SELECT e.*,l.lab_code,l.lab_name,t.type_code,t.type_name
        FROM equipment e
        JOIN labs l ON l.id=e.lab_id
        JOIN equipment_types t ON t.id=e.equipment_type_id'
     . ($where ? ' WHERE '.implode(' AND ', $where) : '')
     . ' ORDER BY e.itemno';

$s = $con->prepare($sql);

if ($bind) {
    $s->bind_param($bind, ...$params);
}

$s->execute();
$list = $s->get_result();

$labs = $con->query('SELECT id,lab_name FROM labs ORDER BY lab_name');
$types = $con->query('SELECT id,type_name FROM equipment_types ORDER BY type_name');

/*
|--------------------------------------------------------------------------
| Keep exactly the same filters for CSV/PDF export
|--------------------------------------------------------------------------
*/
$exportParams = http_build_query([
    'q'    => $q,
    'lab'  => $lab,
    'type' => $type
]);
?>

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">

    <div>
        <h1 class="text-3xl font-bold">Equipment Management</h1>
        <p class="text-slate-500">
            Search, edit, maintain and generate QR labels.
        </p>
    </div>

    <div class="flex flex-wrap gap-2">

        <!-- EXPORT CURRENT SEARCH RESULT -->
        <a
            href="export_all_equipment_csv.php?<?= htmlspecialchars($exportParams) ?>"
            class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-semibold">
            Export CSV
        </a>

        <a
            href="export_all_equipment_pdf.php?<?= htmlspecialchars($exportParams) ?>"
            target="_blank"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-semibold">
            Export PDF
        </a>

        <!-- ADD EQUIPMENT -->
        <a
            href="add_equipment.php"
            class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg font-semibold">
            + Add Equipment
        </a>

    </div>
</div>

<form
    method="get"
    class="bg-white rounded-xl shadow p-4 mb-5 grid md:grid-cols-4 gap-3">

    <input
        name="q"
        value="<?= htmlspecialchars($q) ?>"
        placeholder="Search item, serial, IB no..."
        class="border rounded-lg p-2">

    <select name="lab" class="border rounded-lg p-2">
        <option value="0">All Labs</option>

        <?php while($r=$labs->fetch_assoc()): ?>

            <option
                value="<?= $r['id'] ?>"
                <?= $lab==$r['id'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($r['lab_name']) ?>

            </option>

        <?php endwhile; ?>

    </select>

    <select name="type" class="border rounded-lg p-2">

        <option value="0">All Types</option>

        <?php while($r=$types->fetch_assoc()): ?>

            <option
                value="<?= $r['id'] ?>"
                <?= $type==$r['id'] ? 'selected' : '' ?>>

                <?= htmlspecialchars($r['type_name']) ?>

            </option>

        <?php endwhile; ?>

    </select>

    <button class="bg-slate-900 hover:bg-slate-800 text-white rounded-lg p-2">
        Search
    </button>

</form>

<?php if ($q !== '' || $lab > 0 || $type > 0): ?>

<div class="mb-3 text-sm text-slate-600">

    <strong>Current Filter:</strong>

    <?php if ($q !== ''): ?>
        Search = "<?= htmlspecialchars($q) ?>"
    <?php endif; ?>

    <?php if ($lab > 0): ?>
        &nbsp; | &nbsp; Lab selected
    <?php endif; ?>

    <?php if ($type > 0): ?>
        &nbsp; | &nbsp; Type selected
    <?php endif; ?>

    <span class="ml-2 text-emerald-700 font-semibold">
        Export buttons will export ONLY this result.
    </span>

</div>

<?php endif; ?>

<div class="bg-white rounded-xl shadow overflow-x-auto">

    <table class="w-full text-sm">

        <thead class="bg-slate-900 text-white">

            <tr>

                <th class="p-3 text-left">Item No</th>
                <th class="p-3 text-left">Lab</th>
                <th class="p-3 text-left">Equipment</th>
                <th class="p-3 text-left">Serial / IB</th>
                <th class="p-3 text-center">Qty</th>
                <th class="p-3 text-center">Status</th>
                <th class="p-3">Actions</th>

            </tr>

        </thead>

        <tbody>

        <?php while($r=$list->fetch_assoc()): ?>

            <tr class="border-t hover:bg-slate-50">

                <td class="p-3 font-bold whitespace-nowrap">
                    <?= htmlspecialchars($r['itemno']) ?>
                </td>

                <td class="p-3">
                    <?= htmlspecialchars($r['lab_name']) ?>
                </td>

                <td class="p-3">

                    <?= htmlspecialchars($r['description_model']) ?>

                    <div class="text-xs text-slate-400">
                        <?= htmlspecialchars($r['type_name']) ?>
                    </div>

                </td>

                <td class="p-3">

                    <?= htmlspecialchars($r['serial_no']) ?>

                    <div class="text-xs text-slate-400">
                        <?= htmlspecialchars($r['ib_no']) ?>
                    </div>

                </td>

                <td class="p-3 text-center font-semibold">
                    <?= str_pad((string)((int)($r['qty'] ?? 1)), 2, '0', STR_PAD_LEFT) ?>
                </td>

                <td class="p-3 text-center">

                    <span class="px-2 py-1 rounded-full text-xs bg-slate-100">
                        <?= htmlspecialchars($r['status']) ?>
                    </span>

                </td>

                <td class="p-3 whitespace-nowrap">

                    <a
                        class="text-blue-600 mr-2"
                        href="view_equipment.php?id=<?= $r['id'] ?>">
                        View
                    </a>

                    <a
                        class="text-indigo-600 mr-2"
                        href="edit_equipment.php?id=<?= $r['id'] ?>">
                        Edit
                    </a>

                    <a
                        class="text-emerald-600 mr-2"
                        href="generate_qr.php?id=<?= $r['id'] ?>">
                        QR
                    </a>

                    <a
                        class="text-amber-600 mr-2"
                        href="maintenance.php?equipment_id=<?= $r['id'] ?>">
                        Maintenance
                    </a>

                    <form
                        class="inline"
                        method="post"
                        action="actions/equipment_action.php"
                        onsubmit="return confirm('Delete this equipment and its maintenance history?')">

                        <input
                            type="hidden"
                            name="action"
                            value="delete">

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $r['id'] ?>">

                        <button class="text-red-600">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

        </tbody>

    </table>

</div>

<?php require 'include/footer.php'; ?>