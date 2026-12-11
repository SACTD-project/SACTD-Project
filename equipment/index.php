<?php
/*
 * PUBLIC QR EQUIPMENT VIEW
 * File: /public_html/exeiupment/index.php
 *
 * IMPORTANT:
 * This version intentionally uses SELECT * FROM equipment first.
 * It avoids a JOIN/qty-column SQL failure that can cause HTTP 500.
 */

require '../include/connection.php';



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
   2. GET LAB / COURSE / INSTRUCTOR
   ------------------------------------------------------------- */

$labName = '';
$labCode = '';
$labLocation = '';
$courseNo = '';
$courseName = '';
$courseLevel = '';
$instructors = [];

$labId = (int)($equipment['lab_id'] ?? 0);

if ($labId > 0) {

    $labStmt = $con->prepare("
        SELECT l.lab_name, l.lab_code, l.location, l.course_no,
               c.course_name, c.nvq_level
        FROM labs l
        LEFT JOIN course c ON c.course_no = l.course_no
        WHERE l.id = ?
        LIMIT 1
    ");

    if ($labStmt) {
        $labStmt->bind_param('i', $labId);
        $labStmt->execute();
        $labResult = $labStmt->get_result();

        if ($labResult->num_rows > 0) {
            $lab = $labResult->fetch_assoc();
            $labName = $lab['lab_name'] ?? '';
            $labCode = $lab['lab_code'] ?? '';
            $labLocation = $lab['location'] ?? '';
            $courseNo = $lab['course_no'] ?? '';
            $courseName = $lab['course_name'] ?? '';
            $courseLevel = $lab['nvq_level'] ?? '';
        }

        $labStmt->close();
    }

    $instructorStmt = $con->prepare("
        SELECT DISTINCT s.staff_id, s.first_name, s.last_name, s.position,
               s.profile_photo
        FROM instructor_labs il
        INNER JOIN staff s ON s.staff_id = il.staff_id
        WHERE il.lab_id = ?
          AND il.status = 'active'
          AND s.status = 'active'
        ORDER BY s.first_name, s.last_name
    ");

    if ($instructorStmt) {
        $instructorStmt->bind_param('i', $labId);
        $instructorStmt->execute();
        $instructorResult = $instructorStmt->get_result();

        while ($row = $instructorResult->fetch_assoc()) {
            $instructors[] = $row;
        }

        $instructorStmt->close();
    }
}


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

.instructor-icon {
    font-size: 20px;
    line-height: 1;
}

.public-instructor-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
}

.public-instructor-photo {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    object-fit: cover;
    object-position: center;
    border: 2px solid #10b981;
    background: #f1f5f9;
    flex: 0 0 42px;
}

.public-instructor-photo-fallback {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #e2e8f0;
    color: #17365d;
    border: 2px solid #10b981;
    font-weight: 700;
    font-size: 13px;
    flex: 0 0 42px;
}
.equipment-footer {
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
    margin: 0 !important;
    padding: 18px 22px 14px;
    text-align: center;
    background: #0f2748;
    color: #ffffff;
    border-radius: 0 0 16px 16px;
    border-top: 1px solid rgba(255,255,255,.08);
    overflow: hidden;
}

.footer-system {
    font-size: 15px;
    line-height: 1.35;
    font-weight: 700;
    margin-bottom: 7px;
}

.footer-developed {
    font-size: 11px;
    line-height: 1.3;
    color: #cbd5e1;
    margin-bottom: 3px;
}

.footer-name {
    font-size: 13px;
    line-height: 1.35;
    font-weight: 700;
}

.footer-name span {
    color: #10b981;
    margin: 0 5px;
}

.footer-center {
    font-size: 11px;
    line-height: 1.3;
    margin-top: 3px;
    color: #cbd5e1;
}

.footer-copy {
    margin: 10px 0 0;
    padding-top: 8px;
    border-top: 1px solid rgba(255,255,255,.15);
    font-size: 9px;
    line-height: 1.3;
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

/* =========================================================
   COMPACT PUBLIC QR VIEW
   Reduce vertical scrolling while keeping all information.
   ========================================================= */

body {
    font-size: 15px;
}

.page-wrap {
    padding-top: 4px !important;
    padding-bottom: 4px !important;
}

.equipment-card {
    max-width: 1180px;
    width: 100%;
}

.equipment-header {
    padding: 14px 24px;
}

.header-content {
    gap: 12px;
}

.institute-name {
    font-size: 26px !important;
    line-height: 1.15;
}

.center-name {
    font-size: 20px !important;
    margin-top: 2px;
}

.header-subtitle {
    font-size: 12px !important;
    margin-top: 2px;
}

.logo-box {
    min-width: 82px;
    padding: 2px 5px;
}

.vta-logo {
    width: 125px !important;
    max-width: 125px;
}

.card-body {
    padding: 18px 28px !important;
}

.card-body > .mb-3 {
    margin-bottom: 8px !important;
}

.card-body .row.g-3 {
    --bs-gutter-x: 1rem;
    --bs-gutter-y: .45rem;
}

.info-box {
    padding: 0 !important;
}

.info-label {
    font-size: 12px !important;
    line-height: 1.15;
    margin-bottom: 2px;
}

.info-value {
    font-size: 14px !important;
    line-height: 1.25;
}

.info-value small {
    font-size: 12px !important;
}

.section-title {
    margin-bottom: 2px !important;
}

.card-body .mt-4 {
    margin-top: 12px !important;
}

.card-body .pt-4 {
    padding-top: 10px !important;
}

.card-body .mt-3 {
    margin-top: 10px !important;
}

.card-body .pt-3 {
    padding-top: 8px !important;
}

.public-instructor-row {
    gap: 8px;
    margin-bottom: 3px;
}

.public-instructor-photo,
.public-instructor-photo-fallback {
    width: 42px;
    height: 42px;
    flex-basis: 42px;
}

.public-instructor-photo-fallback {
    font-size: 13px;
}

.instructor-icon {
    font-size: 16px;
}

.quantity-box {
    min-height: 34px;
}

.quantity-value {
    font-size: 12px !important;
    line-height: 1.1;
}

.maintenance-card {
    padding: 8px 10px !important;
}

.maintenance-header {
    padding-top: 8px;
    margin-top: 8px;
    gap: 8px;
}

.maintenance-header h4 {
    font-size: 15px;
}

.maintenance-header small {
    font-size: 10px;
}

.maintenance-actions {
    gap: 5px;
}

.btn-maintain,
.btn-edit-maintain {
    padding: 5px 8px;
    font-size: 10px;
}

.maintenance-label {
    font-size: 10px !important;
}

.maintenance-text {
    font-size: 11px !important;
    line-height: 1.25;
}

.equipment-footer {
    width: 100%;
    max-width: 100%;
    margin: 0 !important;
    padding: 13px 12px 10px;
    border-radius: 0 0 14px 14px;
}

.footer-system {
    font-size: 13px;
    margin-bottom: 4px;
}

.footer-developed {
    font-size: 9px;
    margin-bottom: 2px;
}

.footer-name {
    font-size: 10px;
}

.footer-name span {
    margin: 0 3px;
}

.footer-center {
    font-size: 9px;
    margin-top: 2px;
}

.footer-copy {
    margin-top: 6px;
    padding-top: 5px;
    font-size: 8px;
}

/* Keep the QR/public page compact on phones too. */
@media (max-width: 576px) {
    .page-wrap {
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    .equipment-header {
        padding: 10px 12px;
    }

    .institute-name {
        font-size: 17px !important;
    }

    .center-name {
        font-size: 14px !important;
    }

    .header-subtitle {
        font-size: 9px !important;
    }

    .vta-logo {
        width: 78px !important;
        max-width: 78px;
    }

    .card-body {
        padding: 12px 12px !important;
    }

    .card-body .row.g-3 {
        --bs-gutter-x: .7rem;
        --bs-gutter-y: .35rem;
    }

    .public-instructor-photo,
    .public-instructor-photo-fallback {
        width: 32px;
        height: 32px;
        flex-basis: 32px;
    }
}


/* Use the wider desktop area efficiently */
@media (min-width: 992px) {
    .equipment-card {
        max-width: 1180px;
    }

    .card-body .row.g-3 {
        --bs-gutter-x: 2.2rem;
    }

    .info-box {
        width: 100%;
    }
}


/* =========================================================
   COMPACT INFORMATION ROWS
   Keep ALL data, but reduce the vertical height of each row.
   ========================================================= */

.info-box {
    margin-bottom: 5px !important;
}

.info-label {
    margin-bottom: 1px !important;
    line-height: 1.05 !important;
}

.info-value {
    line-height: 1.12 !important;
    margin-bottom: 0 !important;
}

.card-body .row.g-3 {
    --bs-gutter-y: .25rem !important;
}

.card-body .row.g-3 > [class*="col-"] {
    padding-top: 2px;
    padding-bottom: 2px;
}

/* Section headings stay readable but take less vertical space */
.section-title {
    margin-top: 7px !important;
    margin-bottom: 2px !important;
}

.section-subtitle {
    margin-bottom: 5px !important;
}

/* Laboratory / Course / Instructor rows */
.public-instructor-row {
    margin-bottom: 2px !important;
    line-height: 1.1;
}

.public-instructor-row .info-value {
    line-height: 1.1 !important;
}

/* Reduce blank space around horizontal separators */
.card-body hr,
.card-body .border-top {
    margin-top: 7px !important;
    margin-bottom: 7px !important;
}

/* Technical specification rows */
.technical-specs .info-box {
    margin-bottom: 3px !important;
}

/* Desktop: use the width without increasing row height */
@media (min-width: 992px) {
    .card-body .row.g-3 {
        --bs-gutter-x: 2.2rem !important;
        --bs-gutter-y: .2rem !important;
    }
}


/* =========================================================
   EQUIPMENT DETAILS — LABEL : VALUE IN ONE HORIZONTAL ROW
   Example:
   Asset ID        : NVTI-BDG-SD-PC-15
   Equipment Type  : Desktop PC
   IB No           : IB-12
   ========================================================= */

.info-box {
    display: grid !important;
    grid-template-columns: 125px minmax(0, 1fr);
    align-items: baseline;
    column-gap: 10px;
    margin-bottom: 3px !important;
    min-height: 20px;
}

.info-label {
    margin: 0 !important;
    line-height: 1.2 !important;
    white-space: nowrap;
}

.info-value,
.quantity-value {
    margin: 0 !important;
    line-height: 1.2 !important;
    min-width: 0;
}

.quantity-box {
    display: grid !important;
    grid-template-columns: 125px minmax(0, 1fr);
    align-items: center;
    min-height: 30px;
}

.quantity-box .quantity-value {
    display: block;
}

.info-value small {
    display: inline !important;
    margin-left: 5px !important;
}

.info-value small::before {
    content: "• ";
}

/* Make the two desktop columns use the available width */
@media (min-width: 768px) {
    .card-body .row.g-3 {
        --bs-gutter-x: 2rem !important;
        --bs-gutter-y: .25rem !important;
    }
}

/* On phones, keep the same compact label:value layout */
@media (max-width: 576px) {
    .info-box,
    .quantity-box {
        grid-template-columns: 105px minmax(0, 1fr);
        column-gap: 7px;
    }

    .info-label {
        font-size: 11px !important;
    }

    .info-value,
    .quantity-value {
        font-size: 13px !important;
    }
}


/* =========================================================
   ENHANCED PUBLIC EQUIPMENT VIEW
   Larger, clearer typography + stronger visual hierarchy
   ========================================================= */

body {
    font-size: 15px !important;
}

.equipment-card {
    border-radius: 14px !important;
    overflow: hidden;
}

.equipment-header {
    padding: 18px 24px !important;
}

.institute-name {
    font-size: 25px !important;
    font-weight: 800 !important;
    line-height: 1.15 !important;
    letter-spacing: .2px;
}

.center-name {
    font-size: 18px !important;
    font-weight: 700 !important;
    margin-top: 3px;
}

.header-subtitle {
    font-size: 12px !important;
    margin-top: 3px;
}

.vta-logo {
    width: 82px !important;
}

.card-body {
    padding: 24px 28px !important;
}

.section-title {
    font-size: 22px !important;
    font-weight: 800 !important;
    line-height: 1.2 !important;
}

.text-muted {
    font-size: 13px !important;
}

.info-box {
    grid-template-columns: 125px minmax(0, 1fr) !important;
    column-gap: 12px !important;
    min-height: 30px !important;
    margin-bottom: 5px !important;
}

.info-label {
    font-size: 14px !important;
    font-weight: 700 !important;
    color: #173b68 !important;
}

.info-label::after {
    content: " :";
}

.info-value,
.quantity-value {
    font-size: 15px !important;
    font-weight: 600 !important;
    color: #172b4d !important;
    line-height: 1.35 !important;
}

.quantity-box {
    min-height: 34px !important;
    border: 1px solid #22b889 !important;
    border-radius: 3px !important;
    padding: 4px 8px !important;
}

.quantity-value {
    color: #078c65 !important;
    font-weight: 800 !important;
}

.border-top {
    border-color: #d4dce8 !important;
}

.mt-4.pt-4.border-top {
    margin-top: 12px !important;
    padding-top: 14px !important;
}

.mb-3 {
    margin-bottom: 10px !important;
}

.row.g-3 {
    --bs-gutter-x: 2.2rem !important;
    --bs-gutter-y: .35rem !important;
}

.info-value small {
    font-size: 12px !important;
    font-weight: 500 !important;
}

.info-value small::before {
    content: " • ";
}

@media (max-width: 767px) {
    .equipment-header {
        padding: 15px 18px !important;
    }

    .institute-name {
        font-size: 21px !important;
    }

    .center-name {
        font-size: 16px !important;
    }

    .card-body {
        padding: 18px !important;
    }

    .section-title {
        font-size: 19px !important;
    }

    .info-box,
    .quantity-box {
        grid-template-columns: 115px minmax(0, 1fr) !important;
        column-gap: 8px !important;
    }

    .info-label {
        font-size: 13px !important;
    }

    .info-value,
    .quantity-value {
        font-size: 14px !important;
    }

    .vta-logo {
        width: 70px !important;
    }
}


/* =========================================================
   FINAL BALANCED PUBLIC QR LAYOUT
   - Keep readable font sizes
   - Reduce unnecessary vertical gaps
   - Use the full width of Laboratory/Course section
   - Keep Instructor photo aligned cleanly
   ========================================================= */

.card-body {
    padding: 22px 28px !important;
}

/* Equipment Information: compact but readable */
.card-body > .row.g-3:first-of-type {
    --bs-gutter-x: 2.4rem !important;
    --bs-gutter-y: .15rem !important;
}

.card-body > .row.g-3:first-of-type .info-box {
    min-height: 31px !important;
    margin-bottom: 2px !important;
}

/* Laboratory & Course section */
.lab-course-section {
    width: 100%;
}

.lab-course-section > .row {
    --bs-gutter-x: 2.8rem !important;
    --bs-gutter-y: .2rem !important;
}

/* Make Lab/Course fields visually balanced */
.lab-course-section .info-box {
    min-height: 31px !important;
    margin-bottom: 3px !important;
}

/* Instructor row: label at left, photo + name immediately after */
.public-instructor-row {
    display: grid !important;
    grid-template-columns: 125px minmax(0, 1fr) !important;
    align-items: center !important;
    column-gap: 12px !important;
    min-height: 52px !important;
    margin-bottom: 2px !important;
}

.public-instructor-row > .info-label {
    align-self: center;
}

.public-instructor-row > .info-value {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
}

.public-instructor-photo,
.public-instructor-photo-fallback {
    width: 42px !important;
    height: 42px !important;
    flex: 0 0 42px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
}

/* Keep instructor name/details together */
.public-instructor-row .info-value .instructor-details {
    line-height: 1.15 !important;
}

/* Laboratory location stays directly below instructor */
.lab-location-row {
    min-height: 31px !important;
    margin-bottom: 0 !important;
}

/* Technical specifications: use three equal information areas */
.technical-specifications .row,
.technical-specs .row {
    --bs-gutter-x: 2.4rem !important;
    --bs-gutter-y: .15rem !important;
}

.technical-specifications .info-box,
.technical-specs .info-box {
    min-height: 30px !important;
    margin-bottom: 2px !important;
}

/* Make section separators subtle */
.card-body hr,
.card-body .border-top {
    border-color: #d7dee8 !important;
}

@media (min-width: 992px) {
    .card-body {
        padding-left: 30px !important;
        padding-right: 30px !important;
    }

    .lab-course-section > .row {
        display: flex !important;
    }
}

@media (max-width: 767px) {
    .card-body {
        padding: 17px !important;
    }

    .public-instructor-row {
        grid-template-columns: 105px minmax(0, 1fr) !important;
        column-gap: 8px !important;
    }

    .public-instructor-photo,
    .public-instructor-photo-fallback {
        width: 38px !important;
        height: 38px !important;
        flex-basis: 38px !important;
    }
}


/* =========================================================
   CREATIVE TWO-PANEL PUBLIC EQUIPMENT LAYOUT
   ========================================================= */

.public-title-block {
    margin-bottom: 12px !important;
}

.public-main-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
    gap: 18px;
    align-items: stretch;
    margin-bottom: 12px;
}

.public-panel {
    border: 1px solid #d7e0ec;
    border-radius: 12px;
    background: #ffffff;
    overflow: hidden;
}

.public-panel-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 14px;
    background: linear-gradient(90deg, #f3f7fc, #ffffff);
    border-bottom: 1px solid #dce4ef;
    color: #12365f;
    font-size: 15px;
    font-weight: 800;
}

.public-panel-icon {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #0b9f72;
    color: #fff;
    font-size: 14px;
}

.equipment-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 22px;
    row-gap: 3px;
    padding: 12px 14px 10px;
}

.equipment-details-grid .info-box {
    min-height: 31px !important;
    margin-bottom: 0 !important;
}

.assignment-content {
    padding: 10px 14px 11px;
}

.assignment-row {
    display: grid;
    grid-template-columns: 125px minmax(0, 1fr);
    align-items: center;
    column-gap: 10px;
    min-height: 38px;
    padding: 4px 0;
    border-bottom: 1px dashed #e1e7ef;
}

.assignment-row:last-child {
    border-bottom: 0;
}

.assignment-row .info-label {
    font-size: 13px !important;
}

.assignment-row .info-value {
    font-size: 14px !important;
}

.assignment-row .info-value small {
    display: inline !important;
    margin-left: 5px !important;
}

.instructor-assignment-row {
    align-items: center;
    min-height: 62px;
}

.instructor-list {
    min-width: 0;
}

.public-instructor-card {
    display: flex;
    align-items: center;
    gap: 10px;
    min-height: 48px;
}

.public-instructor-card .public-instructor-photo,
.public-instructor-card .public-instructor-photo-fallback {
    width: 44px !important;
    height: 44px !important;
    flex: 0 0 44px !important;
    border-radius: 50% !important;
    object-fit: cover !important;
    border: 2px solid #12ad7c;
}

.public-instructor-card .instructor-details {
    min-width: 0;
}

.public-instructor-card .info-value {
    line-height: 1.15 !important;
}

.public-instructor-card .text-muted {
    display: block;
    margin-top: 2px;
    line-height: 1.15;
}

/* Keep the main title prominent without consuming too much height */
.public-title-block .section-title {
    font-size: 23px !important;
}

/* Make technical section start cleanly after the two panels */
.public-main-grid + .col-12 {
    margin-top: 3px !important;
}

@media (max-width: 900px) {
    .public-main-grid {
        grid-template-columns: 1fr;
    }

    .equipment-details-grid {
        column-gap: 16px;
    }
}

@media (max-width: 600px) {
    .equipment-details-grid {
        grid-template-columns: 1fr;
        row-gap: 1px;
        padding: 10px 12px;
    }

    .assignment-content {
        padding: 8px 12px 10px;
    }

    .assignment-row {
        grid-template-columns: 110px minmax(0, 1fr);
        column-gap: 7px;
    }

    .public-panel-title {
        padding: 9px 12px;
    }
}


/* =========================================================
   LOWER INFORMATION AREA
   ========================================================= */

.public-secondary-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
    gap: 18px;
    margin-top: 8px;
    margin-bottom: 12px;
}

