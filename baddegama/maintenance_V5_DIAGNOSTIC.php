<?php
$pageTitle = 'Service / Maintenance History';
require 'include/auth.php';
echo '<div style="font-family:Arial;padding:10px;background:#eff6ff"><b>Step 8:</b> loading header...<br>'; require 'include/header.php'; echo '<b>Step 8:</b> header loaded.</div>';

function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

echo '<div style="font-family:Arial;padding:10px"><b>Step 9:</b> variables loading...</div>';
$equipment_id = (int)($_GET['equipment_id'] ?? $_POST['equipment_id'] ?? 0);
$edit_id = (int)($_GET['edit_id'] ?? $_POST['edit_id'] ?? 0);
$return_itemno = trim($_GET['return_itemno'] ?? $_POST['return_itemno'] ?? '');

if ($equipment_id <= 0) {
    echo '<div class="bg-red-50 text-red-700 p-4 rounded-xl">Equipment ID is missing.</div>';
    require 'include/footer.php';
    exit;
}

/* Selected equipment */
$stmt = $con->prepare("
    SELECT e.*, l.lab_name, l.lab_code, t.type_name
    FROM equipment e
    JOIN labs l ON l.id=e.lab_id
    JOIN equipment_types t ON t.id=e.equipment_type_id
    WHERE e.id=? LIMIT 1
");
$stmt->bind_param("i", $equipment_id);
$stmt->execute();
$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    echo '<div class="bg-red-50 text-red-700 p-4 rounded-xl">Equipment not found.</div>';
    require 'include/footer.php';
    exit;
}

if ($return_itemno === '') {
    $return_itemno = $equipment['itemno'];
}

