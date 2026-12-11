<?php
$pageTitle = 'Edit Equipment';

require 'include/header.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    die('Invalid equipment ID.');
}

/*
|--------------------------------------------------------------------------
| Equipment
|--------------------------------------------------------------------------
*/

$stmt = $con->prepare("
    SELECT *
    FROM equipment
    WHERE id = ?
");

$stmt->bind_param('i', $id);
$stmt->execute();

$equipment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$equipment) {
    die('Equipment not found.');
}


/*
|--------------------------------------------------------------------------
| Labs
|--------------------------------------------------------------------------
*/

$labs = $con->query("
    SELECT id, lab_code, lab_name
    FROM labs
    WHERE status = 'Active'
    ORDER BY lab_name
");


/*
|--------------------------------------------------------------------------
| Equipment Types
|--------------------------------------------------------------------------
*/

$types = $con->query("
    SELECT id, type_code, type_name
    FROM equipment_types
    WHERE status = 'Active'
    ORDER BY type_name
");

?>

<div class="max-w-5xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">

        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Edit Equipment
            </h1>

            <p class="text-slate-500">
                Update equipment asset information.
            </p>
        </div>

        <div class="text-sm font-semibold text-slate-600">
            Asset ID:
            <span class="text-indigo-600">
                <?= htmlspecialchars($equipment['itemno']) ?>
            </span>
        </div>

    </div>


    <form
        method="post"
        action="actions/equipment_action.php"
        class="bg-white rounded-xl shadow p-6 space-y-6">

        <!-- IMPORTANT -->
        <input
            type="hidden"
            name="action"
            value="save">

        <input
            type="hidden"
            name="id"
            value="<?= (int)$equipment['id'] ?>">


        <!-- ==========================================================
             BASIC INFORMATION
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Identification
            </h2>

            <div class="grid md:grid-cols-3 gap-4">


                <!-- LAB -->

                <div>

                    <label class="font-semibold">
                        Lab *
                    </label>

                    <select
                        name="lab_id"
                        required
                        class="w-full border rounded-lg p-2 mt-1">

                        <option value="">
                            Select Lab
                        </option>

                        <?php while ($r = $labs->fetch_assoc()): ?>

                            <option
                                value="<?= (int)$r['id'] ?>"
                                <?= (int)$equipment['lab_id'] === (int)$r['id']
                                    ? 'selected'
                                    : '' ?>>

                                <?= htmlspecialchars($r['lab_name']) ?>
                                (<?= htmlspecialchars($r['lab_code']) ?>)

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- EQUIPMENT TYPE -->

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

                        <?php while ($r = $types->fetch_assoc()): ?>

                            <option
                                value="<?= (int)$r['id'] ?>"
                                data-code="<?= htmlspecialchars(strtoupper($r['type_code'])) ?>"
                                data-name="<?= htmlspecialchars(strtoupper($r['type_name'])) ?>"
                                <?= (int)$equipment['equipment_type_id'] === (int)$r['id']
                                    ? 'selected'
                                    : '' ?>>

                                <?= htmlspecialchars($r['type_name']) ?>
                                (<?= htmlspecialchars($r['type_code']) ?>)

                            </option>

                        <?php endwhile; ?>

                    </select>

                </div>


                <!-- EQUIPMENT NUMBER -->

                <div>

                    <label class="font-semibold">
                        Equipment Number
                    </label>

                    <input
                        type="text"
                        value="<?= htmlspecialchars($equipment['itemno']) ?>"
                        readonly
                        class="w-full border rounded-lg p-2 mt-1
                               bg-slate-100 text-slate-600">

                    <p class="text-xs text-slate-500 mt-1">
                        Asset ID is retained during editing.
                    </p>

                </div>


                <!-- QUANTITY -->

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

                    <p class="text-xs text-slate-500 mt-1">
                        Default: 01
                    </p>

                </div>

            </div>

        </div>


        <!-- ==========================================================
             SPECIFICATIONS
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Specifications
            </h2>

            <div class="grid md:grid-cols-2 gap-4">


                <div>

                    <label class="font-semibold">
                        Description / Model *
                    </label>

                    <input
                        name="description_model"
                        required
                        value="<?= htmlspecialchars($equipment['description_model'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>


                <div>

                    <label class="font-semibold">
                        IB No
                    </label>

                    <input
                        name="ib_no"
                        value="<?= htmlspecialchars($equipment['ib_no'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>


                <div>

                    <label class="font-semibold">
                        Serial No
                    </label>

                    <input
                        name="serial_no"
                        value="<?= htmlspecialchars($equipment['serial_no'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>


                <div>

                    <label class="font-semibold">
                        Location
                    </label>

                    <input
                        name="location"
                        value="<?= htmlspecialchars($equipment['location'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>


                <!-- Computer / Smartphone specifications
                     are shown dynamically according to Equipment Type. -->

                <div
                    id="computerSpecifications"
                    class="md:col-span-2 hidden">

                    <div class="border-t pt-5 mt-1">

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
                                    value="<?= htmlspecialchars($equipment['hdd'] ?? '') ?>"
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
                                    value="<?= htmlspecialchars($equipment['ram'] ?? '') ?>"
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
                                    value="<?= htmlspecialchars($equipment['processor'] ?? '') ?>"
                                    placeholder="Intel Core i5 / Snapdragon"
                                    class="w-full border rounded-lg p-2 mt-1">
                            </div>

                        </div>

                    </div>

                </div>


                <div>

                    <label class="font-semibold">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full border rounded-lg p-2 mt-1">

                        <?php
                        $statuses = [
                            'Active',
                            'Under Maintenance',
                            'Damaged',
                            'Disposed',
                            'Missing'
                        ];
                        ?>

                        <?php foreach ($statuses as $status): ?>

                            <option
                                value="<?= htmlspecialchars($status) ?>"
                                <?= ($equipment['status'] ?? 'Active') === $status
                                    ? 'selected'
                                    : '' ?>>

                                <?= htmlspecialchars($status) ?>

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
                        value="<?= htmlspecialchars($equipment['purchase_date'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>


                <div>

                    <label class="font-semibold">
                        Warranty Expiry
                    </label>

                    <input
                        type="date"
                        name="warranty_expiry"
                        value="<?= htmlspecialchars($equipment['warranty_expiry'] ?? '') ?>"
                        class="w-full border rounded-lg p-2 mt-1">

                </div>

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
                class="w-full border rounded-lg p-2 mt-1"><?= htmlspecialchars($equipment['notes'] ?? '') ?></textarea>

        </div>


        <!-- BUTTONS -->

        <div class="flex flex-wrap gap-3 pt-2">

            <button
                type="submit"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white px-5 py-2
                       rounded-lg font-semibold">

                Update Equipment

            </button>


            <a
                href="view_equipment.php?id=<?= (int)$equipment['id'] ?>"
                class="px-5 py-2 rounded-lg
                       bg-indigo-600 hover:bg-indigo-700
                       text-white font-semibold">

                View Equipment

            </a>


            <a
                href="manage_equipment.php"
                class="px-5 py-2 rounded-lg
                       bg-slate-200 hover:bg-slate-300
                       text-slate-800 font-semibold">

                Cancel

            </a>

        </div>

    </form>

</div>



<script>
(function () {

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

        var code = normalise(option.getAttribute('data-code') || '');
        var name = normalise(option.getAttribute('data-name') || '');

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

    function updateSpecifications() {

        var option =
            typeSelect.options[typeSelect.selectedIndex];

        if (isComputerType(option)) {

            specs.classList.remove('hidden');

        } else {

            specs.classList.add('hidden');

            /*
             * Do not submit old computer specifications
             * when the equipment is changed to Printer,
             * Projector, Switch, WAP, etc.
             */
            hdd.value = '';
            ram.value = '';
            processor.value = '';
        }
    }

    typeSelect.addEventListener(
        'change',
        updateSpecifications
    );

    /*
     * Run automatically when Edit page opens.
     * Therefore an existing PC shows its specifications,
     * while Printer/Projector/etc. keeps them hidden.
     */
    updateSpecifications();

})();
</script>

<?php require 'include/footer.php'; ?>