.public-secondary-grid .public-panel {
    min-height: 128px;
}

.secondary-details-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 22px;
    row-gap: 2px;
    padding: 10px 14px 8px;
}

.secondary-details-grid .info-box {
    min-height: 31px !important;
    margin-bottom: 0 !important;
}

.quick-info-panel .quantity-box {
    background: #effcf6;
    border: 1px solid #12ad7c;
    border-radius: 5px;
    padding: 5px 9px;
}

.quick-info-panel .quantity-value {
    font-weight: 800 !important;
    color: #009b6b;
}

.quick-info-panel .info-value {
    font-weight: 600;
}

@media (max-width: 900px) {
    .public-secondary-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .secondary-details-grid {
        grid-template-columns: 1fr;
        row-gap: 1px;
        padding: 8px 12px;
    }
}


/* =========================================================
   FINAL MARKED LAYOUT
   Match the user's annotated arrangement:
   - Equipment: Asset ID + IB left / Type + Location right
   - Lab/Course remains a full right panel
   - Technical: Storage + Processor left / RAM right
   - Asset Summary: Quantity + Serial left / Model + Status right
   - Keep all four panels visually balanced
   ========================================================= */

.public-main-grid {
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr) !important;
    align-items: stretch !important;
}

.public-main-grid > .public-panel {
    height: 100% !important;
}

