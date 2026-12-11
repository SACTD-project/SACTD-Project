<?php
$pageTitle = 'Edit Equipment';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

$id = (int)($_GET['id'] ?? 0);

if ($id < 1) {
    http_response_code(404);
    exit('Equipment not found.');
}

/*
|--------------------------------------------------------------------------
| Office permission
| staff_offices is the authority for Office / Store equipment.
|--------------------------------------------------------------------------
*/
function bdg_edit_can_access_office($con, $office_id, $staff_id)
{
    $stmt = $con->prepare(
        "SELECT id
         FROM staff_offices
         WHERE staff_id = ?
           AND office_id = ?
           AND status = 'active'
         LIMIT 1"
    );

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('si', $staff_id, $office_id);
    $stmt->execute();

    $allowed = $stmt->get_result()->num_rows > 0;
    $stmt->close();

    return $allowed;
}

/*
|--------------------------------------------------------------------------
| Load equipment
|--------------------------------------------------------------------------
*/
$stmt = $con->prepare(
    "SELECT
        e.*,
        l.lab_name,
        l.lab_code,
        o.office_name,
        o.office_code,
        o.office_type,
        t.type_name,
        t.type_code
     FROM equipment e
     LEFT JOIN labs l ON l.id = e.lab_id
     LEFT JOIN offices o ON o.id = e.office_id
     INNER JOIN equipment_types t ON t.id = e.equipment_type_id
     WHERE e.id = ?
     LIMIT 1"
);

if (!$stmt) {
    http_response_code(500);
    exit('Database error while loading equipment.');
}

$stmt->bind_param('i', $id);
$stmt->execute();

$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    http_response_code(404);
    exit('Equipment not found.');
}

/*
|--------------------------------------------------------------------------
| Permission to edit this equipment
|--------------------------------------------------------------------------
*/
$allowed = false;

if (nvti_is_admin($staff)) {
    $allowed = true;
} elseif (!empty($equipment['lab_id'])) {
    // Existing Instructor Lab permission remains authoritative.
    $allowed = nvti_can_access_lab($con, (int)$equipment['lab_id']);
} elseif (!empty($equipment['office_id'])) {
    $allowed = bdg_edit_can_access_office(
        $con,
        (int)$equipment['office_id'],
        $staff['staff_id']
    );
}

if (!$allowed) {
    http_response_code(403);
    exit('403 - You do not have permission to edit this equipment.');
}

/*
|--------------------------------------------------------------------------
| Assigned laboratories
|--------------------------------------------------------------------------
*/
$labs = [];

if (nvti_is_admin($staff)) {

    $result = $con->query(
        "SELECT id, lab_code, lab_name
         FROM labs
         WHERE status = 'Active'
         ORDER BY lab_name ASC"
    );

} else {

    $result = $con->prepare(
        "SELECT DISTINCT
                l.id,
                l.lab_code,
                l.lab_name
         FROM labs l
         INNER JOIN instructor_labs il
            ON il.lab_id = l.id
           AND il.staff_id = ?
           AND il.status = 'active'
         WHERE l.status = 'Active'
         ORDER BY l.lab_name ASC"
    );

    if ($result) {
        $result->bind_param('s', $staff['staff_id']);
        $result->execute();
        $result = $result->get_result();
    }
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
    }
}

/*
|--------------------------------------------------------------------------
| Assigned offices
|--------------------------------------------------------------------------
*/
$offices = [];

if (nvti_is_admin($staff)) {

    $result = $con->query(
        "SELECT id, office_code, office_name, office_type
         FROM offices
         WHERE status = 'Active'
         ORDER BY office_type ASC, office_name ASC"
    );

} else {

    $result = $con->prepare(
        "SELECT DISTINCT
                o.id,
                o.office_code,
                o.office_name,
                o.office_type
         FROM offices o
         INNER JOIN staff_offices so
            ON so.office_id = o.id
           AND so.staff_id = ?
           AND so.status = 'active'
         WHERE o.status = 'Active'
         ORDER BY o.office_type ASC, o.office_name ASC"
    );

    if ($result) {
        $result->bind_param('s', $staff['staff_id']);
        $result->execute();
        $result = $result->get_result();
    }
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $offices[] = $row;
    }
}

