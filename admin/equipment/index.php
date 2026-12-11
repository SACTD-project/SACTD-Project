<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Equipment Dashboard
| File: /admin/equipment/index.php
| Navigation-safe version
|--------------------------------------------------------------------------
*/

$pageTitle = 'Equipment Management';

require 'include/header.php';

/* -------------------------------------------------------------
   DASHBOARD COUNTS
   ------------------------------------------------------------- */

$labCount = 0;
$equipmentCount = 0;
$activeCount = 0;
$maintenanceCount = 0;
$typeCount = 0;

$r = $con->query("SELECT COUNT(*) AS total FROM labs");
if ($r) {
    $row = $r->fetch_assoc();
    $labCount = (int)$row['total'];
}

$r = $con->query("SELECT COUNT(*) AS total FROM equipment");
if ($r) {
    $row = $r->fetch_assoc();
    $equipmentCount = (int)$row['total'];
}

$r = $con->query("SELECT COUNT(*) AS total FROM equipment WHERE status = 'Active'");
if ($r) {
    $row = $r->fetch_assoc();
    $activeCount = (int)$row['total'];
}

$r = $con->query("SELECT COUNT(*) AS total FROM equipment_maintenance");
if ($r) {
    $row = $r->fetch_assoc();
    $maintenanceCount = (int)$row['total'];
}

$r = $con->query("SELECT COUNT(*) AS total FROM equipment_types");
if ($r) {
    $row = $r->fetch_assoc();
    $typeCount = (int)$row['total'];
}
?>

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Equipment Management
            </h1>

            <p class="text-slate-500">
                NVTI Baddegama • All laboratories and assets
            </p>
        </div>

        <a
            href="add_equipment.php"
            class="bg-emerald-600 hover:bg-emerald-700
                   text-white px-5 py-3 rounded-lg
                   font-semibold">
            + Add Equipment
        </a>
    </div>


    <!-- STATISTICS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-sm text-slate-500 uppercase">
                Labs
            </div>

            <div class="text-4xl font-bold text-slate-900 mt-2">
                <?= $labCount ?>
            </div>

            <div class="h-1 bg-blue-600 rounded mt-4"></div>
        </div>


        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-sm text-slate-500 uppercase">
                Equipment
            </div>

            <div class="text-4xl font-bold text-slate-900 mt-2">
                <?= $equipmentCount ?>
            </div>

            <div class="h-1 bg-indigo-600 rounded mt-4"></div>
        </div>


        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-sm text-slate-500 uppercase">
                Active
            </div>

            <div class="text-4xl font-bold text-slate-900 mt-2">
                <?= $activeCount ?>
            </div>

            <div class="h-1 bg-emerald-600 rounded mt-4"></div>
        </div>


        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-sm text-slate-500 uppercase">
                Maintenance Records
            </div>

            <div class="text-4xl font-bold text-slate-900 mt-2">
                <?= $maintenanceCount ?>
            </div>

            <div class="h-1 bg-orange-500 rounded mt-4"></div>
        </div>

    </div>


    <!-- MANAGEMENT CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

        <!-- EQUIPMENT -->
        <a
            href="manage_equipment.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                Manage Equipment
            </h2>

            <p class="text-slate-500 mt-2">
                Add, edit, search, view and generate QR labels.
            </p>
        </a>


        <!-- LABS -->
        <a
            href="labs.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                Manage Labs
            </h2>

            <p class="text-slate-500 mt-2">
                Software Developer, ICT, Hardware & Networking,
                Multimedia and more.
            </p>
        </a>


        <!-- MAINTENANCE -->
        <a
            href="maintenance.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                Maintenance History
            </h2>

            <p class="text-slate-500 mt-2">
                Record service, repairs, parts/software and
                technician details.
            </p>
        </a>


        <!-- TYPES -->
        <a
            href="types.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                Equipment Types
            </h2>

            <p class="text-slate-500 mt-2">
                <?= $typeCount ?> equipment types configured.
            </p>
        </a>


        <!-- ASSET ID -->
        <a
            href="add_equipment.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                Create Asset ID
            </h2>

            <p class="text-slate-500 mt-2">
                Automatically create codes such as
                NVTI-BDG-ICT-PC-01.
            </p>
        </a>


        <!-- QR -->
        <a
            href="manage_equipment.php"
            class="block bg-white rounded-xl shadow
                   p-6 hover:shadow-lg transition">

            <h2 class="text-xl font-bold text-slate-900">
                QR Labels
            </h2>

            <p class="text-slate-500 mt-2">
                Preview, download and print QR stickers.
            </p>
        </a>

    </div>

</div>

<?php require 'include/footer.php'; ?>