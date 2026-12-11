<?php
$pageTitle = 'Service / Maintenance History';
require 'include/auth.php';
require 'include/header.php';

$equipment_id = (int)($_GET['equipment_id'] ?? 0);
$edit_id = (int)($_GET['edit_id'] ?? 0);
$filter_lab = (int)($_GET['filter_lab'] ?? 0);
$filter_type = (int)($_GET['filter_type'] ?? 0);
$keyword = trim($_GET['keyword'] ?? '');
$msg = trim($_GET['msg'] ?? '');

$isAdmin = bdg_is_admin();
$isInstructor = bdg_is_instructor();

if (!$isAdmin && !$isInstructor) {
    http_response_code(403);
    exit('403 - Maintenance access is not available.');
}

/* ---------------- Equipment list ---------------- */
$equipmentList = [];

$sql = "SELECT DISTINCT
            e.id,e.itemno,e.description_model,e.serial_no,e.ib_no,e.status,
            e.lab_id,e.equipment_type_id,
            l.lab_name,l.lab_code,t.type_name
        FROM equipment e
        INNER JOIN labs l ON l.id=e.lab_id
        INNER JOIN equipment_types t ON t.id=e.equipment_type_id";

$where = ["e.status='Active'"];
$params = [];
$bind = '';

if (!$isAdmin) {
    $courses = bdg_course_nos();

    if (!$courses) {
        $where[] = '1=0';
    } else {
        $place = implode(',', array_fill(0, count($courses), '?'));
        $where[] = "l.course_no IN ($place)";
        $params = array_merge($params, $courses);
        $bind .= str_repeat('s', count($courses));
    }
}

if ($filter_lab > 0) {
    $where[] = 'e.lab_id=?';
    $params[] = $filter_lab;
    $bind .= 'i';
}

if ($filter_type > 0) {
    $where[] = 'e.equipment_type_id=?';
    $params[] = $filter_type;
    $bind .= 'i';
}

if ($keyword !== '') {
    $where[] = '(e.itemno LIKE ? OR e.description_model LIKE ? OR
                 e.serial_no LIKE ? OR e.ib_no LIKE ?)';
    $key = '%' . $keyword . '%';
    array_push($params, $key, $key, $key, $key);
    $bind .= 'ssss';
}

$sql .= ' WHERE ' . implode(' AND ', $where) . ' ORDER BY e.itemno ASC';

$stmt = $con->prepare($sql);
if (!$stmt) {
    exit('Equipment query error: ' . h($con->error));
}