/* Save / Update */
echo '<div style="font-family:Arial;padding:10px"><b>Step 10:</b> POST section ready.</div>';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $form_action = $_POST['form_action'] ?? 'save';

    $date = trim($_POST['maintenance_date'] ?? date('Y-m-d'));
    $technician = trim($_POST['technician'] ?? '');
    $issue = trim($_POST['issue_observation'] ?? '');
    $action_taken = trim($_POST['action_taken'] ?? '');
    $parts = trim($_POST['parts_software'] ?? '');
    $status = trim($_POST['status'] ?? 'Completed');
    $remarks = trim($_POST['remarks'] ?? '');

    $allowed = ['Completed','Pending','Follow-up Required','Out of Service'];
    if (!in_array($status, $allowed, true)) $status = 'Completed';

    if ($form_action === 'update' && $edit_id > 0) {

        $stmt = $con->prepare("
            UPDATE equipment_maintenance
            SET maintenance_date=?, issue_observation=?, action_taken=?,
                parts_software=?, technician=?, status=?, remarks=?
            WHERE id=? AND equipment_id=?
        ");

        if (!$stmt) die('Database Error: '.h($con->error));

        $stmt->bind_param(
            "sssssssii",
            $date, $issue, $action_taken, $parts,
            $technician, $status, $remarks,
            $edit_id, $equipment_id
        );

        $stmt->execute();
        $stmt->close();

    } else {

        $stmt = $con->prepare("
            INSERT INTO equipment_maintenance
            (equipment_id, maintenance_date, issue_observation, action_taken,
             parts_software, technician, status, remarks)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        if (!$stmt) die('Database Error: '.h($con->error));

        $stmt->bind_param(
            "isssssss",
            $equipment_id, $date, $issue, $action_taken,
            $parts, $technician, $status, $remarks
        );

        $stmt->execute();
        $stmt->close();
    }

    /* Return to the SAME public QR equipment page */
    if ($return_itemno !== '') {
        header('Location: /equipment/?itemno='.urlencode($return_itemno));
    } else {
        header('Location: maintenance.php?equipment_id='.$equipment_id);
    }
    exit;
}

/* Record being edited */
echo '<div style="font-family:Arial;padding:10px"><b>Step 11:</b> edit-record section ready.</div>';
$editRecord = null;

if ($edit_id > 0) {
    $stmt = $con->prepare("
        SELECT id, maintenance_date, issue_observation, action_taken,
               parts_software, technician, status, remarks
        FROM equipment_maintenance
        WHERE id=? AND equipment_id=? LIMIT 1
    ");
    $stmt->bind_param("ii", $edit_id, $equipment_id);
    $stmt->execute();
    $editRecord = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$editRecord) $edit_id = 0;
}

$isEdit = ($editRecord !== null);

/* History for THIS equipment only */
echo '<div style="font-family:Arial;padding:10px"><b>Step 12:</b> history section ready.</div>';
$history = [];

$stmt = $con->prepare("
    SELECT id, maintenance_date, issue_observation, action_taken,
           parts_software, technician, status, remarks
    FROM equipment_maintenance
    WHERE equipment_id=?
    ORDER BY maintenance_date DESC, id DESC
");
$stmt->bind_param("i", $equipment_id);
$stmt->execute();
$r = $stmt->get_result();

while ($row = $r->fetch_assoc()) {
    $history[] = $row;
}
$stmt->close();

$val = function($key, $default='') use ($editRecord) {
    return $editRecord[$key] ?? $default;
};

echo '<div style="font-family:Arial;padding:10px"><b>Step 13:</b> history loaded.</div>';
$publicUrl = '/equipment/?itemno='.urlencode($equipment['itemno']);
?>

<div style="font-family:Arial;padding:10px;background:#f0fdf4"><b>Step 14:</b> HTML/UI starting...</div>
<style>
.maint-wrap{max-width:1200px;margin:auto}
.maint-top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.maint-actions{display:flex;gap:8px;flex-wrap:wrap}
.maint-btn{display:inline-flex;align-items:center;justify-content:center;padding:9px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none}
.btn-green{background:#059669;color:#fff}.btn-green:hover{background:#047857;color:#fff}
.btn-indigo{background:#4f46e5;color:#fff}.btn-indigo:hover{background:#4338ca;color:#fff}
.btn-dark{background:#334155;color:#fff}.btn-dark:hover{background:#1e293b;color:#fff}
.maint-label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:5px}
.maint-input{width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:8px;padding:9px 11px;font-size:13px;outline:none}
.maint-input:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.12)}
textarea.maint-input{min-height:80px;resize:vertical}
.pill{display:inline-block;padding:4px 9px;border-radius:999px;font-size:11px;font-weight:700}
.completed{background:#dcfce7;color:#15803d}.pending{background:#fef3c7;color:#a16207}
.follow{background:#ffedd5;color:#c2410c}.out{background:#fee2e2;color:#b91c1c}
@media(max-width:700px){.maint-actions{width:100%}.maint-btn{flex:1}}
</style>

<div class="maint-wrap">

    <div class="maint-top mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Service / Maintenance History
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                <?= $isEdit ? 'Edit maintenance record.' : 'Add and manage maintenance records.' ?>
            </p>
        </div>

        <div class="maint-actions">
            <a href="<?=h($publicUrl)?>" target="_blank" class="maint-btn btn-green">
                View Public Equipment
            </a>
            <?php if ($isEdit): ?>
                <a href="maintenance.php?equipment_id=<?=$equipment_id?>&return_itemno=<?=urlencode($return_itemno)?>" class="maint-btn btn-dark">
                    + Add New
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Selected equipment -->
    <div class="bg-white border border-slate-200 rounded-xl p-4 mb-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="text-[11px] text-slate-400 uppercase font-semibold">Selected Equipment</div>
                <div class="text-xl font-bold text-slate-900"><?=h($equipment['itemno'])?></div>
                <div class="text-xs text-slate-500"><?=h($equipment['description_model'])?></div>
            </div>
            <div class="flex flex-wrap gap-x-8 gap-y-2 text-xs">
                <div><span class="text-slate-400">Lab:</span> <strong><?=h($equipment['lab_name'])?></strong></div>
                <div><span class="text-slate-400">Serial:</span> <strong><?=h($equipment['serial_no'])?></strong></div>
                <div><span class="text-slate-400">Status:</span> <strong><?=h($equipment['status'])?></strong></div>
            </div>
        </div>
    </div>

    <!-- Add / Edit form -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden mb-4">
        <div class="px-4 py-3 border-b bg-slate-50">
            <h2 class="text-base font-bold text-slate-900">
                <?=$isEdit ? 'Edit Maintenance Record' : '+ Add Maintenance Record'?>
            </h2>
        </div>

        <form method="POST" action="maintenance.php" class="p-4">

            <input type="hidden" name="equipment_id" value="<?=$equipment_id?>">
            <input type="hidden" name="edit_id" value="<?=$edit_id?>">
            <input type="hidden" name="form_action" value="<?=$isEdit ? 'update' : 'save'?>">
            <input type="hidden" name="return_itemno" value="<?=h($return_itemno)?>">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                <div>
                    <label class="maint-label">Maintenance Date</label>
                    <input type="date" name="maintenance_date"
                           value="<?=h($val('maintenance_date',date('Y-m-d')))?>"
                           required class="maint-input">
                </div>

                <div>
                    <label class="maint-label">Technician</label>
                    <input type="text" name="technician"
                           value="<?=h($val('technician'))?>"
                           placeholder="Technician / Instructor"
                           class="maint-input">
                </div>

                <div class="md:col-span-2">
                    <label class="maint-label">Issue / Observation</label>
                    <textarea name="issue_observation" class="maint-input"
                              placeholder="Describe the issue or observation..."><?=h($val('issue_observation'))?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="maint-label">Action Taken</label>
                    <textarea name="action_taken" class="maint-input"
                              placeholder="Describe the maintenance / repair performed..."><?=h($val('action_taken'))?></textarea>
                </div>

                <div>
                    <label class="maint-label">Parts / Software</label>
                    <input type="text" name="parts_software"
                           value="<?=h($val('parts_software'))?>"
                           placeholder="RAM, SSD, Windows, Driver..."
                           class="maint-input">
                </div>

                <div>
                    <label class="maint-label">Status</label>
                    <?php $fs=$val('status','Completed'); ?>
                    <select name="status" class="maint-input">
                        <option value="Completed" <?=$fs==='Completed'?'selected':''?>>Completed</option>
                        <option value="Pending" <?=$fs==='Pending'?'selected':''?>>Pending</option>
                        <option value="Follow-up Required" <?=$fs==='Follow-up Required'?'selected':''?>>Follow-up Required</option>
                        <option value="Out of Service" <?=$fs==='Out of Service'?'selected':''?>>Out of Service</option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="maint-label">Remarks</label>
                    <textarea name="remarks" class="maint-input"
                              placeholder="Additional remarks..."><?=h($val('remarks'))?></textarea>
                </div>

            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit" class="maint-btn btn-green">
                    <?=$isEdit ? 'Update Maintenance Record' : 'Save Maintenance Record'?>
                </button>

                <?php if ($isEdit): ?>
                    <a href="maintenance.php?equipment_id=<?=$equipment_id?>&return_itemno=<?=urlencode($return_itemno)?>" class="maint-btn btn-dark">
                        Cancel Edit
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- History -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 border-b bg-slate-50 flex flex-wrap justify-between items-center gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Maintenance History</h2>
                <p class="text-xs text-slate-500"><?=count($history)?> record(s) for <?=h($equipment['itemno'])?></p>
            </div>
            <a href="<?=h($publicUrl)?>" class="text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                ← Public Equipment Page
            </a>
        </div>

        <?php if ($history): ?>
        <div class="overflow-x-auto">
            <table class="w-full text-xs">
                <thead class="bg-slate-900 text-white">
                    <tr>
                        <th class="px-3 py-2 text-left">#</th>
                        <th class="px-3 py-2 text-left">Date</th>
                        <th class="px-3 py-2 text-left">Issue / Observation</th>
                        <th class="px-3 py-2 text-left">Action Taken</th>
                        <th class="px-3 py-2 text-left">Parts / Software</th>
                        <th class="px-3 py-2 text-left">Technician</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-center">Edit</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php foreach($history as $i=>$row): ?>
                    <?php
                    $s=$row['status'] ?? '';
                    $sc='pill ';
                    if($s==='Completed') $sc.='completed';
                    elseif($s==='Pending') $sc.='pending';
                    elseif($s==='Follow-up Required') $sc.='follow';
                    elseif($s==='Out of Service') $sc.='out';
                    ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-2 text-slate-400"><?=($i+1)?></td>
                        <td class="px-3 py-2 whitespace-nowrap"><?=h($row['maintenance_date'])?></td>
                        <td class="px-3 py-2 max-w-[220px]"><div class="truncate" title="<?=h($row['issue_observation'])?>"><?=h($row['issue_observation'])?></div></td>
                        <td class="px-3 py-2 max-w-[220px]"><div class="truncate" title="<?=h($row['action_taken'])?>"><?=h($row['action_taken'])?></div></td>
                        <td class="px-3 py-2"><?=h($row['parts_software'])?></td>
                        <td class="px-3 py-2 whitespace-nowrap"><?=h($row['technician'])?></td>
                        <td class="px-3 py-2"><span class="<?=$sc?>"><?=h($s)?></span></td>
                        <td class="px-3 py-2 text-center">
                            <a href="maintenance.php?equipment_id=<?=$equipment_id?>&edit_id=<?= (int)$row['id']?>&return_itemno=<?=urlencode($return_itemno)?>"
                               class="maint-btn btn-indigo !py-1 !px-3 !text-[11px]">
                                Edit
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <div class="py-10 text-center">
                <div class="text-3xl mb-2">🔧</div>
                <h3 class="font-semibold text-slate-800">No Maintenance Records</h3>
                <p class="text-xs text-slate-500 mt-1">Add the first maintenance record above.</p>
            </div>
        <?php endif; ?>
    </div>

</div>

<div style="font-family:Arial;padding:10px;background:#f0fdf4"><b>Step 15:</b> page body completed. Loading footer...</div>
<?php require 'include/footer.php'; ?>
<div style="font-family:Arial;padding:10px;background:#dcfce7"><b>DIAGNOSTIC PASSED</b></div>
