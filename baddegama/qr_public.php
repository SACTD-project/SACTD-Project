<?php
/*
 * PUBLIC QR EQUIPMENT VIEW
 * File: /public_html/exeiupment/index.php
 *
 * IMPORTANT:
 * This version intentionally uses SELECT * FROM equipment first.
 * It avoids a JOIN/qty-column SQL failure that can cause HTTP 500.
 */

require 'include/connection.php';



$itemno = isset($_GET['itemno']) ? trim($_GET['itemno']) : '';

if ($itemno === '') {
    die('Invalid Equipment ID.');
}


/* -------------------------------------------------------------
   1. GET EQUIPMENT
   ------------------------------------------------------------- */

$sql = "SELECT * FROM equipment WHERE itemno = ? LIMIT 1";

$stmt = $con->prepare($sql);

if (!$stmt) {
    die('Database error: Unable to prepare equipment query.');
}

$stmt->bind_param('s', $itemno);

if (!$stmt->execute()) {
    die('Database error: Unable to load equipment.');
}

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die('Equipment not found.');
}

$equipment = $result->fetch_assoc();

$stmt->close();


/* -------------------------------------------------------------
   2. GET EQUIPMENT TYPE
   ------------------------------------------------------------- */

$typeName = '';
$typeCode = '';

$equipmentTypeId = (int)($equipment['equipment_type_id'] ?? 0);

if ($equipmentTypeId > 0) {

    $typeStmt = $con->prepare(
        "SELECT type_name, type_code
         FROM equipment_types
         WHERE id = ?
         LIMIT 1"
    );

    if ($typeStmt) {

        $typeStmt->bind_param('i', $equipmentTypeId);
        $typeStmt->execute();

        $typeResult = $typeStmt->get_result();

        if ($typeResult->num_rows > 0) {

            $type = $typeResult->fetch_assoc();

            $typeName = $type['type_name'] ?? '';
            $typeCode = $type['type_code'] ?? '';
        }

        $typeStmt->close();
    }
}


/* -------------------------------------------------------------
   3. SHOW RAM / PROCESSOR / STORAGE ONLY FOR
      Desktop PC / Laptop / Server / Smartphone
   ------------------------------------------------------------- */

$typeText = strtoupper(
    trim($typeName . ' ' . $typeCode)
);

$showTechnicalSpecs = false;

$allowedTypes = [
    'DESKTOP',
    'DESKTOP PC',
    'PC',
    'LAPTOP',
    'NOTEBOOK',
    'SERVER',
    'SMART PHONE',
    'SMARTPHONE',
    'MOBILE PHONE',
    'MOBILE'
];

foreach ($allowedTypes as $allowedType) {

    if (strpos($typeText, $allowedType) !== false) {

        $showTechnicalSpecs = true;
        break;
    }
}


/* -------------------------------------------------------------
   4. QUANTITY
   -------------------------------------------------------------
   If your equipment table has qty, use it.
   If an older record does not have it, display 01.
   ------------------------------------------------------------- */

$quantity = 1;

if (isset($equipment['qty']) && (int)$equipment['qty'] > 0) {

    $quantity = (int)$equipment['qty'];
}

$quantityDisplay = str_pad(
    (string)$quantity,
    2,
    '0',
    STR_PAD_LEFT
);

/* -------------------------------------------------------------
   5. PUBLIC MAINTENANCE HISTORY
   Show latest 5 records for this equipment.
   ------------------------------------------------------------- */

$maintenanceRows = [];

$maintenanceStmt = $con->prepare(
    "SELECT maintenance_date, issue_observation, action_taken,
            parts_software, technician, maintenance_cost, status
     FROM equipment_maintenance
     WHERE equipment_id = ?
     ORDER BY maintenance_date DESC, id DESC
     LIMIT 5"
);

if ($maintenanceStmt) {

    $equipmentId = (int)($equipment['id'] ?? 0);

    $maintenanceStmt->bind_param('i', $equipmentId);
    $maintenanceStmt->execute();

    $maintenanceResult = $maintenanceStmt->get_result();

    while ($row = $maintenanceResult->fetch_assoc()) {
        $maintenanceRows[] = $row;
    }

    $maintenanceStmt->close();
}