if ($bind !== '') {
    $stmt->bind_param($bind, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $equipmentList[] = $row;
}
$stmt->close();

/* ---------------- Filters ---------------- */
$labList = [];
$r = $con->query(
    $isAdmin
    ? "SELECT id,lab_name,lab_code FROM labs WHERE status='Active' ORDER BY lab_name"
    : "SELECT DISTINCT l.id,l.lab_name,l.lab_code
       FROM labs l
       INNER JOIN instructor_labs il ON il.lab_id=l.id
       WHERE il.staff_id='" . $con->real_escape_string(bdg_staff_id()) . "'
         AND il.status='active'
         AND l.status='Active'
       ORDER BY l.lab_name"
);

if ($r) {
    while ($row = $r->fetch_assoc()) {
        $labList[] = $row;
    }
}

$typeList = [];
$r = $con->query(
    "SELECT id,type_name
     FROM equipment_types
     WHERE status='Active'
     ORDER BY type_name"
);

if ($r) {
    while ($row = $r->fetch_assoc()) {
        $typeList[] = $row;
    }
}

/* ---------------- No equipment selected ---------------- */
if ($equipment_id <= 0) {
?>
<style>
.maint-wrap{max-width:1200px;margin:auto}
.card{background:#fff;border:1px solid #dbe3ee;border-radius:16px;overflow:hidden}
.btn{display:inline-flex;align-items:center;justify-content:center;padding:9px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;border:0;cursor:pointer}
.green{background:#059669;color:#fff}.green:hover{background:#047857}
.indigo{background:#4f46e5;color:#fff}.indigo:hover{background:#4338ca}
.light{background:#fff;color:#334155;border:1px solid #cbd5e1}
.input{width:100%;height:42px;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:9px;padding:0 12px;font-size:13px}
label{display:block;font-size:11px;font-weight:800;color:#475569;margin-bottom:6px}
.grid{display:grid;grid-template-columns:1fr 1fr 1.3fr auto;gap:14px}
@media(max-width:900px){.grid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.grid{grid-template-columns:1fr}}
</style>

<div class="maint-wrap">
    <div class="mb-5">
        <h1 class="text-2xl font-bold text-slate-900">Service / Maintenance History</h1>
        <p class="text-xs text-slate-500 mt-1">
            Select equipment to view and manage maintenance records.
        </p>
    </div>

    <?php if ($msg !== ''): ?>
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm font-semibold">
            <?=h($msg)?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="p-5 border-b bg-slate-50">
            <h2 class="font-bold text-slate-900">🔎 Find Equipment</h2>
            <p class="text-xs text-slate-500 mt-1">Filter and select an equipment item.</p>
        </div>

        <form method="GET" action="maintenance.php" class="p-5">

            <div class="grid">
                <div>
                    <label>LABORATORY</label>
                    <select name="filter_lab" class="input" onchange="this.form.submit()">
                        <option value="0">All Active / Assigned Labs</option>
                        <?php foreach ($labList as $lab): ?>
                            <option value="<?= (int)$lab['id'] ?>" <?=$filter_lab === (int)$lab['id'] ? 'selected' : ''?>>
                                <?=h($lab['lab_name'])?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>EQUIPMENT TYPE</label>
                    <select name="filter_type" class="input" onchange="this.form.submit()">
                        <option value="0">All Equipment Types</option>
                        <?php foreach ($typeList as $type): ?>
                            <option value="<?= (int)$type['id'] ?>" <?=$filter_type === (int)$type['id'] ? 'selected' : ''?>>
                                <?=h($type['type_name'])?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label>SEARCH EQUIPMENT</label>
                    <input type="text" name="keyword" value="<?=h($keyword)?>"
                           placeholder="Item No / Serial / IB No" class="input">
                </div>

                <div class="flex gap-2 items-end">
                    <button class="btn indigo" type="submit">Search</button>
                    <a href="maintenance.php" class="btn light">Clear</a>
                </div>
            </div>
        </form>

        <form method="GET" action="maintenance.php" class="px-5 pb-5">
            <div class="mt-5 p-4 rounded-xl border bg-slate-50">
                <label>SELECT EQUIPMENT</label>
                <div class="flex gap-2">
                    <select name="equipment_id" class="input" required>
                        <option value="">-- Select Equipment --</option>
                        <?php foreach ($equipmentList as $item): ?>
                            <option value="<?= (int)$item['id'] ?>">
                                <?=h($item['itemno'])?> — <?=h($item['description_model'])?> · <?=h($item['lab_name'])?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button class="btn indigo whitespace-nowrap" type="submit">View History →</button>
                </div>
                <div class="text-xs text-slate-500 mt-2">
                    <?=count($equipmentList)?> permitted equipment item(s)
                </div>
            </div>
        </form>
    </div>
</div>
<?php
    require 'include/footer.php';
    exit;
}

/* ---------------- Selected equipment permission ---------------- */
bdg_require_equipment($equipment_id);

$stmt = $con->prepare(
    "SELECT e.*,l.lab_name,l.lab_code,t.type_name
     FROM equipment e
     INNER JOIN labs l ON l.id=e.lab_id
     INNER JOIN equipment_types t ON t.id=e.equipment_type_id
     WHERE e.id=? LIMIT 1"
);

if (!$stmt) {
    exit('Database error: ' . h($con->error));
}

$stmt->bind_param('i', $equipment_id);
$stmt->execute();
$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    http_response_code(404);
    exit('Equipment not found.');
}

/* ---------------- Edit record ---------------- */
$editRecord = null;

if ($edit_id > 0) {
    $stmt = $con->prepare(
        "SELECT id,maintenance_date,issue_observation,action_taken,
                parts_software,technician,maintenance_cost,status,remarks
         FROM equipment_maintenance
         WHERE id=? AND equipment_id=? LIMIT 1"
    );

    $stmt->bind_param('ii', $edit_id, $equipment_id);
    $stmt->execute();
    $editRecord = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$isEdit = is_array($editRecord);

function maint_val(array|null $record, string $key, string $default=''): string {
    return h($record[$key] ?? $default);
}

/* ---------------- History ---------------- */
$history = [];

$stmt = $con->prepare(
    "SELECT id,maintenance_date,issue_observation,action_taken,
            parts_software,technician,maintenance_cost,status,remarks
     FROM equipment_maintenance
     WHERE equipment_id=?
     ORDER BY maintenance_date DESC,id DESC"
);

$stmt->bind_param('i', $equipment_id);
$stmt->execute();
$r = $stmt->get_result();

while ($row = $r->fetch_assoc()) {
    $history[] = $row;
}

$stmt->close();

$publicUrl = '/equipment/?itemno=' . urlencode($equipment['itemno']);
?>

<style>
.maint-wrap{max-width:1200px;margin:auto}
.maint-btn{display:inline-flex;align-items:center;justify-content:center;padding:9px 14px;border-radius:8px;font-size:12px;font-weight:700;text-decoration:none;border:0;cursor:pointer}
.btn-green{background:#059669;color:#fff}.btn-green:hover{background:#047857}
.btn-indigo{background:#4f46e5;color:#fff}.btn-indigo:hover{background:#4338ca}
.btn-dark{background:#334155;color:#fff}.btn-dark:hover{background:#1e293b}
.btn-red{background:#dc2626;color:#fff}.btn-red:hover{background:#b91c1c}
.btn-light{background:#fff;color:#334155;border:1px solid #cbd5e1}
.maint-input{width:100%;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:8px;padding:9px 11px;font-size:13px;outline:none}
textarea.maint-input{min-height:80px;resize:vertical}
.maint-label{display:block;font-size:11px;font-weight:800;color:#475569;margin-bottom:6px}
.pill{display:inline-block;padding:4px 9px;border-radius:999px;font-size:11px;font-weight:700}
.completed{background:#dcfce7;color:#15803d}.pending{background:#fef3c7;color:#a16207}
.follow{background:#ffedd5;color:#c2410c}.out{background:#fee2e2;color:#b91c1c}
</style>

<div class="maint-wrap">

    <?php if ($msg !== ''): ?>
        <div class="mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl px-4 py-3 text-sm font-semibold">
            <?=h($msg)?>
        </div>
    <?php endif; ?>

    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Service / Maintenance History</h1>
            <p class="text-xs text-slate-500 mt-1">
                <?= $isEdit ? 'Edit maintenance record.' : 'Add and manage maintenance records.' ?>
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="<?=h($publicUrl)?>" target="_blank" class="maint-btn btn-green">
                View Public Equipment
            </a>
            <?php if ($isEdit): ?>
                <a href="maintenance.php?equipment_id=<?=$equipment_id?>" class="maint-btn btn-dark">
                    + Add New
                </a>
            <?php endif; ?>
        </div>
    </div>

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

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden mb-4">
        <div class="px-4 py-3 border-b bg-slate-50">
            <h2 class="text-base font-bold text-slate-900">
                <?=$isEdit ? 'Edit Maintenance Record' : '+ Add Maintenance Record'?>
            </h2>
        </div>

        <form method="POST" action="actions/maintenance_action.php" class="p-4">
            <input type="hidden" name="action" value="<?=$isEdit ? 'update' : 'save'?>">
            <input type="hidden" name="equipment_id" value="<?=$equipment_id?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?=$edit_id?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                <div>
                    <label class="maint-label">Maintenance Date</label>
                    <input type="date" name="maintenance_date"
                           value="<?=maint_val($editRecord,'maintenance_date',date('Y-m-d'))?>"
                           required class="maint-input">
                </div>

                <div>
                    <label class="maint-label">Technician</label>
                    <input type="text" name="technician"
                           value="<?=maint_val($editRecord,'technician')?>"
                           placeholder="Technician / Instructor"
                           class="maint-input">
                </div>

                <div class="md:col-span-2">
                    <label class="maint-label">Issue / Observation</label>
                    <textarea name="issue_observation" class="maint-input"
                              placeholder="Describe the issue or observation..."><?=maint_val($editRecord,'issue_observation')?></textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="maint-label">Action Taken</label>
                    <textarea name="action_taken" class="maint-input"
                              placeholder="Describe the maintenance / repair performed..."><?=maint_val($editRecord,'action_taken')?></textarea>
                </div>

                <div>
                    <label class="maint-label">Parts / Software</label>
                    <input type="text" name="parts_software"
                           value="<?=maint_val($editRecord,'parts_software')?>"
                           placeholder="RAM, SSD, Windows, Driver..."
                           class="maint-input">
                </div>

                <div>
                    <label class="maint-label">Maintenance Cost (LKR)</label>
                    <input type="number" name="maintenance_cost"
                           value="<?=maint_val($editRecord,'maintenance_cost','0.00')?>"
                           min="0" step="0.01" placeholder="0.00"
                           class="maint-input">
                </div>

                <div>
                    <label class="maint-label">Status</label>
                    <?php $fs = $editRecord['status'] ?? 'Completed'; ?>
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
                              placeholder="Additional remarks..."><?=maint_val($editRecord,'remarks')?></textarea>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="submit" class="maint-btn btn-green">
                    <?=$isEdit ? 'Update Maintenance Record' : 'Save Maintenance Record'?>
                </button>

                <?php if ($isEdit): ?>
                    <a href="maintenance.php?equipment_id=<?=$equipment_id?>" class="maint-btn btn-dark">
                        Cancel Edit
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
        <div class="px-4 py-3 border-b bg-slate-50 flex flex-wrap justify-between items-center gap-2">
            <div>
                <h2 class="text-base font-bold text-slate-900">Maintenance History</h2>
                <p class="text-xs text-slate-500">
                    <?=count($history)?> record(s) for <?=h($equipment['itemno'])?>
                </p>
            </div>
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
                        <th class="px-3 py-2 text-left">Maintenance Cost</th>
                        <th class="px-3 py-2 text-left">Status</th>
                        <th class="px-3 py-2 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                <?php foreach($history as $i=>$row): ?>
                    <?php
                    $s = $row['status'] ?? '';
                    $sc = 'pill ';
                    if ($s === 'Completed') $sc .= 'completed';
                    elseif ($s === 'Pending') $sc .= 'pending';
                    elseif ($s === 'Follow-up Required') $sc .= 'follow';
                    elseif ($s === 'Out of Service') $sc .= 'out';
                    ?>
                    <tr class="hover:bg-slate-50">
                        <td class="px-3 py-2 text-slate-400"><?=($i+1)?></td>
                        <td class="px-3 py-2 whitespace-nowrap"><?=h($row['maintenance_date'])?></td>
                        <td class="px-3 py-2 max-w-[220px]">
                            <div class="truncate" title="<?=h($row['issue_observation'])?>">
                                <?=h($row['issue_observation'])?>
                            </div>
                        </td>
                        <td class="px-3 py-2 max-w-[220px]">
                            <div class="truncate" title="<?=h($row['action_taken'])?>">
                                <?=h($row['action_taken'])?>
                            </div>
                        </td>
                        <td class="px-3 py-2"><?=h($row['parts_software'])?></td>
                        <td class="px-3 py-2 whitespace-nowrap"><?=h($row['technician'])?></td>
                        <td class="px-3 py-2 whitespace-nowrap font-semibold">LKR <?=number_format((float)($row['maintenance_cost'] ?? 0), 2)?></td>
                        <td class="px-3 py-2"><span class="<?=$sc?>"><?=h($s)?></span></td>
                        <td class="px-3 py-2 text-center">
                            <div class="flex flex-wrap justify-center gap-1">
                                <a href="maintenance.php?equipment_id=<?=$equipment_id?>&edit_id=<?=(int)$row['id']?>"
                                   class="maint-btn btn-indigo !py-1 !px-3 !text-[11px]">
                                    Edit
                                </a>

                                <form method="POST" action="actions/maintenance_action.php"
                                      onsubmit="return confirm('Delete this maintenance record? This cannot be undone.');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="equipment_id" value="<?=$equipment_id?>">
                                    <input type="hidden" name="id" value="<?=(int)$row['id']?>">
                                    <button type="submit" class="maint-btn btn-red !py-1 !px-3 !text-[11px]">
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
                <div class="text-3xl mb-2">🔧</div>
                <h3 class="font-semibold text-slate-800">No Maintenance Records</h3>
                <p class="text-xs text-slate-500 mt-1">Add the first maintenance record above.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require 'include/footer.php'; ?>