.equipment-details-grid {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    grid-template-rows: auto auto !important;
    align-items: center !important;
    min-height: 185px !important;
}

.equipment-details-grid .info-box {
    min-height: 43px !important;
    display: flex !important;
    align-items: center !important;
}

.equipment-details-grid .info-label {
    min-width: 105px !important;
}

.assignment-panel {
    min-height: 100% !important;
}

.assignment-content {
    min-height: 185px !important;
}

.assignment-row {
    min-height: 43px !important;
}

.instructor-assignment-row {
    min-height: 66px !important;
}

.public-secondary-grid {
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr) !important;
    align-items: stretch !important;
    margin-top: 12px !important;
}

.public-secondary-grid > .public-panel {
    height: 100% !important;
    min-height: 145px !important;
}

.secondary-details-grid {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    align-items: center !important;
    min-height: 94px !important;
}

/* Technical Specifications:
   Storage + Processor on left, RAM on right */
.technical-panel .secondary-details-grid .info-box:nth-child(1) {
    grid-column: 1;
    grid-row: 1;
}

.technical-panel .secondary-details-grid .info-box:nth-child(2) {
    grid-column: 2;
    grid-row: 1;
}

.technical-panel .secondary-details-grid .info-box:nth-child(3) {
    grid-column: 1;
    grid-row: 2;
}