/* Helper for safe output */
function e($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>
<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0">

<title><?= e($equipment['itemno']) ?> - Equipment</title>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

<style>

body {
    background: #f1f5f9 !important;
    color: #172b4d;
}

.equipment-card {
    max-width: 900px;
    margin: auto;
    
}

/* VTA / NVTI Header */

.equipment-header {
    
    background:darkblue;
    color: white;
    padding: 16px 24px;   /* 24px → 16px */
    border-radius: 14px 14px 0 0;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.institute-name {
    font-size: 22px;      /* 28px → 22px */
    font-weight: 700;
    letter-spacing: .2px;
}

.center-name {
    font-size: 18px;      /* 22px → 18px */
    font-weight: 700;
    margin-top: 3px;
}

.header-subtitle {
    font-size: 13px;      /* 15px → 13px */
    margin-top: 4px;
    opacity: .92;
}

.logo-box {
    
    border-radius: 9px;
    padding: 6px 9px;
    min-width: 105px;
}

.vta-logo {
    width: 200px;          /* 125px → 90px */
    height: auto;
}
.header-text {
    flex: 1;
}

.institute-name {
    font-size: 28px;
    font-weight: 700;
    letter-spacing: .3px;
}

.center-name {
    font-size: 22px;
    font-weight: 700;
    margin-top: 4px;
}

.header-subtitle {
    font-size: 15px;
    margin-top: 7px;
    opacity: .92;
}

.maintenance-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    border-top: 1px solid #dbe3ec;
    padding-top: 15px;
    margin-top: 15px;
}

.maintenance-header h4 {
    margin: 0;
    color: #172b4d;
    font-size: 18px;
    font-weight: 700;
}

.maintenance-header small {
    color: #64748b;
}

.maintenance-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn-maintain,
.btn-edit-maintain {
    text-decoration: none;
    padding: 7px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
}

.btn-maintain {
    background: #059669;
    color: white;
}

.btn-maintain:hover {
    background: #047857;
    color: white;
}

.btn-edit-maintain {
    background: #4f46e5;
    color: white;
}

.btn-edit-maintain:hover {
    background: #4338ca;
    color: white;
}
/* Main card */

.card {
    border:1px solid darkblue!important;
    border-radius: 16px !important;
    overflow: hidden;
}

.card-body {
    padding: 32px !important;
}

h3 {
    color: #17365d;
    font-weight: 800;
}


/* Equipment information boxes */

.form-control.bg-light {
    background: #f8fafc !important;
    border: 1px solid #dbe3ec;
    border-radius: 10px;
    min-height: 45px;
    display: flex;
    align-items: center;
    font-weight: 600;
    color: #172b4d;
}


/* Quantity highlight */

.quantity-box {
    background: #ecfdf5 !important;
    border: 2px solid #198754 !important;
    color: #087f5b !important;
}
.equipment-footer {
    margin-top: 35px;
    padding: 24px 20px;
    text-align: center;
    background: #0f2748;
    color: #ffffff;
    border-radius: 0 0 16px 16px;
}

.footer-system {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 12px;
}

.footer-developed {
    font-size: 12px;
    color: #cbd5e1;
    margin-bottom: 4px;
}

.footer-name {
    font-size: 14px;
    font-weight: 700;
}

.footer-name span {
    color: #10b981;
    margin: 0 5px;
}

.footer-center {
    font-size: 13px;
    margin-top: 4px;
    color: #cbd5e1;
}

.footer-copy {
    margin-top: 12px;
    padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,.15);
    font-size: 11px;
    color: #94a3b8;
}

/* Mobile */

@media (max-width: 576px) {

    .equipment-header {
        padding: 18px 16px;
    }

    .header-content {
        gap: 10px;
    }

    .logo-box {
        min-width: 75px;
        padding: 5px;
    }

    .vta-logo {
        width: 65px;
    }

    .institute-name {
        font-size: 17px;
        line-height: 1.2;
    }

    .center-name {
        font-size: 16px;
    }

    .header-subtitle {
        font-size: 11px;
    }
}
@media (max-width: 576px) {

    .maintenance-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .maintenance-actions {
        width: 100%;
    }

    .btn-maintain,
    .btn-edit-maintain {
        flex: 1;
        text-align: center;
    }
}
</style>

</head>

<body>

<div class="container py-2 page-wrap">

<div class="card shadow equipment-card">

<!-- HEADER -->

<div class="equipment-header">

    <div class="header-content">

        <div class="header-text">
            <div class="institute-name">
                NATIONAL VOCATIONAL TRAINING INSTITUTE
            </div>

            <div class="center-name">
                NVTI Baddegama
            </div>

            <div class="header-subtitle">
                Equipment Asset Identification
            </div>
        </div>

        <div class="logo-box">
            <img src="/images/vta-logo-web.png"
                 alt="VTA Logo"
                 class="vta-logo">
        </div>

    </div>

</div>

<div class="card-body p-4">


<!-- TITLE -->

<div class="mb-3">

    <h3 class="section-title mb-1">
        Equipment Information
    </h3>

    <div class="text-muted">
        Public equipment identification
    </div>

</div>


<div class="row g-3">


<!-- ASSET ID -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Asset ID
</div>

<div class="info-value">
<?= e($equipment['itemno']) ?>
</div>

</div>

</div>


<!-- QUANTITY -->

<div class="col-md-6">

<div class="info-box quantity-box">

<div class="info-label">
Quantity
</div>

<div class="quantity-value">
<?= e($quantityDisplay) ?>
</div>

</div>

</div>


<!-- EQUIPMENT TYPE -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Equipment Type
</div>

<div class="info-value">
<?= e($typeName) ?>
</div>

</div>

</div>


<!-- DESCRIPTION -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Description / Model
</div>