/*
|--------------------------------------------------------------------------
| Equipment Types
|--------------------------------------------------------------------------
*/
$types = $con->query(
    "SELECT id, type_code, type_name
     FROM equipment_types
     WHERE status = 'Active'
     ORDER BY type_name ASC"
);

if (!$types) {
    http_response_code(500);
    exit('Database error while loading equipment types.');
}

$isOffice = !empty($equipment['office_id']);
$currentScope = $isOffice ? 'office' : 'lab';

$currentScopeName = $isOffice
    ? ($equipment['office_name'] ?? '')
    : ($equipment['lab_name'] ?? '');

$currentScopeCode = $isOffice
    ? ($equipment['office_code'] ?? '')
    : ($equipment['lab_code'] ?? '');

function bdg_e($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<?php require 'include/header.php'; ?>

<div class="max-w-5xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Edit Equipment
            </h1>

            <p class="text-slate-500 mt-1">
                Update equipment asset information.
            </p>
        </div>

        <div class="text-sm font-semibold text-slate-600">
            Asset ID:
            <span class="text-indigo-600">
                <?= bdg_e($equipment['itemno']) ?>
            </span>
        </div>

    </div>

    <form
        method="post"
        action="actions/equipment.php"
        class="bg-white rounded-xl shadow p-6 space-y-6">

        <input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)$equipment['id'] ?>">

        <!-- ==========================================================
             SCOPE
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Scope
            </h2>

            <div class="grid md:grid-cols-3 gap-4">

                <div>
                    <label class="font-semibold">
                        Equipment Scope *
                    </label>

                    <select
                        name="scope_type"
                        id="scopeType"
                        required
                        class="w-full border rounded-lg p-2 mt-1">

                        <?php if ($labs): ?>
                            <option
                                value="lab"
                                <?= $currentScope === 'lab' ? 'selected' : '' ?>>
                                Lab Equipment
                            </option>
                        <?php endif; ?>

                        <?php if ($offices): ?>
                            <option
                                value="office"
                                <?= $currentScope === 'office' ? 'selected' : '' ?>>
                                Office / Store Equipment
                            </option>
                        <?php endif; ?>

                    </select>
                </div>

                <div id="labField"
                     class="<?= $currentScope === 'lab' ? '' : 'hidden' ?>">

                    <label class="font-semibold">
                        Laboratory *
                    </label>

                    <select
                        name="lab_id"
                        id="labSelect"
                        class="w-full border rounded-lg p-2 mt-1">

                        <option value="">
                            Select Laboratory
                        </option>

                        <?php foreach ($labs as $lab): ?>

                            <option
                                value="<?= (int)$lab['id'] ?>"
                                <?= (!$isOffice && (int)$equipment['lab_id'] === (int)$lab['id'])
                                    ? 'selected'
                                    : '' ?>>

                                <?= bdg_e($lab['lab_name']) ?>
                                (<?= bdg_e($lab['lab_code']) ?>)

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div id="officeField"
                     class="<?= $currentScope === 'office' ? '' : 'hidden' ?>">

                    <label class="font-semibold">
                        Office / Store *
                    </label>

                    <select
                        name="office_id"
                        id="officeSelect"
                        class="w-full border rounded-lg p-2 mt-1">

                        <option value="">
                            Select Office / Store
                        </option>

                        <?php foreach ($offices as $office): ?>

                            <option
                                value="<?= (int)$office['id'] ?>"
                                <?= ($isOffice && (int)$equipment['office_id'] === (int)$office['id'])
                                    ? 'selected'
                                    : '' ?>>

                                <?= bdg_e($office['office_name']) ?>
                                (<?= bdg_e($office['office_code']) ?> -
                                <?= bdg_e($office['office_type']) ?>)

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div>

                    <label class="font-semibold">
                        Equipment Number
                    </label>

                    <input
                        type="text"
                        value="<?= bdg_e($equipment['itemno']) ?>"
                        readonly
                        class="w-full border rounded-lg p-2 mt-1 bg-slate-100 text-slate-600">

                    <p class="text-xs text-slate-500 mt-1">
                        Asset ID is retained during editing.
                    </p>

                </div>

            </div>

        </div>

        <!-- ==========================================================
             EQUIPMENT IDENTIFICATION
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Identification
            </h2>

            <div class="grid md:grid-cols-3 gap-4">

                <div>

                    <label class="font-semibold">
                        Equipment Type *
                    </label>

                    <select
                        name="equipment_type_id"
                        id="equipmentType"
                        required
                        class="w-full border rounded-lg p-2 mt-1">

                        <option value="">
                            Select Type
                        </option>

                        <?php while ($type = $types->fetch_assoc()): ?>

                            <option
                                value="<?= (int)$type['id'] ?>"
                                data-code="<?= bdg_e(strtoupper($type['type_code'])) ?>"
                                data-name="<?= bdg_e(strtoupper($type['type_name'])) ?>"
                                <?= (int)$equipment['equipment_type_id'] === (int)$type['id']
                                    ? 'selected'
                                    : '' ?>>

                                <?= bdg_e($type['type_name']) ?>
                                (<?= bdg_e($type['type_code']) ?>)

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>

                <div>

                    <label class="font-semibold">
                        Quantity *
                    </label>

                    <input
                        type="number"
                        name="qty"
                        min="1"
                        max="9999"
                        required
                        value="<?= (int)($equipment['qty'] ?? 1) ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>

                <div>

                    <label class="font-semibold">
                        Current Scope
                    </label>

                    <div class="w-full border rounded-lg p-2 mt-1 bg-slate-50">
                        <?= bdg_e($currentScopeName) ?>
                        <?php if ($currentScopeCode): ?>
                            <span class="text-xs text-slate-500">
                                (<?= bdg_e($currentScopeCode) ?>)
                            </span>
                        <?php endif; ?>
                    </div>

                </div>

            </div>

        </div>

        <!-- ==========================================================
             DETAILS
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Details
            </h2>

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="font-semibold">
                        Description / Model *
                    </label>

                    <input
                        name="description_model"
                        required
                        value="<?= bdg_e($equipment['description_model']) ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        IB No
                    </label>

                    <input
                        name="ib_no"
                        value="<?= bdg_e($equipment['ib_no']) ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        GRO No (Goods Receiving Order)
                    </label>

                    <input
                        name="gro_no"
                        value="<?= bdg_e($equipment['gro_no'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        GIO No (Goods Issuing Order)
                    </label>

                    <input
                        name="gio_no"
                        value="<?= bdg_e($equipment['gio_no'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        Serial No
                    </label>

                    <input
                        name="serial_no"
                        value="<?= bdg_e($equipment['serial_no']) ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        Location
                    </label>

                    <input
                        name="location"
                        value="<?= bdg_e($equipment['location']) ?>"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

            </div>

        </div>

        <!-- ==========================================================
             COMPUTER SPECIFICATIONS
             ========================================================== -->

        <div id="computerSpecifications" class="hidden">

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Technical Specifications
            </h2>

            <div class="grid md:grid-cols-3 gap-4">

                <div>
                    <label class="font-semibold">
                        HDD / Storage
                    </label>

                    <input
                        name="hdd"
                        id="hdd"
                        value="<?= bdg_e($equipment['hdd']) ?>"
                        placeholder="256GB SSD / 1TB HDD"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        RAM
                    </label>

                    <input
                        name="ram"
                        id="ram"
                        value="<?= bdg_e($equipment['ram']) ?>"
                        placeholder="8GB / 16GB DDR4"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

                <div>
                    <label class="font-semibold">
                        Processor
                    </label>

                    <input
                        name="processor"
                        id="processor"
                        value="<?= bdg_e($equipment['processor']) ?>"
                        placeholder="Intel Core i5 / Snapdragon"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

            </div>

        </div>

        <!-- ==========================================================
             STATUS / DATES
             ========================================================== -->

        <div class="grid md:grid-cols-3 gap-4">

            <div>

                <label class="font-semibold">
                    Status
                </label>

                <?php
                $statuses = [
                    'Active',
                    'Under Maintenance',
                    'Damaged',
                    'Disposed',
                    'Missing'
                ];
                ?>

                <select
                    name="status"
                    class="w-full border rounded-lg p-2 mt-1">

                    <?php foreach ($statuses as $status): ?>

                        <option
                            value="<?= bdg_e($status) ?>"
                            <?= ($equipment['status'] ?? 'Active') === $status
                                ? 'selected'
                                : '' ?>>

                            <?= bdg_e($status) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div>

                <label class="font-semibold">
                    Purchase Date
                </label>

                <input
                    type="date"
                    name="purchase_date"
                    value="<?= bdg_e($equipment['purchase_date']) ?>"
                    class="w-full border rounded-lg p-2 mt-1">

            </div>

            <div>

                <label class="font-semibold">
                    Warranty Expiry
                </label>

                <input
                    type="date"
                    name="warranty_expiry"
                    value="<?= bdg_e($equipment['warranty_expiry']) ?>"
                    class="w-full border rounded-lg p-2 mt-1">

            </div>

        </div>

        <!-- NOTES -->

        <div>

            <label class="font-semibold">
                Notes
            </label>

            <textarea
                name="notes"
                rows="3"
                class="w-full border rounded-lg p-2 mt-1"><?= bdg_e($equipment['notes']) ?></textarea>

        </div>

        <!-- BUTTONS -->

        <div class="flex flex-wrap gap-3 pt-2">

            <button
                type="submit"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold">
                Update Equipment
            </button>

            <a
                href="view_equipment.php?id=<?= (int)$equipment['id'] ?>"
                class="px-5 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold">
                View Equipment
            </a>

            <a
                href="equipment.php"
                class="px-5 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 font-semibold">
                Cancel
            </a>

        </div>

    </form>