/* Asset Summary:
   Quantity + Serial left, Model + Status right */
.quick-info-panel .secondary-details-grid .info-box:nth-child(1) {
    grid-column: 1;
    grid-row: 1;
}

.quick-info-panel .secondary-details-grid .info-box:nth-child(2) {
    grid-column: 2;
    grid-row: 1;
}

.quick-info-panel .secondary-details-grid .info-box:nth-child(3) {
    grid-column: 1;
    grid-row: 2;
}

.quick-info-panel .secondary-details-grid .info-box:nth-child(4) {
    grid-column: 2;
    grid-row: 2;
}

.quick-info-panel .quantity-box {
    min-height: 34px !important;
}

.quick-info-panel .info-box {
    min-height: 34px !important;
    display: flex !important;
    align-items: center !important;
}

/* Bring Maintenance History directly below the panels */
.public-secondary-grid + .mt-3 {
    margin-top: 8px !important;
    padding-top: 10px !important;
}

@media (max-width: 900px) {
    .equipment-details-grid {
        min-height: auto !important;
    }

    .assignment-content {
        min-height: auto !important;
    }

    .public-secondary-grid {
        grid-template-columns: 1fr !important;
    }

    .public-secondary-grid > .public-panel {
        min-height: auto !important;
    }
}

@media (max-width: 600px) {
    .equipment-details-grid,
    .secondary-details-grid {
        grid-template-columns: 1fr !important;
    }

    .technical-panel .secondary-details-grid .info-box,
    .quick-info-panel .secondary-details-grid .info-box {
        grid-column: 1 !important;
    }

    .technical-panel .secondary-details-grid .info-box:nth-child(1),
    .technical-panel .secondary-details-grid .info-box:nth-child(2),
    .technical-panel .secondary-details-grid .info-box:nth-child(3),
    .quick-info-panel .secondary-details-grid .info-box:nth-child(1),
    .quick-info-panel .secondary-details-grid .info-box:nth-child(2),
    .quick-info-panel .secondary-details-grid .info-box:nth-child(3),
    .quick-info-panel .secondary-details-grid .info-box:nth-child(4) {
        grid-row: auto !important;
    }
}


