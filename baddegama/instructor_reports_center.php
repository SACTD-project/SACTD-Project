<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Instructor Reports Center
|--------------------------------------------------------------------------
| Instructor-only reporting hub.
|
| SECURITY RULE:
| instructor_labs is the ONLY source of laboratory/equipment scope.
| instructor_courses grants course visibility only.
|--------------------------------------------------------------------------
*/

$pageTitle = 'Instructor Reports Center';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

if (nvti_is_admin($staff)) {
    header('Location: reports_center.php');
    exit;
}

if (!nvti_is_instructor($staff)) {
    http_response_code(403);
    exit('403 - Instructor access required.');
}

function irc_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function irc_n($value) {
    return number_format((int)$value);
}

$staffId = (string)$staff['staff_id'];

$instructorName = trim(
    ($staff['first_name'] ?? '') . ' ' .
    ($staff['last_name'] ?? '')
);

if ($instructorName === '') {
    $instructorName = $staffId;
}

/*
|--------------------------------------------------------------------------
| 1. Assigned laboratories
|--------------------------------------------------------------------------
*/

$labs = array();
$labIds = array();

$stmt = $con->prepare("
    SELECT DISTINCT
        l.id,
        l.lab_code,
        l.lab_name,
        l.course_no,
        l.location
    FROM labs l
    INNER JOIN instructor_labs il
        ON il.lab_id = l.id
       AND il.staff_id = ?
       AND il.status = 'active'
    WHERE l.status = 'Active'
    ORDER BY l.lab_name ASC
");

if ($stmt) {
    $stmt->bind_param('s', $staffId);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
        $labIds[] = (int)$row['id'];
    }

    $stmt->close();
}

/*
|--------------------------------------------------------------------------
| 2. Assigned courses
|--------------------------------------------------------------------------
*/

$courses = array();

$stmt = $con->prepare("
    SELECT DISTINCT
        c.course_no,
        c.course_name,
        c.nvq_level
    FROM instructor_courses ic
    INNER JOIN course c
        ON c.course_no = ic.course_no
    WHERE ic.staff_id = ?
      AND ic.status = 'active'
    ORDER BY c.course_name ASC
");

if ($stmt) {
    $stmt->bind_param('s', $staffId);
    $stmt->execute();

    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }

    $stmt->close();
}

/*
|--------------------------------------------------------------------------
| 3. Equipment scope
|--------------------------------------------------------------------------
|
| Only equipment belonging to instructor_labs is included.
|--------------------------------------------------------------------------
*/

$equipment = array();

if (!empty($labIds)) {

    $placeholders = implode(',', array_fill(0, count($labIds), '?'));
    $types = str_repeat('i', count($labIds));

    $sql = "
        SELECT
            e.itemno,
            e.description_model,
            e.ib_no,
            e.serial_no,
            e.location,
            e.status,
            e.qty,
            l.lab_name,
            t.type_name
        FROM equipment e
        INNER JOIN labs l
            ON l.id = e.lab_id
        INNER JOIN equipment_types t
            ON t.id = e.equipment_type_id
        WHERE e.lab_id IN ($placeholders)
        ORDER BY l.lab_name ASC, e.itemno ASC
    ";

    $stmt = $con->prepare($sql);

    if ($stmt) {
        $bind = array($types);

        foreach ($labIds as $key => $labId) {
            $bind[] = &$labIds[$key];
        }

        call_user_func_array(array($stmt, 'bind_param'), $bind);

        $stmt->execute();

        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $equipment[] = $row;
        }

        $stmt->close();
    }
}

/*
|--------------------------------------------------------------------------
| 4. Summary
|--------------------------------------------------------------------------
*/

$summary = array(
    'labs' => count($labs),
    'courses' => count($courses),
    'records' => count($equipment),
    'quantity' => 0,
    'active' => 0,
    'maintenance' => 0,
    'damaged' => 0,
    'missing' => 0,
    'disposed' => 0
);