</div>

<script>
(function () {

    var scopeType = document.getElementById('scopeType');
    var labField = document.getElementById('labField');
    var officeField = document.getElementById('officeField');

    var labSelect = document.getElementById('labSelect');
    var officeSelect = document.getElementById('officeSelect');

    var typeSelect = document.getElementById('equipmentType');
    var specs = document.getElementById('computerSpecifications');

    var hdd = document.getElementById('hdd');
    var ram = document.getElementById('ram');
    var processor = document.getElementById('processor');

    var computerTypes = [
        'DESKTOP',
        'DESKTOP PC',
        'PC',
        'SERVER',
        'LAPTOP',
        'NOTEBOOK',
        'SMART PHONE',
        'SMARTPHONE',
        'MOBILE PHONE',
        'MOBILE'
    ];

    function normalise(value) {
        return value
            .toUpperCase()
            .replace(/[_-]/g, ' ')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isComputerType(option) {

        if (!option) {
            return false;
        }

        var code = normalise(
            option.getAttribute('data-code') || ''
        );

        var name = normalise(
            option.getAttribute('data-name') || ''
        );

        for (var i = 0; i < computerTypes.length; i++) {

            var item = computerTypes[i];

            if (
                code === item ||
                name === item ||
                code.indexOf(item) !== -1 ||
                name.indexOf(item) !== -1
            ) {
                return true;
            }
        }

        return false;
    }

    function updateScopeFields() {

        var scope = scopeType.value;

        if (scope === 'office') {

            labField.classList.add('hidden');
            officeField.classList.remove('hidden');

            labSelect.removeAttribute('required');
            officeSelect.setAttribute('required', 'required');

        } else {

            officeField.classList.add('hidden');
            labField.classList.remove('hidden');

            officeSelect.removeAttribute('required');
            labSelect.setAttribute('required', 'required');
        }
    }

    function updateSpecifications() {

        var option =
            typeSelect.options[typeSelect.selectedIndex];

        if (isComputerType(option)) {

            specs.classList.remove('hidden');

        } else {

            specs.classList.add('hidden');

            hdd.value = '';
            ram.value = '';
            processor.value = '';
        }
    }

    scopeType.addEventListener(
        'change',
        updateScopeFields
    );

    typeSelect.addEventListener(
        'change',
        updateSpecifications
    );

    updateScopeFields();

Success!
    updateSpecifications();

})();
</script>

<?php require 'include/footer.php'; ?>
