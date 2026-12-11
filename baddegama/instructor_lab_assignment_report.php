<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Instructor / Laboratory Assignment Report
|--------------------------------------------------------------------------
| Official administrative report for:
|   Deputy Director / Training Officer
|
| Access: Administrator / authorized management positions
|--------------------------------------------------------------------------
*/

$pageTitle = 'Instructor / Laboratory Assignment Report';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function ilar_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function ilar_num($value) {
    return number_format((int)$value);
}

/*
 * Existing system relationship:
 * Course -> Laboratory -> Instructor/Lab assignment.
 * The same relationship is already used by the Management Summary report.
 */
$rows = [];

$sql = "
    SELECT
        c.course_name,
        c.course_no,
        c.nvq_level,
        l.lab_name,
        l.lab_code,
        COUNT(DISTINCT il.staff_id) AS instructor_count,
        GROUP_CONCAT(
            DISTINCT CONCAT(
                TRIM(CONCAT(COALESCE(s.first_name,''), ' ', COALESCE(s.last_name,''))),
                CASE
                    WHEN s.position IS NOT NULL AND s.position <> ''
                    THEN CONCAT(' — ', s.position)
                    ELSE ''
                END
            )
            ORDER BY s.first_name, s.last_name
            SEPARATOR '<br>'
        ) AS instructor_names
    FROM course c
    LEFT JOIN labs l
        ON l.course_no = c.course_no
       AND l.status='Active'
    LEFT JOIN instructor_labs il
        ON il.lab_id = l.id
       AND il.status='active'
    LEFT JOIN staff s
        ON s.staff_id = il.staff_id
       AND s.status='active'
    GROUP BY
        c.course_no, c.course_name, c.nvq_level,
        l.id, l.lab_name, l.lab_code
    ORDER BY c.course_name ASC, l.lab_name ASC
";

if ($result = $con->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $rows[] = $row;
    }
}

/*
 * Summary totals.
 */
$courseSet = [];
$labSet = [];
$assignmentCount = 0;
$totalInstructorAssignments = 0;

foreach ($rows as $row) {
    $courseSet[$row['course_no']] = true;

    if (!empty($row['lab_code'])) {
        $labSet[$row['lab_code']] = true;
    }

    if (!empty($row['lab_name'])) {
        $assignmentCount++;
    }

    $totalInstructorAssignments += (int)$row['instructor_count'];
}

$summary = [
    'courses' => count($courseSet),
    'labs' => count($labSet),
    'assignments' => $assignmentCount,
    'instructor_assignments' => $totalInstructorAssignments
];

/*
 * Maintenance overview, matching the other official reports.
 */
$maintenanceRows = [];
$maintenanceSql = "
    SELECT em.status, COUNT(*) AS record_count
    FROM equipment_maintenance em
    GROUP BY em.status
    ORDER BY record_count DESC, em.status ASC
";

