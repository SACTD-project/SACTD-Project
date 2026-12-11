<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Permission Aware Equipment Details - STEP 7
|--------------------------------------------------------------------------
*/

$pageTitle = 'Equipment Details';

require 'include/auth.php';
require 'include/equipment_permission.php';
require 'include/header.php';

$id = (int)($_GET['id'] ?? 0);
if ($id < 1) {
    http_response_code(404);
    die('Equipment not found.');
}

nvti_require_equipment_access($con, $id);

$stmt = $con->prepare(
    "SELECT e.*, l.lab_name, l.lab_code, t.type_name
     FROM equipment e
     INNER JOIN labs l ON l.id = e.lab_id
     INNER JOIN equipment_types t ON t.id = e.equipment_type_id
     WHERE e.id = ?
     LIMIT 1"
);

if (!$stmt) die('Database error.');
$stmt->bind_param('i', $id);
$stmt->execute();
$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    http_response_code(404);
    die('Equipment not found.');
}

$history = [];
$stmt = $con->prepare(
    "SELECT id, maintenance_date, issue_observation, action_taken,
            parts_software, technician, maintenance_cost, status, remarks
     FROM equipment_maintenance
     WHERE equipment_id = ?
     ORDER BY maintenance_date DESC, id DESC"
);

if ($stmt) {
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $history[] = $row;
    }
    $stmt->close();
}
?>

<div class="max-w-6xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Equipment Details</h1>
            <p class="text-xs text-slate-500 mt-1">
                Permission-controlled equipment information.
            </p>
        </div>
        <div class="flex gap-2">
            <a href="maintenance.php?equipment_id=<?= $id ?>"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">
                Maintenance
            </a>
            <a href="generate_qr.php?id=<?= $id ?>"
               class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-semibold">
                QR Code
            </a>
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl p-5 mb-5">
        <div class="flex flex-wrap items-start justify-between gap-5">
            <div>
                <div class="text-xs uppercase text-slate-400 font-semibold">Asset ID</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">
                    <?= htmlspecialchars($equipment['itemno']) ?>
                </div>
                <div class="text-sm text-slate-500 mt-1">
                    <?= htmlspecialchars($equipment['description_model'] ?? '') ?>
                </div>
            </div>
            <div class="px-3 py-2 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                <?= htmlspecialchars($equipment['status'] ?? '') ?>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-5">
            <?php
            $details = [
                ['Lab', $equipment['lab_name'] ?? ''],
                ['Equipment Type', $equipment['type_name'] ?? ''],
                ['Location', $equipment['location'] ?? ''],
                ['IB No', $equipment['ib_no'] ?? ''],
                ['Serial No', $equipment['serial_no'] ?? ''],
                ['Quantity', $equipment['qty'] ?? 1],
                ['HDD / Storage', $equipment['hdd'] ?? ''],
                ['RAM', $equipment['ram'] ?? ''],
                ['Processor', $equipment['processor'] ?? ''],
                ['Purchase Date', $equipment['purchase_date'] ?? ''],
                ['Warranty Expiry', $equipment['warranty_expiry'] ?? '']
            ];
            foreach ($details as $detail):
            ?>
                <div class="border border-slate-200 rounded-lg p-3">
                    <div class="text-[11px] uppercase text-slate-400 font-semibold">
                        <?= htmlspecialchars($detail[0]) ?>
                    </div>
                    <div class="text-sm font-medium text-slate-800 mt-1">
                        <?= htmlspecialchars((string)$detail[1]) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($equipment['notes'])): ?>
            <div class="mt-4 bg-slate-50 rounded-lg p-4 text-sm text-slate-700">
                <strong>Notes:</strong>
                <?= nl2br(htmlspecialchars($equipment['notes'])) ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b bg-slate-50">
            <h2 class="font-bold text-slate-900">Maintenance History</h2>
            <p class="text-xs text-slate-500 mt-1">
                <?= count($history) ?> record(s)
            </p>
        </div>

        <?php if ($history): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-xs">
                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">Issue / Observation</th>
                            <th class="p-3 text-left">Action Taken</th>
                            <th class="p-3 text-left">Parts / Software</th>
                            <th class="p-3 text-left">Technician</th>
                            <th class="p-3 text-left">Maintenance Cost</th>
                            <th class="p-3 text-left">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($history as $row): ?>
                            <tr class="hover:bg-slate-50 align-top">
                                <td class="p-3 whitespace-nowrap">
                                    <?= htmlspecialchars($row['maintenance_date']) ?>
                                </td>
                                <td class="p-3">
                                    <?= nl2br(htmlspecialchars($row['issue_observation'] ?? '')) ?>
                                </td>
                                <td class="p-3">
                                    <?= nl2br(htmlspecialchars($row['action_taken'] ?? '')) ?>
                                </td>
                                <td class="p-3">
                                    <?= htmlspecialchars($row['parts_software'] ?? '') ?>
                                </td>
                                <td class="p-3">
                                    <?= htmlspecialchars($row['technician'] ?? '') ?>
                                </td>
                                <td class="p-3 whitespace-nowrap font-semibold">
                                    LKR <?= number_format((float)($row['maintenance_cost'] ?? 0), 2) ?>
                                </td>
                                <td class="p-3 whitespace-nowrap">
                                    <?= htmlspecialchars($row['status'] ?? '') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="p-10 text-center text-sm text-slate-500">
                No maintenance history available.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'include/footer.php'; ?>