/* =========================================================
   FINAL FOOTER ALIGNMENT
   Footer belongs to the equipment card, not the page body.
   ========================================================= */

.equipment-card {
    overflow: hidden;
}

.equipment-footer {
    display: block;
    position: relative;
    left: auto;
    right: auto;
    width: 100% !important;
    max-width: none !important;
    margin-left: 0 !important;
    margin-right: 0 !important;
    margin-top: 0 !important;
    box-sizing: border-box !important;
}

@media (min-width: 992px) {
    .equipment-footer {
        padding-left: 24px;
        padding-right: 24px;
    }
}


/* =========================================================
   FINAL DEVICE RESPONSIVE LAYOUT
   Desktop  : >= 992px
   Tablet   : 768px - 991px
   Mobile   : <= 767px
   Small    : <= 480px
   ========================================================= */

/* ---------- BASE: prevent horizontal overflow ---------- */
html,
body {
    width: 100%;
    max-width: 100%;
    overflow-x: hidden !important;
}

*,
*::before,
*::after {
    box-sizing: border-box;
}

.page-wrap {
    width: 100%;
    max-width: 100%;
    margin-left: auto;
    margin-right: auto;
}

.equipment-card {
    width: 100%;
    max-width: 1180px;
    margin-left: auto;
    margin-right: auto;
}

.public-main-grid,
.public-secondary-grid,
.equipment-details-grid,
.secondary-details-grid,
.assignment-row,
.info-box {
    min-width: 0;
}

.info-value,
.quantity-value,
.instructor-details,
.instructor-list {
    min-width: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
}

/* ---------- DESKTOP ---------- */
@media (min-width: 992px) {

    .page-wrap {
        padding-left: 8px !important;
        padding-right: 8px !important;
    }

    .equipment-card {
        max-width: 1180px;
    }

    .equipment-header {
        padding: 18px 24px !important;
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .header-text {
        min-width: 0;
        flex: 1 1 auto;
    }

    .institute-name {
        font-size: 25px !important;
        line-height: 1.15 !important;
    }

    .center-name {
        font-size: 18px !important;
    }

    .header-subtitle {
        font-size: 12px !important;
    }

    .logo-box {
        flex: 0 0 auto;
    }

    .vta-logo {
        width: 82px !important;
        max-width: 82px !important;
    }

    .card-body {
        padding: 22px 30px !important;
    }

    .public-main-grid,
    .public-secondary-grid {
        grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr) !important;
    }

    .equipment-details-grid,
    .secondary-details-grid {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
    }

    .assignment-row {
        grid-template-columns: 125px minmax(0, 1fr) !important;
    }

    .equipment-details-grid .info-label {
        min-width: 105px !important;
    }

    .equipment-details-grid .info-value,
    .assignment-row .info-value,
    .secondary-details-grid .info-value,
    .secondary-details-grid .quantity-value {
        font-size: 15px !important;
    }

    .equipment-footer {
        width: 100% !important;
    }
}


/* ---------- TABLET ---------- */
@media (min-width: 768px) and (max-width: 991px) {

    .page-wrap {
        padding: 6px 8px !important;
    }

    .equipment-card {
        width: 100%;
        max-width: 960px;
        border-radius: 14px !important;
    }

    .equipment-header {
        padding: 16px 20px !important;
    }

    .header-content {
        gap: 16px;
    }

    .header-text {
        min-width: 0;
        flex: 1 1 auto;
    }

    .institute-name {
        font-size: 22px !important;
        line-height: 1.15 !important;
    }

    .center-name {
        font-size: 17px !important;
        margin-top: 3px;
    }

    .header-subtitle {
        font-size: 11px !important;
    }

    .logo-box {
        flex: 0 0 auto;
        min-width: 70px !important;
    }

    .vta-logo {
        width: 78px !important;
        max-width: 78px !important;
    }

    .card-body {
        padding: 18px 20px !important;
    }

    /* Keep two columns on tablets */
    .public-main-grid,
    .public-secondary-grid {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
        gap: 12px !important;
    }

    .equipment-details-grid,
    .secondary-details-grid {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) !important;
        column-gap: 12px !important;
    }

    .public-panel-title {
        padding: 9px 11px !important;
        font-size: 14px !important;
    }

    .public-panel-icon {
        width: 25px !important;
        height: 25px !important;
        font-size: 12px !important;
    }

    .equipment-details-grid {
        padding: 10px 11px 8px !important;
    }

    .equipment-details-grid .info-box {
        min-height: 40px !important;
    }

    .equipment-details-grid .info-label {
        min-width: 78px !important;
        font-size: 12px !important;
    }

    .assignment-content {
        padding: 8px 11px 9px !important;
    }

    .assignment-row {
        grid-template-columns: 90px minmax(0, 1fr) !important;
        column-gap: 7px !important;
        min-height: 39px !important;
    }

    .assignment-row .info-label {
        font-size: 12px !important;
    }

    .assignment-row .info-value {
        font-size: 13px !important;
    }

    .public-instructor-card {
        gap: 7px !important;
    }

    .public-instructor-card .public-instructor-photo,
    .public-instructor-card .public-instructor-photo-fallback {
        width: 38px !important;
        height: 38px !important;
        flex-basis: 38px !important;
    }

    .secondary-details-grid {
        padding: 8px 11px 7px !important;
    }

    .secondary-details-grid .info-box {
        min-height: 36px !important;
    }

    .secondary-details-grid .info-label {
        min-width: 72px !important;
        font-size: 12px !important;
    }

    .secondary-details-grid .info-value,
    .secondary-details-grid .quantity-value {
        font-size: 13px !important;
    }

    .quick-info-panel .quantity-box {
        padding: 4px 7px !important;
    }

    .maintenance-header {
        gap: 10px;
    }

    .maintenance-header h4,
    .section-title {
        font-size: 18px !important;
    }

    .equipment-footer {
        padding: 15px 16px 12px !important;
    }

    .footer-system {
        font-size: 14px !important;
    }

    .footer-name {
        font-size: 12px !important;
    }
}