if ($maintenanceResult = $con->query($maintenanceSql)) {
    while ($row = $maintenanceResult->fetch_assoc()) {
        $maintenanceRows[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>NVTI Baddegama - Instructor / Laboratory Assignment Report</title>

<style>
@page{size:A4 landscape;margin:10mm 9mm 12mm 9mm}

*{box-sizing:border-box}

html,body{margin:0;padding:0}

body{
    font-family:Arial,Helvetica,sans-serif;
    color:#1f2937;
    background:#f3f6f9;
    font-size:9px;
}

.report{
    max-width:1450px;
    margin:18px auto;
    background:#fff;
    padding:22px 24px 18px;
}

.header{
    border-bottom:2px solid #0f2748;
    padding-bottom:8px;
    margin-bottom:8px;
}

.header-row{
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    gap:18px;
}

.kicker{
    color:#0f2748;
    font-size:8px;
    font-weight:900;
    letter-spacing:1.1px;
    text-transform:uppercase;
}

.title{
    color:#0f2748;
    font-size:20px;
    font-weight:900;
    margin:4px 0 2px;
}

.subtitle{
    color:#475569;
    font-size:8px;
    margin:0;
}

.date{
    min-width:125px;
    border:1px solid #cbd5e1;
    background:#f8fafc;
    border-radius:6px;
    padding:7px 10px;
    text-align:center;
}

.date span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}

.date strong{
    display:block;
    color:#0f2748;
    font-size:9px;
    margin-top:3px;
}

.meta{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    border:1px solid #d7dee8;
    background:#f8fafc;
    margin-bottom:8px;
}

.meta div{
    padding:6px 8px;
    border-right:1px solid #d7dee8;
}

.meta div:last-child{border-right:0}

.meta span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}

.meta strong{
    display:block;
    color:#334155;
    font-size:7.5px;
    margin-top:2px;
}

.summary{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:5px;
    margin-bottom:8px;
}

.card{
    border:1px solid #d7dee8;
    border-radius:5px;
    padding:7px;
    background:#fff;
}

.card span{
    display:block;
    color:#64748b;
    font-size:6px;
    text-transform:uppercase;
    font-weight:800;
}

.card strong{
    display:block;
    color:#0f2748;
    font-size:16px;
    margin-top:2px;
}

.card.active strong{color:#047857}

.section{
    border:1px solid #d7dee8;
    margin-bottom:8px;
}

.section-head{
    padding:6px 8px;
    background:#f8fafc;
    border-bottom:1px solid #d7dee8;
}

.section-head h2{
    margin:0;
    color:#0f2748;
    font-size:11px;
    font-weight:900;
}

.section-head p{
    margin:2px 0 0;
    color:#64748b;
    font-size:6.5px;
}

table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

th{
    background:#0f2748;
    color:#fff;
    border:1px solid #0f2748;
    padding:5px 4px;
    font-size:7px;
    text-align:left;
}

td{
    border:1px solid #cbd5e1;
    padding:4px;
    font-size:7px;
    color:#334155;
    vertical-align:top;
}
td strong{color:#0f2748}

tbody tr:nth-child(even) td{background:#f8fafc}

.center{text-align:center}

.note{
    padding:7px 8px;
    color:#334155;
    font-size:7px;
    line-height:1.45;
}

.closing-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:8px;
}

.signatures{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15mm;
    padding:9mm 8px 6mm;
}

.signature{
    border-top:1px solid #334155;
    padding-top:5px;
    min-height:20mm;
    font-size:7px;
    color:#334155;
    line-height:1.45;
}

.footer{
    border-top:1px solid #cbd5e1;
    padding-top:5px;
    display:flex;
    justify-content:space-between;
    color:#64748b;
    font-size:6px;
}

.no-print{
    text-align:center;
    margin:15px;
}

.no-print button{
    background:#0f2748;
    color:#fff;
    border:0;
    padding:10px 18px;
    border-radius:6px;
    font-weight:800;
    cursor:pointer;
}

@media print{
    body{background:#fff}

    .report{
        max-width:none;
        margin:0;
        padding:0;
    }

    .no-print{display:none}

    .header{margin-bottom:6px}
    .meta{margin-bottom:6px}
    .summary{margin-bottom:6px}
    .section{margin-bottom:6px}

    thead{display:table-header-group}

    tr{
        break-inside:avoid;
        page-break-inside:avoid;
    }

    .closing{
        break-inside:avoid;
        page-break-inside:avoid;
    }
}
</style>
</head>

<body>

<div class="report">

    <div class="header">
        <div class="header-row">
            <div>
                <div class="kicker">National Vocational Training Institute – Baddegama</div>
                <div class="title">Instructor / Laboratory Assignment Report</div>
                <p class="subtitle">
                    Official administrative report for Deputy Director / Training Officer
                </p>
            </div>

            <div class="date">
                <span>Report Date</span>
                <strong><?= ilar_h(date('d F Y')) ?></strong>
            </div>
        </div>
    </div>

    <div class="meta">
        <div>
            <span>Document</span>
            <strong>Instructor / Laboratory Assignment Report</strong>
        </div>

        <div>
            <span>Purpose</span>
            <strong>Administrative Review &amp; Assignment Verification</strong>
        </div>

        <div>
            <span>Source</span>
            <strong>Live Course / Laboratory / Instructor Records</strong>
        </div>
    </div>

    <div class="summary">
        <div class="card">
            <span>Courses</span>
            <strong><?= ilar_num($summary['courses']) ?></strong>
        </div>

        <div class="card">
            <span>Laboratories</span>
            <strong><?= ilar_num($summary['labs']) ?></strong>
        </div>

        <div class="card">
            <span>Course / Lab Assignments</span>
            <strong><?= ilar_num($summary['assignments']) ?></strong>
        </div>

        <div class="card active">
            <span>Instructor Assignments</span>
            <strong><?= ilar_num($summary['instructor_assignments']) ?></strong>
        </div>
    </div>

    <section class="section">

        <div class="section-head">
            <h2>1. Instructor / Laboratory Assignment Details</h2>
            <p>Current course, laboratory and assigned instructor structure maintained in the system</p>
        </div>

        <table>

            <thead>
            <tr>
                <th style="width:3.5%">#</th>
                <th style="width:23%">Course</th>
                <th style="width:9%">Course No</th>
                <th style="width:7%">NVQ</th>
                <th style="width:24%">Laboratory</th>
                <th style="width:9%">Lab Code</th>
                <th style="width:22%">Instructor(s) Assigned</th>
                <th style="width:7%">No.</th>
                <th style="width:12%">Assignment Status</th>
            </tr>
            </thead>

            <tbody>

            <?php if ($rows): ?>

                <?php foreach ($rows as $i => $row): ?>

                <tr>
                    <td><?= $i + 1 ?></td>

                    <td>
                        <strong><?= ilar_h($row['course_name']) ?></strong>
                    </td>

                    <td><?= ilar_h($row['course_no']) ?></td>

                    <td><?= ilar_h($row['nvq_level']) ?></td>

                    <td><?= ilar_h($row['lab_name'] ?: '—') ?></td>

                    <td><?= ilar_h($row['lab_code'] ?: '—') ?></td>

                    <td>
                        <?php if (!empty($row['instructor_names'])): ?>
                            <?= $row['instructor_names'] ?>
                        <?php else: ?>
                            <span style="color:#b45309">No Instructor Assigned</span>
                        <?php endif; ?>
                    </td>

                    <td class="center">
                        <?= ilar_num($row['instructor_count']) ?>
                    </td>

                    <td class="center">
                        <?php if (!empty($row['lab_name']) && (int)$row['instructor_count'] > 0): ?>
                            Assigned
                        <?php elseif (!empty($row['lab_name'])): ?>
                            No Instructor Assigned
                        <?php else: ?>
                            No Laboratory Assigned
                        <?php endif; ?>
                    </td>
                </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="center" style="padding:12px">
                        No course / laboratory assignment records found.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </section>

    <div class="closing-grid">

        <section class="section">

            <div class="section-head">
                <h2>2. Assignment Review</h2>
                <p>Administrative observations for course and laboratory assignments</p>
            </div>

            <div class="note">
                This report provides the current relationship between courses, active laboratories
                and instructor assignments maintained in the NVTI Baddegama system.
                Records showing a laboratory without an assigned instructor should be reviewed
                and updated where necessary.
            </div>

        </section>

        <section class="section">

            <div class="section-head">
                <h2>3. Maintenance Overview</h2>
                <p>Recorded maintenance activity by status</p>
            </div>

            <table>

                <thead>
                <tr>
                    <th style="width:10%">#</th>
                    <th>Maintenance Status</th>
                    <th style="width:28%">Records</th>
                </tr>
                </thead>

                <tbody>

                <?php if ($maintenanceRows): ?>

                    <?php foreach ($maintenanceRows as $i => $row): ?>

                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= ilar_h($row['status'] ?: 'Not specified') ?></td>
                        <td class="center"><?= ilar_num($row['record_count']) ?></td>
                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="3" class="center">
                            No maintenance records available.
                        </td>
                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </section>

    </div>

    <section class="section closing">

        <div class="section-head">
            <h2>4. Certification &amp; Administrative Review</h2>
            <p>Official acknowledgement, review and approval</p>
        </div>

        <div class="note">
            The information contained in this report is generated from the current
            Course, Laboratory and Instructor assignment records available in the
            NVTI Baddegama Equipment Management System as at the report date.
        </div>

        <div class="signatures">

            <div class="signature">
                <strong>Prepared by / System Officer</strong><br><br>
                Administration / Authorized Officer<br>
                NVTI Baddegama Equipment Management System
            </div>

            <div class="signature">
                <strong>Reviewed by / Training Officer</strong><br><br>
                Name: ______________________________<br>
                Signature: __________________________
            </div>

            <div class="signature">
                <strong>Recommended / Approved by / Deputy Director</strong><br><br>
                Name: ______________________________<br>
                Signature: __________________________
            </div>

        </div>

    </section>

    <div class="footer">
        <span>NVTI Baddegama • Equipment Management System</span>
        <span>Instructor / Laboratory Assignment Report • Generated <?= ilar_h(date('d F Y, h:i A')) ?></span>
    </div>

</div>

<div class="no-print">
    <button onclick="window.print()">Print / Save as PDF</button>
</div>

<script>
window.onload = function () {
    setTimeout(function () {
        window.print();
    }, 500);
};
</script>

</body>
</html>
<?php
?>
