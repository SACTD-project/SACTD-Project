<?php
$pageTitle = 'Add Equipment';
require 'include/header.php';

$labs = $con->query("
    SELECT id, lab_code, lab_name
    FROM labs
    WHERE status='Active'
    ORDER BY lab_name
");

$types = $con->query("
    SELECT id, type_code, type_name
    FROM equipment_types
    WHERE status='Active'
    ORDER BY type_name
");
?>

<div class="max-w-5xl mx-auto">

    <div class="mb-5">
        <h1 class="text-3xl font-bold text-slate-900">
            Add Equipment
        </h1>
        <p class="text-slate-500">
            Asset ID will be created automatically.
        </p>
    </div>

    <form
        method="post"
        action="actions/equipment_action.php"
        class="bg-white rounded-xl shadow p-6 space-y-6">

        <input type="hidden" name="action" value="save">

        <!-- ==========================================================
             IDENTIFICATION
             ========================================================== -->

        <div class="grid md:grid-cols-3 gap-4">

            <div>
                <label class="font-semibold">Lab *</label>

                <select
                    name="lab_id"
                    required
                    class="w-full border rounded-lg p-2 mt-1">

                    <option value="">Select Lab</option>

                    <?php while($r = $labs->fetch_assoc()): ?>

                        <option value="<?= (int)$r['id'] ?>">
                            <?= htmlspecialchars($r['lab_name']) ?>
                            (<?= htmlspecialchars($r['lab_code']) ?>)
                        </option>

                    <?php endwhile; ?>

                </select>
            </div>


            <div>
                <label class="font-semibold">
                    Equipment Type *
                </label>

                <select
                    name="equipment_type_id"
                    id="equipmentType"
                    required
                    class="w-full border rounded-lg p-2 mt-1">

                    <option value="">Select Type</option>

                    <?php while($r = $types->fetch_assoc()): ?>

                        <option
                            value="<?= (int)$r['id'] ?>"
                            data-code="<?= htmlspecialchars(strtoupper($r['type_code'])) ?>"
                            data-name="<?= htmlspecialchars(strtoupper($r['type_name'])) ?>">

                            <?= htmlspecialchars($r['type_name']) ?>
                            (<?= htmlspecialchars($r['type_code']) ?>)

                        </option>

                    <?php endwhile; ?>

                </select>

                <p
                    id="specMessage"
                    class="text-xs text-slate-500 mt-1">
                    Select equipment type to show applicable specifications.
                </p>
            </div>


            <div>
                <label class="font-semibold">
                    Equipment Number *
                </label>

                <input
                    type="number"
                    name="asset_number"
                    min="1"
                    max="9999"
                    required
                    value="1"
                    class="w-full border rounded-lg p-2 mt-1">

                <p class="text-xs text-slate-500 mt-1">
                    Example: SD + PC + 01 → NVTI-BDG-SD-PC-01
                </p>
            </div>

        </div>


        <!-- ==========================================================
             QUANTITY
             ========================================================== -->

        <div class="max-w-xs">

            <label class="font-semibold">
                Quantity *
            </label>

            <input
                type="number"
                name="qty"
                min="1"
                max="9999"
                value="1"
                required
                class="w-full border rounded-lg p-2 mt-1">

            <p class="text-xs text-slate-500 mt-1">
                Default: 01
            </p>

        </div>


        <!-- ==========================================================
             COMMON INFORMATION
             These are always displayed.
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Equipment Information
            </h2>

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="font-semibold">
                        Description / Model *
                    </label>

                    <input
                        name="description_model"
                        required
                        class="w-full border rounded-lg p-2 mt-1">
                </div>


                <div>
                    <label class="font-semibold">
                        IB No
                    </label>

                    <input
                        name="ib_no"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>


                <div>
                    <label class="font-semibold">
                        Serial No
                    </label>

                    <input
                        name="serial_no"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>


                <div>
                    <label class="font-semibold">
                        Location
                    </label>

                    <input
                        name="location"
                        placeholder="ICT Lab - PC 01"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>

            </div>

        </div>


        <!-- ==========================================================
             COMPUTER / SMARTPHONE SPECIFICATIONS
             ONLY DISPLAY FOR:
             Desktop PC / Server / Laptop / Smart Phone
             ========================================================== -->

        <div
            id="computerSpecifications"
            class="hidden">

            <div class="border-t pt-5">

                <h2 class="text-lg font-bold text-slate-900 mb-4">
                    Technical Specifications
                </h2>

                <div class="grid md:grid-cols-3 gap-4">

                    <!-- STORAGE -->

                    <div id="storageField">

                        <label class="font-semibold">
                            HDD / Storage
                        </label>

                        <input
                            name="hdd"
                            id="hdd"
                            placeholder="256GB SSD / 1TB HDD"
                            class="w-full border rounded-lg p-2 mt-1">

                    </div>


                    <!-- RAM -->

                    <div id="ramField">

                        <label class="font-semibold">
                            RAM
                        </label>

                        <input
                            name="ram"
                            id="ram"
                            placeholder="8GB / 16GB DDR4"
                            class="w-full border rounded-lg p-2 mt-1">

                    </div>


                    <!-- PROCESSOR -->

                    <div id="processorField">

                        <label class="font-semibold">
                            Processor
                        </label>

                        <input
                            name="processor"
                            id="processor"
                            placeholder="Intel Core i5 / Snapdragon"
                            class="w-full border rounded-lg p-2 mt-1">

                    </div>

                </div>

            </div>

        </div>


        <!-- ==========================================================
             STATUS / DATES
             ========================================================== -->

        <div>

            <h2 class="text-lg font-bold text-slate-900 mb-4">
                Asset Status
            </h2>

            <div class="grid md:grid-cols-2 gap-4">

                <div>
                    <label class="font-semibold">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full border rounded-lg p-2 mt-1">

                        <option>Active</option>
                        <option>Under Maintenance</option>
                        <option>Damaged</option>
                        <option>Disposed</option>
                        <option>Missing</option>

                    </select>
                </div>


                <div>
                    <label class="font-semibold">
                        Purchase Date
                    </label>

                    <input
                        type="date"
                        name="purchase_date"
                        class="w-full border rounded-lg p-2 mt-1">
                </div>


                <div>
                    <label class="font-semibold">
                        Warranty Expiry
                    </label>

                    <input
                        type="date"
                        name="warranty_expiry"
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
                placeholder="Additional information..."
                class="w-full border rounded-lg p-2 mt-1"></textarea>

        </div>


        <!-- BUTTONS -->

        <div class="flex flex-wrap gap-3">

            <button
                type="submit"
                class="bg-emerald-600 hover:bg-emerald-700
                       text-white px-5 py-2 rounded-lg
                       font-semibold">

                Save Equipment

            </button>

            <a
                href="manage_equipment.php"
                class="px-5 py-2 rounded-lg
                       bg-slate-200 hover:bg-slate-300">

                Cancel

            </a>

        </div>

    </form>

</div>


<script>
(function () {

    var typeSelect = document.getElementById('equipmentType');
    var specs = document.getElementById('computerSpecifications');
    var message = document.getElementById('specMessage');

    var hdd = document.getElementById('hdd');
    var ram = document.getElementById('ram');
    var processor = document.getElementById('processor');

    /*
     * These equipment types will show:
     * Storage + RAM + Processor
     *
     * Everything else will hide these technical fields.
     */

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

            message.textContent =
                'Storage, RAM and Processor fields are applicable to this equipment.';

        } else {

            specs.classList.add('hidden');

            /*
             * Clear hidden specification values so old data
             * cannot accidentally be submitted.
             */

            hdd.value = '';
            ram.value = '';
            processor.value = '';

            message.textContent =
                'Technical computer specifications are hidden for this equipment type.';

        }

    }


    typeSelect.addEventListener(
        'change',
        updateSpecifications
    );

    /*
     * Initial state
     */
    updateSpecifications();

})();
</script>


<?php require 'include/footer.php'; ?>