/* ---------- MOBILE ---------- */
@media (max-width: 767px) {

    body {
        background: #f1f5f9 !important;
        font-size: 14px !important;
    }

    .page-wrap {
        width: 100% !important;
        max-width: 100% !important;
        padding: 4px !important;
        margin: 0 !important;
    }

    .equipment-card {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        border-radius: 12px !important;
    }

    /* Header changes to a flexible two-part layout */
    .equipment-header {
        padding: 13px 14px !important;
    }

    .header-content {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .header-text {
        min-width: 0;
        flex: 1 1 auto;
    }

    .institute-name {
        font-size: 18px !important;
        line-height: 1.15 !important;
        letter-spacing: 0 !important;
        overflow-wrap: anywhere;
    }

    .center-name {
        font-size: 15px !important;
        line-height: 1.2 !important;
        margin-top: 3px !important;
    }

    .header-subtitle {
        font-size: 9px !important;
        line-height: 1.25 !important;
        margin-top: 3px !important;
    }

    .logo-box {
        min-width: 58px !important;
        width: 68px !important;
        padding: 0 !important;
        flex: 0 0 68px;
    }

    .vta-logo {
        display: block;
        width: 68px !important;
        max-width: 68px !important;
        height: auto;
    }

    .card-body {
        padding: 14px !important;
    }

    .public-title-block {
        margin-bottom: 9px !important;
    }

    .public-title-block .section-title {
        font-size: 19px !important;
        line-height: 1.2 !important;
    }

    .public-title-block .text-muted {
        font-size: 11px !important;
    }

    /* One panel per row on phones */
    .public-main-grid,
    .public-secondary-grid {
        display: grid !important;
        grid-template-columns: 1fr !important;
        gap: 10px !important;
        margin-bottom: 10px !important;
    }

    .public-panel {
        width: 100% !important;
        min-width: 0 !important;
        border-radius: 10px !important;
    }

    .public-panel-title {
        padding: 9px 11px !important;
        font-size: 13px !important;
    }

    .public-panel-icon {
        width: 24px !important;
        height: 24px !important;
        font-size: 11px !important;
    }

    /* Equipment details become one column */
    .equipment-details-grid,
    .secondary-details-grid {
        display: grid !important;
        grid-template-columns: 1fr !important;
        column-gap: 0 !important;
        row-gap: 0 !important;
        padding: 8px 11px !important;
        min-height: auto !important;
    }

    .equipment-details-grid .info-box,
    .secondary-details-grid .info-box {
        width: 100% !important;
        min-height: 34px !important;
        margin: 0 !important;
        display: grid !important;
        grid-template-columns: 108px minmax(0, 1fr) !important;
        column-gap: 7px !important;
        align-items: center !important;
    }

    .equipment-details-grid .info-label,
    .secondary-details-grid .info-label {
        min-width: 0 !important;
        width: auto !important;
        white-space: normal !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
    }

    .equipment-details-grid .info-value,
    .secondary-details-grid .info-value,
    .secondary-details-grid .quantity-value {
        min-width: 0 !important;
        font-size: 12px !important;
        line-height: 1.25 !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
    }

    .equipment-details-grid .info-label::after,
    .secondary-details-grid .info-label::after {
        content: " :" !important;
    }

    /* Laboratory / Course section */
    .assignment-content {
        padding: 6px 11px 8px !important;
        min-height: auto !important;
    }

    .assignment-row {
        width: 100% !important;
        grid-template-columns: 108px minmax(0, 1fr) !important;
        column-gap: 7px !important;
        min-height: 38px !important;
        padding: 5px 0 !important;
    }

    .assignment-row .info-label {
        font-size: 11px !important;
        line-height: 1.2 !important;
        white-space: normal !important;
    }

    .assignment-row .info-value {
        min-width: 0 !important;
        font-size: 12px !important;
        line-height: 1.25 !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
    }

    .assignment-row .info-value small {
        font-size: 10px !important;
        margin-left: 3px !important;
    }

    .instructor-assignment-row {
        min-height: 58px !important;
    }

    .public-instructor-card {
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
        min-width: 0 !important;
    }

    .public-instructor-card .public-instructor-photo,
    .public-instructor-card .public-instructor-photo-fallback {
        width: 38px !important;
        height: 38px !important;
        flex: 0 0 38px !important;
    }

    .public-instructor-card .instructor-details {
        min-width: 0 !important;
    }

    .public-instructor-card .instructor-details .info-value {
        font-size: 12px !important;
        line-height: 1.15 !important;
    }

    .public-instructor-card .instructor-details .text-muted {
        font-size: 10px !important;
        line-height: 1.15 !important;
    }

    /* Technical + Asset Summary */
    .public-secondary-grid > .public-panel {
        min-height: auto !important;
        height: auto !important;
    }

    .secondary-details-grid .info-box {
        min-height: 34px !important;
    }

    .quick-info-panel .quantity-box {
        min-height: 32px !important;
        padding: 4px 7px !important;
    }

    /* Undo desktop grid placement on mobile */
    .technical-panel .secondary-details-grid .info-box,
    .quick-info-panel .secondary-details-grid .info-box {
        grid-column: 1 !important;
        grid-row: auto !important;
    }

    /* Maintenance */
    .card-body .mt-3 {
        margin-top: 8px !important;
    }

    .card-body .pt-3 {
        padding-top: 8px !important;
    }

    .maintenance-header {
        display: flex !important;
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 5px !important;
        margin-top: 7px !important;
        padding-top: 8px !important;
    }

    .maintenance-header h4,
    .section-title {
        font-size: 17px !important;
        line-height: 1.2 !important;
    }

    .maintenance-header small {
        font-size: 10px !important;
    }

    .maintenance-actions {
        width: 100% !important;
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 5px !important;
    }

    .btn-maintain,
    .btn-edit-maintain {
        flex: 1 1 auto !important;
        padding: 6px 8px !important;
        font-size: 10px !important;
    }

    .maintenance-card {
        padding: 8px 9px !important;
        overflow-wrap: anywhere;
    }

    .maintenance-label {
        font-size: 10px !important;
    }

    .maintenance-text {
        font-size: 11px !important;
        line-height: 1.3 !important;
    }

    /* Footer stays perfectly inside the card */
    .equipment-footer {
        width: 100% !important;
        max-width: 100% !important;
        padding: 12px 10px 9px !important;
        border-radius: 0 0 12px 12px !important;
    }

    .footer-system {
        font-size: 12px !important;
        line-height: 1.3 !important;
        margin-bottom: 4px !important;
    }

    .footer-developed {
        font-size: 8px !important;
    }

    .footer-name {
        font-size: 9px !important;
        line-height: 1.3 !important;
    }

    .footer-center {
        font-size: 8px !important;
    }

    .footer-copy {
        font-size: 7px !important;
        margin-top: 5px !important;
        padding-top: 5px !important;
    }
}


/* ---------- SMALL MOBILE ---------- */
@media (max-width: 480px) {

    .page-wrap {
        padding: 2px !important;
    }

    .equipment-header {
        padding: 11px 10px !important;
    }

    .header-content {
        gap: 5px !important;
    }

    .institute-name {
        font-size: 15px !important;
    }

    .center-name {
        font-size: 13px !important;
    }

    .header-subtitle {
        font-size: 8px !important;
    }

    .logo-box {
        width: 55px !important;
        min-width: 55px !important;
        flex-basis: 55px !important;
    }

    .vta-logo {
        width: 55px !important;
        max-width: 55px !important;
    }

    .card-body {
        padding: 10px !important;
    }

    .public-title-block .section-title {
        font-size: 17px !important;
    }

    .public-title-block .text-muted {
        font-size: 10px !important;
    }

    .public-panel-title {
        padding: 8px 9px !important;
        font-size: 12px !important;
    }

    .equipment-details-grid,
    .secondary-details-grid {
        padding: 6px 9px !important;
    }

    .equipment-details-grid .info-box,
    .secondary-details-grid .info-box,
    .assignment-row {
        grid-template-columns: 96px minmax(0, 1fr) !important;
        column-gap: 5px !important;
    }

    .equipment-details-grid .info-label,
    .secondary-details-grid .info-label,
    .assignment-row .info-label {
        font-size: 10px !important;
    }

    .equipment-details-grid .info-value,
    .secondary-details-grid .info-value,
    .secondary-details-grid .quantity-value,
    .assignment-row .info-value {
        font-size: 11px !important;
    }

    .assignment-content {
        padding: 4px 9px 6px !important;
    }

    .assignment-row {
        min-height: 34px !important;
        padding: 4px 0 !important;
    }

    .public-instructor-card .public-instructor-photo,
    .public-instructor-card .public-instructor-photo-fallback {
        width: 34px !important;
        height: 34px !important;
        flex-basis: 34px !important;
    }

    .public-instructor-card .instructor-details .info-value {
        font-size: 11px !important;
    }

    .public-instructor-card .instructor-details .text-muted {
        font-size: 9px !important;
    }

    .maintenance-header h4,
    .section-title {
        font-size: 15px !important;
    }

    .equipment-footer {
        padding: 10px 7px 8px !important;
    }

    .footer-system {
        font-size: 10px !important;
    }

    .footer-developed,
    .footer-name {
        font-size: 8px !important;
    }

    .footer-center,
    .footer-copy {
        font-size: 7px !important;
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

<div class="mb-3 public-title-block">

    <h3 class="section-title mb-1">
        Equipment Information
    </h3>

    <div class="text-muted">
        Public equipment identification
    </div>

</div>


<!-- ==========================================================
     MAIN INFORMATION AREA
     LEFT  = Equipment information
     RIGHT = Laboratory / Course / Instructor information
     ========================================================== -->

<div class="public-main-grid">


    <!-- ======================================================
         LEFT: EQUIPMENT INFORMATION
         ====================================================== -->

    <section class="public-panel equipment-panel">

        <div class="public-panel-title">
            <span>Equipment Details</span>
            <span class="public-panel-icon">▣</span>
        </div>

        <div class="equipment-details-grid">


            <!-- ASSET ID -->

            <div class="info-box">

                <div class="info-label">
                    Asset ID
                </div>

                <div class="info-value">
                    <?= e($equipment['itemno']) ?>
                </div>

            </div>


            <!-- EQUIPMENT TYPE -->

            <div class="info-box">

                <div class="info-label">
                    Equipment Type
                </div>

                <div class="info-value">
                    <?= e($typeName) ?>
                </div>

            </div>


            <!-- IB NO -->

            <div class="info-box">

                <div class="info-label">
                    IB No
                </div>

                <div class="info-value">
                    <?= e($equipment['ib_no']) ?>
                </div>

            </div>


            <!-- LOCATION -->

            <div class="info-box">

                <div class="info-label">
                    Location
                </div>

                <div class="info-value">
                    <?= e($equipment['location']) ?>
                </div>

            </div>


        </div>

    </section>


    <!-- ======================================================
         RIGHT: LAB / COURSE / INSTRUCTOR
         ====================================================== -->

    <section class="public-panel assignment-panel">

        <div class="public-panel-title">
            <span>Laboratory &amp; Course</span>
            <span class="public-panel-icon">⌂</span>
        </div>

        <div class="assignment-content">


            <!-- LABORATORY -->

            <div class="assignment-row">

                <div class="info-label">
                    Laboratory
                </div>

                <div class="info-value">

                    <?= e($labName !== '' ? $labName : 'Not assigned') ?>

                    <?php if ($labCode !== ''): ?>

                        <small class="text-muted">
                            <?= e($labCode) ?>
                        </small>

                    <?php endif; ?>

                </div>

            </div>


            <!-- COURSE -->

            <div class="assignment-row">

                <div class="info-label">
                    Course
                </div>

                <div class="info-value">

                    <?php if ($courseName !== ''): ?>

                        <?= e($courseName) ?>

                        <?php if ($courseNo !== ''): ?>

                            <small class="text-muted">

                                <?= e($courseNo) ?>

                                <?php if ($courseLevel !== ''): ?>
                                    • NVQ <?= e($courseLevel) ?>
                                <?php endif; ?>

                            </small>

                        <?php endif; ?>

                    <?php elseif ($courseNo !== ''): ?>

                        <?= e($courseNo) ?>

                    <?php else: ?>

                        Not assigned

                    <?php endif; ?>

                </div>

            </div>


            <!-- INSTRUCTOR -->

            <div class="assignment-row instructor-assignment-row">

                <div class="info-label">
                    Instructor
                </div>

                <div class="instructor-list">

                    <?php if (count($instructors) > 0): ?>

                        <?php foreach ($instructors as $instructor): ?>

                            <?php
                                $instructorName = trim(
                                    ($instructor['first_name'] ?? '') . ' ' .
                                    ($instructor['last_name'] ?? '')
                                );

                                $instructorPhoto = trim(
                                    (string)($instructor['profile_photo'] ?? '')
                                );

                                $instructorInitials = '';
                                $nameParts = preg_split(
                                    '/\s+/',
                                    $instructorName,
                                    -1,
                                    PREG_SPLIT_NO_EMPTY
                                );

                                foreach ($nameParts as $part) {
                                    $instructorInitials .= strtoupper(
                                        substr($part, 0, 1)
                                    );

                                    if (strlen($instructorInitials) >= 2) {
                                        break;
                                    }
                                }

                                if ($instructorInitials === '') {
                                    $instructorInitials = 'IN';
                                }
                            ?>

                            <div class="public-instructor-card">

                                <?php if ($instructorPhoto !== ''): ?>

                                    <img
                                        src="/uploads/profile_photos/<?= e(rawurlencode($instructorPhoto)) ?>"
                                        alt="<?= e($instructorName) ?>"
                                        class="public-instructor-photo"
                                        loading="lazy"
                                    >

                                <?php else: ?>

                                    <div class="public-instructor-photo-fallback">
                                        <?= e($instructorInitials) ?>
                                    </div>

                                <?php endif; ?>


                                <div class="instructor-details">

                                    <div class="info-value">
                                        <?= e($instructorName) ?>
                                    </div>

                                    <?php if (!empty($instructor['position'])): ?>

                                        <small class="text-muted">
                                            <?= e($instructor['position']) ?>
                                        </small>

                                    <?php endif; ?>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="info-value text-muted">
                            No instructor assigned
                        </div>

                    <?php endif; ?>

                </div>

            </div>


            <!-- LABORATORY LOCATION -->

            <?php if ($labLocation !== ''): ?>

                <div class="assignment-row">

                    <div class="info-label">
                        Laboratory Location
                    </div>

                    <div class="info-value">
                        <?= e($labLocation) ?>
                    </div>

                </div>

            <?php endif; ?>


        </div>

    </section>


</div>




<!-- ==========================================================
     LOWER INFORMATION AREA
     Left  = Technical Specifications
     Right = Quantity / Model / Serial / Status
     ========================================================== -->

<div class="public-secondary-grid">

    <section class="public-panel technical-panel">

        <div class="public-panel-title">
            <span>Technical Specifications</span>
            <span class="public-panel-icon">⚙</span>
        </div>

        <div class="secondary-details-grid">

            <?php if ($showTechnicalSpecs): ?>

                <div class="info-box">
                    <div class="info-label">Storage</div>
                    <div class="info-value"><?= e($equipment['hdd']) ?></div>
                </div>

                <div class="info-box">
                    <div class="info-label">RAM</div>
                    <div class="info-value"><?= e($equipment['ram']) ?></div>
                </div>

                <div class="info-box">
                    <div class="info-label">Processor</div>
                    <div class="info-value"><?= e($equipment['processor']) ?></div>
                </div>

            <?php else: ?>

                <div class="info-value text-muted">
                    No technical specifications available.
                </div>

            <?php endif; ?>

        </div>

    </section>


    <section class="public-panel quick-info-panel">

        <div class="public-panel-title">
            <span>Asset Summary</span>
            <span class="public-panel-icon">✓</span>
        </div>

        <div class="secondary-details-grid">

            <div class="info-box quantity-box">
                <div class="info-label">Quantity</div>
                <div class="quantity-value"><?= e($quantityDisplay) ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Description / Model</div>
                <div class="info-value"><?= e($equipment['description_model']) ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Serial No</div>
                <div class="info-value"><?= e($equipment['serial_no']) ?></div>
            </div>

            <div class="info-box">
                <div class="info-label">Status</div>
                <div class="info-value"><?= e($equipment['status']) ?></div>
            </div>

        </div>

    </section>

</div>




</div>



<!-- ==========================================================
     MAINTENANCE HISTORY
     ========================================================== -->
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

</div>

</body>

</html>