<div class="info-value">
<?= e($equipment['description_model']) ?>
</div>

</div>

</div>


<!-- IB NO -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
IB No
</div>

<div class="info-value">
<?= e($equipment['ib_no']) ?>
</div>

</div>

</div>


<!-- SERIAL NO -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Serial No
</div>

<div class="info-value">
<?= e($equipment['serial_no']) ?>
</div>

</div>

</div>


<!-- LOCATION -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Location
</div>

<div class="info-value">
<?= e($equipment['location']) ?>
</div>

</div>

</div>


<!-- STATUS -->

<div class="col-md-6">

<div class="info-box">

<div class="info-label">
Status
</div>

<div class="info-value">
<?= e($equipment['status']) ?>
</div>

</div>

</div>


<?php if ($showTechnicalSpecs): ?>


<!-- TECHNICAL SPECIFICATIONS -->

<div class="col-12 mt-4">

<h5 class="section-title mb-3">
Technical Specifications
</h5>

</div>


<!-- STORAGE -->

<div class="col-md-4">

<div class="info-box">

<div class="info-label">
Storage
</div>

<div class="info-value">
<?= e($equipment['hdd']) ?>
</div>

</div>

</div>


<!-- RAM -->

<div class="col-md-4">

<div class="info-box">

<div class="info-label">
RAM
</div>

<div class="info-value">
<?= e($equipment['ram']) ?>
</div>

</div>

</div>


<!-- PROCESSOR -->

<div class="col-md-4">

<div class="info-box">

<div class="info-label">
Processor
</div>

<div class="info-value">
<?= e($equipment['processor']) ?>
</div>

</div>

</div>


<?php endif; ?>


</div>



<!-- ==========================================================
     MAINTENANCE HISTORY
     ========================================================== -->
<div class="maintenance-header">

    <div>
        <h4>Maintenance History</h4>
        <small>Latest service / maintenance records</small>
    </div>

div>

</div>

<div class="mt-3 pt-3 border-top">

    <div class="d-flex justify-content-between align-items-center mb-2">

        <div>
            <h5 class="section-title mb-0">
                Maintenance History
            </h5>

            <small class="text-muted">
                Latest service / maintenance records
            </small>
        </div>

    </div>

    <?php if (count($maintenanceRows) > 0): ?>

        <div class="d-grid gap-2">

            <?php foreach ($maintenanceRows as $maintenance): ?>

                <div class="maintenance-card">

                    <div class="d-flex justify-content-between
                                align-items-center gap-2 mb-2">

                        <div class="maintenance-date">
                            <?= e($maintenance['maintenance_date']) ?>
                        </div>

                        <div class="maintenance-status">
                            <?= e($maintenance['status']) ?>
                        </div>

                    </div>

                    <?php if (!empty($maintenance['issue_observation'])): ?>

                        <div class="mb-1">
                            <div class="maintenance-label">
                                Issue / Observation
                            </div>

                            <div class="maintenance-text">
                                <?= nl2br(e($maintenance['issue_observation'])) ?>
                            </div>
                        </div>

                    <?php endif; ?>

                    <?php if (!empty($maintenance['action_taken'])): ?>

                        <div class="mb-1">
                            <div class="maintenance-label">
                                Action Taken
                            </div>

                            <div class="maintenance-text">
                                <?= nl2br(e($maintenance['action_taken'])) ?>
                            </div>
                        </div>

                    <?php endif; ?>

                    <div class="row g-2">

                        <?php if (!empty($maintenance['parts_software'])): ?>

                            <div class="col-6">
                                <div class="maintenance-label">
                                    Parts / Software
                                </div>

                                <div class="maintenance-text">
                                    <?= e($maintenance['parts_software']) ?>
                                </div>
                            </div>

                        <?php endif; ?>

                        <?php if (!empty($maintenance['technician'])): ?>

                            <div class="col-6">
                                <div class="maintenance-label">
                                    Technician
                                </div>

                                <div class="maintenance-text">
                                    <?= e($maintenance['technician']) ?>
                                </div>
                            </div>

                        <?php endif; ?>

                        <div class="col-6">
                            <div class="maintenance-label">
                                Maintenance Cost
                            </div>

                            <div class="maintenance-text">
                                LKR <?= e(number_format((float)($maintenance['maintenance_cost'] ?? 0), 2)) ?>
                            </div>
                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="maintenance-card text-center text-muted">
            No maintenance records available.
        </div>

    <?php endif; ?>

</div>

</div>
</footer>

<footer class="equipment-footer">

    <div class="footer-system">
        NVTI Baddegama • Equipment Asset Management System
    </div>

    <div class="footer-developed">
        Developed &amp; Maintained by
    </div>

    <div class="footer-name">
        Ravindra Lakshman
        <span>|</span>
        Senior Instructor – Software Development
    </div>

    <div class="footer-center">
        NVTI Baddegama
    </div>

    <div class="footer-copy">
        © 2026 NVTI Baddegama | Software Developer
    </div>

</footer>


</div>

</div>

</body>

</html>