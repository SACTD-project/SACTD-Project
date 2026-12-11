<?php
$pageTitle = 'Add Equipment';
require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);
$isAdmin = nvti_is_admin($staff);
$isInstructor = nvti_is_instructor($staff);

/* Only Admin, Instructor, or staff assigned to an office/store may add equipment. */
$officeIds = [];
if ($staff && !$isAdmin) {
    $os = $con->prepare(
        "SELECT office_id
         FROM staff_offices
         WHERE staff_id = ?
           AND status = 'active'"
    );
    if ($os) {
        $os->bind_param('s', $staff['staff_id']);
        $os->execute();
        $or = $os->get_result();
        while ($row = $or->fetch_assoc()) {
            $officeIds[] = (int)$row['office_id'];
        }
        $os->close();
    }
}

$isOfficeManager = count($officeIds) > 0;

if (!$isAdmin && !$isInstructor && !$isOfficeManager) {
    http_response_code(403);
    exit('403 - Equipment access is not available.');
}

/* Labs: Admin sees all; Instructor sees only instructor_labs assignments. */
$labs = [];
if ($isAdmin) {
    $r = $con->query(
        "SELECT id, lab_code, lab_name
         FROM labs
         WHERE status = 'Active'
         ORDER BY lab_name"
    );
} else {
    $sid = $staff['staff_id'];
    $s = $con->prepare(
        "SELECT DISTINCT l.id, l.lab_code, l.lab_name
         FROM labs l
         INNER JOIN instructor_labs il
           ON il.lab_id = l.id
          AND il.staff_id = ?
          AND il.status = 'active'
         WHERE l.status = 'Active'
         ORDER BY l.lab_name"
    );
    $s->bind_param('s', $sid);
    $s->execute();
    $r = $s->get_result();
    $s->close();
}
if ($r) {
    while ($x = $r->fetch_assoc()) {
        $labs[] = $x;
    }
}

/* Offices: Admin sees all; other users see only their active staff_offices assignments. */
$offices = [];
if ($isAdmin) {
    $r = $con->query(
        "SELECT id, office_code, office_name, office_type
         FROM offices
         WHERE status = 'Active'
         ORDER BY office_type, office_name"
    );
} else {
    $r = $con->prepare(
        "SELECT o.id, o.office_code, o.office_name, o.office_type
         FROM offices o
         INNER JOIN staff_offices so ON so.office_id = o.id
         WHERE so.staff_id = ?
           AND so.status = 'active'
           AND o.status = 'Active'
         ORDER BY o.office_type, o.office_name"
    );
    $r->bind_param('s', $staff['staff_id']);
    $r->execute();
    $r = $r->get_result();
}
if ($r) {
    while ($x = $r->fetch_assoc()) {
        $offices[] = $x;
    }
}

if (!$labs && !$offices) {
    http_response_code(403);
    exit('403 - No assigned laboratory or office/store is available.');
}

$types = $con->query(
    "SELECT id, type_code, type_name
     FROM equipment_types
     WHERE status = 'Active'
     ORDER BY type_name"
);

/* Next number is maintained separately for Lab and Office/Store scopes. */
$nextNumbers = [];
$nr = $con->query(
    "SELECT lab_id, office_id, equipment_type_id, itemno
     FROM equipment
     WHERE itemno IS NOT NULL
       AND itemno <> ''"
);

if ($nr) {
    while ($row = $nr->fetch_assoc()) {
        $scopeKey = !empty($row['office_id'])
            ? 'office:' . (int)$row['office_id']
            : 'lab:' . (int)$row['lab_id'];

        $key = $scopeKey . ':' . (int)$row['equipment_type_id'];
        $itemNo = trim((string)$row['itemno']);

        if (preg_match('/(\d+)\s*$/', $itemNo, $m)) {
            $seq = (int)$m[1];
            if (!isset($nextNumbers[$key]) || $seq > $nextNumbers[$key]) {
                $nextNumbers[$key] = $seq;
            }
        }
    }
}