foreach ($equipment as $row) {

    $summary['quantity'] += (int)($row['qty'] ?? 1);

    switch ((string)$row['status']) {
        case 'Active':
            $summary['active']++;
            break;

        case 'Under Maintenance':
            $summary['maintenance']++;
            break;

        case 'Damaged':
            $summary['damaged']++;
            break;

        case 'Missing':
            $summary['missing']++;
            break;

        case 'Disposed':
            $summary['disposed']++;
            break;
    }
}

$report = isset($_GET['report'])
    ? strtolower(trim((string)$_GET['report']))
    : 'summary';

$allowedReports = array(
    'summary',
    'equipment',
    'laboratory',
    'course',
    'maintenance',
    'issues'
);

if (!in_array($report, $allowedReports, true)) {
    $report = 'summary';
}

require 'include/header.php';
?>

<style>
.instructor-reports {
    max-width: 1280px;
    margin: 0 auto;
    padding: 10px 4px 36px;
}

.ir-hero {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 28px 30px;
    margin-bottom: 18px;
    background: linear-gradient(135deg,#0f2748 0%,#173e70 55%,#1e5b8f 100%);
    color: #fff;
    box-shadow: 0 10px 30px rgba(15,39,72,.14);
}

.ir-hero:after {
    content: "";
    position: absolute;
    width: 190px;
    height: 190px;
    right: -60px;
    top: -75px;
    border-radius: 50%;
    background: rgba(255,255,255,.08);
}

.ir-kicker {
    font-size: 10px;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    font-weight: 800;
    opacity: .8;
}

.ir-title {
    margin: 5px 0;
    font-size: 28px;
    font-weight: 900;
}

.ir-subtitle {
    margin: 0;
    max-width: 760px;
    font-size: 12px;
    line-height: 1.55;
    opacity: .9;
}

.ir-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 14px;
}

.ir-meta span {
    padding: 5px 9px;
    border-radius: 999px;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.13);
    font-size: 9px;
}

.ir-scope {
    margin: 12px 0 18px;
    padding: 10px 12px;
    border-left: 4px solid #0f2748;
    border-radius: 7px;
    background: #f8fafc;
    color: #475569;
    font-size: 10px;
}

.ir-grid {
    display: grid;
    grid-template-columns: repeat(3,minmax(0,1fr));
    gap: 14px;
}

.ir-card {
    display: flex;
    flex-direction: column;
    min-height: 190px;
    padding: 20px;
    border: 1px solid #dbe4ee;
    border-radius: 14px;
    background: #fff;
    color: inherit;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(15,39,72,.035);
    transition: transform .18s ease,box-shadow .18s ease,border-color .18s ease;
}

.ir-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 14px 28px rgba(15,39,72,.10);
    border-color: #9fb4ca;
    color: inherit;
}

.ir-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: #eaf2fa;
    margin-bottom: 12px;
    font-size: 22px;
}

.ir-card h3 {
    margin: 0 0 7px;
    color: #0f2748;
    font-size: 16px;
}

.ir-card p {
    margin: 0;
    color: #64748b;
    line-height: 1.55;
    font-size: 10px;
}

.ir-open {
    margin-top: auto;
    padding-top: 13px;
    color: #0f5f9a;
    font-size: 10px;
    font-weight: 900;
}