foreach ($nextNumbers as $key => $maxNumber) {
    $nextNumbers[$key] = $maxNumber + 1;
}
?>

<?php require 'include/header.php'; ?>

<div class="max-w-5xl mx-auto">
<h1 class="text-3xl font-bold mb-1">Add Equipment</h1>
<p class="text-slate-500 mb-5">
    <?= $isAdmin
        ? 'Add equipment to a laboratory or office/store.'
        : 'Add equipment to your assigned laboratory or office/store.' ?>
</p>

<form method="post" action="actions/equipment.php" class="bg-white rounded-xl card p-6 space-y-5">
<input type="hidden" name="action" value="save">

<div class="grid md:grid-cols-3 gap-4">
    <div>
        <label class="font-semibold">Equipment Scope *</label>
        <select name="scope_type" id="scopeType" required
                class="w-full border rounded-lg p-2.5 mt-1">
            <option value="">Select Scope</option>
            <?php if ($labs): ?><option value="lab">Lab Equipment</option><?php endif; ?>
            <?php if ($offices): ?><option value="office">Office / Store Equipment</option><?php endif; ?>
        </select>
    </div>

    <div id="labField">
        <label class="font-semibold">Lab *</label>
        <select name="lab_id" id="labSelect"
                class="w-full border rounded-lg p-2.5 mt-1">
            <option value="">Select Lab</option>
            <?php foreach ($labs as $x): ?>
                <option value="<?= (int)$x['id'] ?>">
                    <?= h($x['lab_name']) ?> (<?= h($x['lab_code']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div id="officeField" style="display:none">
        <label class="font-semibold">Office / Store *</label>
        <select name="office_id" id="officeSelect"
                class="w-full border rounded-lg p-2.5 mt-1">
            <option value="">Select Office / Store</option>
            <?php foreach ($offices as $x): ?>
                <option value="<?= (int)$x['id'] ?>">
                    <?= h($x['office_name']) ?> (<?= h($x['office_code']) ?> - <?= h($x['office_type']) ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div>
        <label class="font-semibold">Equipment Type *</label>
        <select name="equipment_type_id" id="equipmentType" required
                class="w-full border rounded-lg p-2.5 mt-1">
            <option value="">Select Type</option>
            <?php if ($types): while ($x = $types->fetch_assoc()): ?>
                <option value="<?= (int)$x['id'] ?>"
                        data-name="<?= h(strtolower($x['type_name'])) ?>">
                    <?= h($x['type_name']) ?>
                </option>
            <?php endwhile; endif; ?>
        </select>
    </div>
</div>

<div class="max-w-xs">
    <label class="font-semibold">Equipment Number *</label>
    <input type="number" name="asset_number" id="assetNumber"
           min="1" value="1" readonly
           class="w-full border rounded-lg p-2.5 mt-1 bg-slate-50 font-bold">
    <p id="numberHint" class="text-xs text-slate-500 mt-1">
        Select scope, location and equipment type.
    </p>
</div>

<div class="max-w-xs"><label class="font-semibold">Quantity *</label><input type="number" name="qty" min="1" max="500" value="1" required class="w-full border rounded-lg p-2.5 mt-1"><p class="text-xs text-slate-500 mt-1">Quantity is stored in this inventory record.</p></div>
<div class="grid md:grid-cols-2 gap-4">
<div><label class="font-semibold">Description / Model *</label><input name="description_model" required class="w-full border rounded-lg p-2.5 mt-1"></div>
<div><label class="font-semibold">IB No</label><input name="ib_no" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div><label class="font-semibold">GRO No</label><input name="gro_no" class="w-full border rounded-lg p-2.5 mt-1" placeholder="GRO No"></div>
<div><label class="font-semibold">GIO No</label><input name="gio_no" class="w-full border rounded-lg p-2.5 mt-1" placeholder="GIO No"></div>
<div><label class="font-semibold">Serial No</label><input name="serial_no" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div><label class="font-semibold">Location</label><input name="location" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div id="storageField"><label class="font-semibold">Storage / HDD</label><input name="hdd" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div id="ramField"><label class="font-semibold">RAM</label><input name="ram" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div id="processorField"><label class="font-semibold">Processor</label><input name="processor" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div><label class="font-semibold">Status</label><select name="status" class="w-full border rounded-lg p-2.5 mt-1"><option>Active</option><option>Under Maintenance</option><option>Damaged</option><option>Disposed</option><option>Missing</option></select></div>
<div><label class="font-semibold">Purchase Date</label><input type="date" name="purchase_date" class="w-full border rounded-lg p-2.5 mt-1"></div>
<div><label class="font-semibold">Warranty Expiry</label><input type="date" name="warranty_expiry" class="w-full border rounded-lg p-2.5 mt-1"></div>
</div>
<div><label class="font-semibold">Notes</label><textarea name="notes" rows="3" class="w-full border rounded-lg p-2.5 mt-1"></textarea></div>
<div class="flex gap-2"><button class="bg-emerald-600 text-white px-5 py-2.5 rounded-lg font-bold">Save Equipment</button><a href="equipment.php" class="bg-slate-200 px-5 py-2.5 rounded-lg font-bold">Cancel</a></div>

</form>
</div>

<script>
var nextEquipmentNumbers = <?= json_encode($nextNumbers, JSON_UNESCAPED_SLASHES) ?>;

function updateScopeFields() {
    var scope = document.getElementById('scopeType').value;
    var labField = document.getElementById('labField');
    var officeField = document.getElementById('officeField');
    var lab = document.getElementById('labSelect');
    var office = document.getElementById('officeSelect');

    if (scope === 'office') {
        labField.style.display = 'none';
        officeField.style.display = 'block';
        lab.required = false;
        office.required = true;
        lab.value = '';
    } else if (scope === 'lab') {
        labField.style.display = 'block';
        officeField.style.display = 'none';
        lab.required = true;
        office.required = false;
        office.value = '';
    } else {
        labField.style.display = 'block';
        officeField.style.display = 'none';
        lab.required = false;
        office.required = false;
        lab.value = '';
        office.value = '';
    }

    updateEquipmentNumber();
}

function updateEquipmentNumber() {
    var scope = document.getElementById('scopeType').value;
    var lab = document.getElementById('labSelect').value;
    var office = document.getElementById('officeSelect').value;
    var type = document.getElementById('equipmentType').value;
    var numberInput = document.getElementById('assetNumber');
    var hint = document.getElementById('numberHint');

    if (!scope || !type ||
        (scope === 'lab' && !lab) ||
        (scope === 'office' && !office)) {
        numberInput.value = 1;
        hint.textContent = 'Select scope, location and equipment type.';
        return;
    }

    var key = scope + ':' + (scope === 'lab' ? lab : office) + ':' + type;
    var nextNo = parseInt(nextEquipmentNumbers[key] || 1, 10);

    if (!Number.isFinite(nextNo) || nextNo < 1) {
        nextNo = 1;
    }

    numberInput.value = nextNo;
    hint.textContent = 'Next available number: ' + nextNo + ' (automatic)';
}

function specs() {
    var selected = document.querySelector('#equipmentType option:checked');
    var n = selected ? (selected.dataset.name || '') : '';

    var show = ['desktop pc', 'laptop', 'server', 'smartphone', 'smart phone']
        .some(function (x) {
            return n.includes(x);
        });

    ['storageField', 'ramField', 'processorField'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) {
            el.style.display = show ? 'block' : 'none';
        }
    });
}

document.getElementById('scopeType').addEventListener('change', updateScopeFields);
document.getElementById('labSelect').addEventListener('change', updateEquipmentNumber);
document.getElementById('officeSelect').addEventListener('change', updateEquipmentNumber);

document.getElementById('equipmentType').addEventListener('change', function () {
    updateEquipmentNumber();
    specs();
});

updateScopeFields();
specs();
</script>

<?php require 'include/footer.php'; ?>