.ir-section {
    margin-top: 18px;
    border: 1px solid #dbe4ee;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}

.ir-section-head {
    padding: 12px 14px;
    background: #f8fafc;
    border-bottom: 1px solid #dbe4ee;
}

.ir-section-head h2 {
    margin: 0;
    color: #0f2748;
    font-size: 16px;
}

.ir-section-head p {
    margin: 3px 0 0;
    color: #64748b;
    font-size: 9px;
}

.ir-stats {
    display: grid;
    grid-template-columns: repeat(7,1fr);
    gap: 7px;
    padding: 12px;
}

.ir-stat {
    padding: 10px;
    border: 1px solid #dbe4ee;
    border-radius: 8px;
    background: #fff;
}

.ir-stat span {
    display: block;
    color: #64748b;
    font-size: 7px;
    font-weight: 800;
    text-transform: uppercase;
}

.ir-stat strong {
    display: block;
    color: #0f2748;
    font-size: 18px;
    margin-top: 3px;
}

.ir-stat.active strong {color:#047857}
.ir-stat.warning strong {color:#d97706}
.ir-stat.danger strong {color:#dc2626}
.ir-stat.purple strong {color:#7c3aed}

.ir-table-wrap {
    overflow-x: auto;
}

.ir-table {
    width: 100%;
    border-collapse: collapse;
}

.ir-table th {
    background: #0f2748;
    color: #fff;
    padding: 7px 6px;
    font-size: 8px;
    text-align: left;
}

.ir-table td {
    border: 1px solid #dbe4ee;
    padding: 6px;
    font-size: 8px;
    color: #334155;
    vertical-align: top;
}

.ir-table tbody tr:nth-child(even) td {
    background: #f8fafc;
}

.ir-center {
    text-align: center;
}

.ir-back {
    display: inline-block;
    margin-bottom: 12px;
    color: #0f5f9a;
    text-decoration: none;
    font-size: 10px;
    font-weight: 800;
}

.ir-print {
    float: right;
    border: 0;
    border-radius: 7px;
    padding: 8px 13px;
    background: #0f2748;
    color: #fff;
    cursor: pointer;
    font-weight: 800;
}

.ir-empty {
    padding: 18px;
    text-align: center;
    color: #64748b;
    font-size: 10px;
}

@media(max-width:900px) {
    .ir-grid {grid-template-columns: repeat(2,minmax(0,1fr))}
    .ir-stats {grid-template-columns: repeat(4,1fr)}
}

@media(max-width:600px) {
    .instructor-reports {padding: 4px 2px 24px}
    .ir-hero {padding: 22px 18px}
    .ir-title {font-size: 23px}
    .ir-grid {grid-template-columns: 1fr}
    .ir-stats {grid-template-columns: repeat(2,1fr)}
}

@media print {
    .ir-grid,
    .ir-scope,
    .ir-back,
    .ir-print {
        display: none !important;
    }

    .instructor-reports {
        max-width: none;
    }

    .ir-hero {
        box-shadow: none;
    }
}
</style>

<div class="instructor-reports">

    <section class="ir-hero">

        <div class="ir-kicker">
            NVTI Baddegama • Instructor Access
        </div>

        <div class="ir-title">
            👨‍🏫 Instructor Reports Center
        </div>

        <p class="ir-subtitle">
            Personal reporting area for your assigned courses, laboratories
            and equipment. Reports are automatically restricted to your
            authorized laboratory scope.
        </p>

        <div class="ir-meta">
            <span>👤 <?= irc_h($instructorName) ?></span>
            <span>🔐 Instructor Access</span>
            <span>🏢 <?= irc_n($summary['labs']) ?> Assigned Lab<?= $summary['labs'] == 1 ? '' : 's' ?></span>
            <span>📅 <?= irc_h(date('d F Y')) ?></span>
        </div>

    </section>

    <div class="ir-scope">
        <strong>Access Scope:</strong>
        You can view only equipment belonging to laboratories explicitly
        assigned to your instructor account. Course assignment does not grant
        access to another laboratory.
    </div>

    <?php if ($report === 'summary'): ?>

        <div class="ir-stats">

            <div class="ir-stat">
                <span>Courses</span>
                <strong><?= irc_n($summary['courses']) ?></strong>
            </div>

            <div class="ir-stat">
                <span>Laboratories</span>
                <strong><?= irc_n($summary['labs']) ?></strong>
            </div>

            <div class="ir-stat">
                <span>Equipment Records</span>
                <strong><?= irc_n($summary['records']) ?></strong>
            </div>

            <div class="ir-stat">
                <span>Total Quantity</span>
                <strong><?= irc_n($summary['quantity']) ?></strong>
            </div>

            <div class="ir-stat active">
                <span>Active</span>
                <strong><?= irc_n($summary['active']) ?></strong>
            </div>

            <div class="ir-stat warning">
                <span>Maintenance</span>
                <strong><?= irc_n($summary['maintenance']) ?></strong>
            </div>

            <div class="ir-stat danger">
                <span>Damaged / Missing</span>
                <strong><?= irc_n($summary['damaged'] + $summary['missing']) ?></strong>
            </div>

        </div>

    <?php else: ?>

        <a class="ir-back" href="instructor_reports_center.php">
            ← Back to Instructor Reports
        </a>

        <button class="ir-print" onclick="window.print()">
            Print / Save PDF
        </button>

        <section class="ir-section">

            <?php if ($report === 'equipment'): ?>

                <div class="ir-section-head">
                    <h2>📋 My Equipment Register</h2>
                    <p>Equipment assigned to your authorized laboratory scope.</p>
                </div>

                <div class="ir-table-wrap">
                    <table class="ir-table">
                        <thead>
                            <tr>
                                <th>Item No</th>
                                <th>Laboratory</th>
                                <th>Type</th>
                                <th>Description / Model</th>
                                <th>IB No</th>
                                <th>Serial No</th>
                                <th>Location</th>
                                <th>Qty</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if ($equipment): ?>

                            <?php foreach ($equipment as $row): ?>

                                <tr>
                                    <td><?= irc_h($row['itemno']) ?></td>
                                    <td><?= irc_h($row['lab_name']) ?></td>
                                    <td><?= irc_h($row['type_name']) ?></td>
                                    <td><?= irc_h($row['description_model']) ?></td>
                                    <td><?= irc_h($row['ib_no']) ?></td>
                                    <td><?= irc_h($row['serial_no']) ?></td>
                                    <td><?= irc_h($row['location']) ?></td>
                                    <td class="ir-center"><?= irc_n($row['qty'] ?? 1) ?></td>
                                    <td><?= irc_h($row['status']) ?></td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="9" class="ir-empty">
                                    No equipment is currently assigned to your laboratory scope.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            <?php elseif ($report === 'laboratory'): ?>

                <div class="ir-section-head">
                    <h2>🏢 My Laboratory Report</h2>
                    <p>Laboratories explicitly assigned to your instructor account.</p>
                </div>

                <div class="ir-table-wrap">
                    <table class="ir-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Laboratory</th>
                                <th>Lab Code</th>
                                <th>Course No</th>
                                <th>Location</th>
                                <th>Equipment Records</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($labs as $i => $lab): ?>

                            <?php
                            $labCount = 0;

                            foreach ($equipment as $eq) {
                                if ((string)$eq['lab_name'] === (string)$lab['lab_name']) {
                                    $labCount++;
                                }
                            }
                            ?>

                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= irc_h($lab['lab_name']) ?></strong></td>
                                <td><?= irc_h($lab['lab_code']) ?></td>
                                <td><?= irc_h($lab['course_no']) ?></td>
                                <td><?= irc_h($lab['location']) ?></td>
                                <td class="ir-center"><?= irc_n($labCount) ?></td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php elseif ($report === 'course'): ?>

                <div class="ir-section-head">
                    <h2>📚 My Course Report</h2>
                    <p>Courses explicitly assigned to your instructor account.</p>
                </div>

                <div class="ir-table-wrap">
                    <table class="ir-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Course</th>
                                <th>Course No</th>
                                <th>NVQ Level</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($courses as $i => $course): ?>

                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><strong><?= irc_h($course['course_name']) ?></strong></td>
                                <td><?= irc_h($course['course_no']) ?></td>
                                <td><?= irc_h($course['nvq_level']) ?></td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php elseif ($report === 'maintenance'): ?>

                <div class="ir-section-head">
                    <h2>🔧 My Maintenance Report</h2>
                    <p>Maintenance-related equipment within your authorized laboratory scope.</p>
                </div>

                <div class="ir-table-wrap">
                    <table class="ir-table">
                        <thead>
                            <tr>
                                <th>Item No</th>
                                <th>Laboratory</th>
                                <th>Equipment</th>
                                <th>IB No</th>
                                <th>Serial No</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $found = false;

                        foreach ($equipment as $row):
                            if ($row['status'] !== 'Under Maintenance') {
                                continue;
                            }

                            $found = true;
                        ?>

                            <tr>
                                <td><?= irc_h($row['itemno']) ?></td>
                                <td><?= irc_h($row['lab_name']) ?></td>
                                <td><?= irc_h($row['description_model']) ?></td>
                                <td><?= irc_h($row['ib_no']) ?></td>
                                <td><?= irc_h($row['serial_no']) ?></td>
                                <td><?= irc_h($row['location']) ?></td>
                                <td><strong><?= irc_h($row['status']) ?></strong></td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$found): ?>

                            <tr>
                                <td colspan="7" class="ir-empty">
                                    No equipment is currently marked as Under Maintenance in your assigned laboratories.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            <?php elseif ($report === 'issues'): ?>

                <div class="ir-section-head">
                    <h2>⚠️ My Damaged / Missing Report</h2>
                    <p>Damaged, missing and disposed equipment within your authorized laboratory scope.</p>
                </div>

                <div class="ir-table-wrap">
                    <table class="ir-table">
                        <thead>
                            <tr>
                                <th>Item No</th>
                                <th>Laboratory</th>
                                <th>Equipment</th>
                                <th>IB No</th>
                                <th>Serial No</th>
                                <th>Location</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php
                        $found = false;

                        foreach ($equipment as $row):
                            if (!in_array($row['status'], array('Damaged','Missing','Disposed'), true)) {
                                continue;
                            }

                            $found = true;
                        ?>

                            <tr>
                                <td><?= irc_h($row['itemno']) ?></td>
                                <td><?= irc_h($row['lab_name']) ?></td>
                                <td><?= irc_h($row['description_model']) ?></td>
                                <td><?= irc_h($row['ib_no']) ?></td>
                                <td><?= irc_h($row['serial_no']) ?></td>
                                <td><?= irc_h($row['location']) ?></td>
                                <td><strong><?= irc_h($row['status']) ?></strong></td>
                            </tr>

                        <?php endforeach; ?>

                        <?php if (!$found): ?>

                            <tr>
                                <td colspan="7" class="ir-empty">
                                    No damaged, missing or disposed equipment is currently recorded in your assigned laboratories.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </section>

    <?php endif; ?>

    <?php if ($report === 'summary'): ?>

        <div class="ir-grid">

            <a class="ir-card" href="?report=equipment">
                <div class="ir-icon">📋</div>
                <h3>My Equipment Register</h3>
                <p>View equipment records belonging to your assigned laboratory scope.</p>
                <div class="ir-open">Open Report →</div>
            </a>

            <a class="ir-card" href="?report=laboratory">
                <div class="ir-icon">🏢</div>
                <h3>My Laboratory Report</h3>
                <p>View your explicitly assigned laboratories and their equipment position.</p>
                <div class="ir-open">Open Report →</div>
            </a>

            <a class="ir-card" href="?report=course">
                <div class="ir-icon">📚</div>
                <h3>My Course Report</h3>
                <p>View the courses assigned to your instructor account.</p>
                <div class="ir-open">Open Report →</div>
            </a>

            <a class="ir-card" href="?report=maintenance">
                <div class="ir-icon">🔧</div>
                <h3>My Maintenance Report</h3>
                <p>View equipment currently marked Under Maintenance in your labs.</p>
                <div class="ir-open">Open Report →</div>
            </a>

            <a class="ir-card" href="?report=issues">
                <div class="ir-icon">⚠️</div>
                <h3>My Damaged / Missing Report</h3>
                <p>View damaged, missing and disposed equipment within your scope.</p>
                <div class="ir-open">Open Report →</div>
            </a>

            <a class="ir-card" href="?report=summary">
                <div class="ir-icon">📊</div>
                <h3>My Equipment Summary</h3>
                <p>Quick overview of your courses, labs, equipment and current status.</p>
                <div class="ir-open">View Summary →</div>
            </a>

        </div>

    <?php endif; ?>

</div>

<?php
require 'include/footer.php';
?>
