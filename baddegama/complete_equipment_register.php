<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Complete Equipment Register
|--------------------------------------------------------------------------
| Phase 2 - Reports Center
| Access: Administrator only
|
| Source tables:
|   equipment, labs, equipment_types
|--------------------------------------------------------------------------
*/

$pageTitle = 'Complete Equipment Register';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

if (!nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Complete Equipment Register is available to administrators only.');
}

function cer_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function cer_date($value) {
    if (empty($value)) {
        return '—';
    }

    $time = strtotime($value);

    if ($time === false) {
        return cer_h($value);
    }

    return date('d M Y', $time);
}

/*
|--------------------------------------------------------------------------
| Filters
|--------------------------------------------------------------------------
*/
$q = trim($_GET['q'] ?? '');
$labId = (int)($_GET['lab'] ?? 0);
$typeId = (int)($_GET['type'] ?? 0);
$status = trim($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$allowedStatuses = [
    'Active',
    'Under Maintenance',
    'Damaged',
    'Disposed',
    'Missing'
];

if (!in_array($status, $allowedStatuses, true)) {
    $status = '';
}

$perPage = 25;
$printMode = isset($_GET['print']) && $_GET['print'] === '1';

/*
|--------------------------------------------------------------------------
| Filter data
|--------------------------------------------------------------------------
*/
$labs = [];

$result = $con->query("
    SELECT id, lab_code, lab_name
    FROM labs
    ORDER BY lab_name ASC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
    }
}

$types = [];

$result = $con->query("
    SELECT id, type_code, type_name
    FROM equipment_types
    ORDER BY type_name ASC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $types[] = $row;
    }
}

/*
|--------------------------------------------------------------------------
| Dynamic WHERE
|--------------------------------------------------------------------------
*/
$where = [];
$params = [];
$bind = '';

if ($q !== '') {
    $where[] = "(
        e.itemno LIKE ?
        OR e.description_model LIKE ?
        OR e.ib_no LIKE ?
        OR e.serial_no LIKE ?
        OR e.location LIKE ?
        OR e.notes LIKE ?
    )";

    $search = '%' . $q . '%';

    for ($i = 0; $i < 6; $i++) {
        $params[] = $search;
        $bind .= 's';
    }
}

if ($labId > 0) {
    $where[] = "e.lab_id = ?";
    $params[] = $labId;
    $bind .= 'i';
}

if ($typeId > 0) {
    $where[] = "e.equipment_type_id = ?";
    $params[] = $typeId;
    $bind .= 'i';
}

if ($status !== '') {
    $where[] = "e.status = ?";
    $params[] = $status;
    $bind .= 's';
}

$whereSql = $where ? implode(' AND ', $where) : '1=1';

/*
|--------------------------------------------------------------------------
| Total records / quantity
|--------------------------------------------------------------------------
*/
$countSql = "
    SELECT
        COUNT(*) AS total_records,
        COALESCE(SUM(GREATEST(qty, 1)), 0) AS total_quantity
    FROM equipment e
    WHERE $whereSql
";

$stmt = $con->prepare($countSql);

$totalRecords = 0;
$totalQuantity = 0;

if ($stmt) {
    if ($bind !== '') {
        $stmt->bind_param($bind, ...$params);
    }

    $stmt->execute();

    $row = $stmt->get_result()->fetch_assoc();

    $totalRecords = (int)($row['total_records'] ?? 0);
    $totalQuantity = (int)($row['total_quantity'] ?? 0);

    $stmt->close();
}

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/
$totalPages = max(1, (int)ceil($totalRecords / $perPage));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $perPage;

/*
|--------------------------------------------------------------------------
| Main register data
|--------------------------------------------------------------------------
| Print mode intentionally loads all filtered records.
|--------------------------------------------------------------------------
*/
$dataSql = "
    SELECT
        e.id,
        e.itemno,
        e.qty,
        e.description_model,
        e.ib_no,
        e.serial_no,
        e.hdd,
        e.ram,
        e.processor,
        e.location,
        e.purchase_date,
        e.warranty_expiry,
        e.status,
        e.notes,
        l.lab_code,
        l.lab_name,
        t.type_code,
        t.type_name
    FROM equipment e
    INNER JOIN labs l
        ON l.id = e.lab_id
    INNER JOIN equipment_types t
        ON t.id = e.equipment_type_id
    WHERE $whereSql
    ORDER BY
        l.lab_name ASC,
        t.type_name ASC,
        e.itemno ASC
";

if (!$printMode) {
    $dataSql .= " LIMIT ? OFFSET ?";
    $dataParams = $params;
    $dataBind = $bind . 'ii';
    $dataParams[] = $perPage;
    $dataParams[] = $offset;
} else {
    $dataParams = $params;
    $dataBind = $bind;
}

$items = [];

$stmt = $con->prepare($dataSql);

if (!$stmt) {
    http_response_code(500);
    exit('Database error while preparing equipment register: ' . cer_h($con->error));
}

if ($dataBind !== '') {
    $stmt->bind_param($dataBind, ...$dataParams);
}

if (!$stmt->execute()) {
    $error = $stmt->error;
    $stmt->close();

    http_response_code(500);
    exit('Database error while loading equipment register: ' . cer_h($error));
}

$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

$stmt->close();

/*
|--------------------------------------------------------------------------
| Current filter labels
|--------------------------------------------------------------------------
*/
$labText = 'All Laboratories';

if ($labId > 0) {
    foreach ($labs as $lab) {
        if ((int)$lab['id'] === $labId) {
            $labText = $lab['lab_name'];

            if (!empty($lab['lab_code'])) {
                $labText .= ' (' . $lab['lab_code'] . ')';
            }

            break;
        }
    }
}

$typeText = 'All Equipment Types';

if ($typeId > 0) {
    foreach ($types as $type) {
        if ((int)$type['id'] === $typeId) {
            $typeText = $type['type_name'];

            if (!empty($type['type_code'])) {
                $typeText .= ' (' . $type['type_code'] . ')';
            }

            break;
        }
    }
}

$statusText = $status !== '' ? $status : 'All Statuses';

$activeQuery = $_GET;
unset($activeQuery['page'], $activeQuery['print']);
$baseQuery = http_build_query($activeQuery);

require 'include/header.php';
?>

<style>
    body {
        background: #f1f5f9 !important;
    }

    .cer-page {
        max-width: 1500px;
        margin: 0 auto;
        padding-bottom: 30px;
    }

    .cer-hero {
        background: linear-gradient(135deg, #0f2748 0%, #173e70 60%, #1e5b8f 100%);
        color: #fff;
        border-radius: 16px;
        padding: 24px 26px;
        margin-bottom: 16px;
        box-shadow: 0 8px 25px rgba(15, 39, 72, .14);
    }

    .cer-hero-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .cer-kicker {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1.3px;
        color: #bfdbfe;
        font-weight: 800;
    }

    .cer-title {
        margin: 4px 0 5px;
        font-size: 26px;
        font-weight: 900;
    }

    .cer-subtitle {
        margin: 0;
        color: #dbeafe;
        font-size: 12px;
    }

    .cer-date {
        min-width: 150px;
        padding: 10px 13px;
        border: 1px solid rgba(255,255,255,.18);
        background: rgba(255,255,255,.08);
        border-radius: 10px;
        text-align: center;
    }

    .cer-date-label {
        font-size: 8px;
        color: #bfdbfe;
        text-transform: uppercase;
        letter-spacing: .7px;
    }

    .cer-date-value {
        margin-top: 3px;
        font-size: 12px;
        font-weight: 800;
    }

    .cer-panel {
        background: #fff;
        border: 1px solid #dbe3ec;
        border-radius: 13px;
        margin-bottom: 14px;
        box-shadow: 0 4px 15px rgba(15, 23, 42, .04);
    }

    .cer-filter {
        padding: 15px;
    }

    .cer-filter-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr auto;
        gap: 9px;
        align-items: end;
    }

    .cer-field label {
        display: block;
        margin-bottom: 4px;
        color: #475569;
        font-size: 9px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .cer-field input,
    .cer-field select {
        width: 100%;
        height: 37px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 10px;
        background: #fff;
        color: #1e293b;
        font-size: 11px;
        outline: none;
    }

    .cer-field input:focus,
    .cer-field select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .08);
    }

    .cer-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 37px;
        padding: 0 13px;
        border-radius: 8px;
        border: 0;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        white-space: nowrap;
    }

    .cer-btn-primary {
        background: #0f2748;
        color: #fff;
    }

    .cer-btn-secondary {
        background: #e2e8f0;
        color: #334155;
    }

    .cer-btn-green {
        background: #047857;
        color: #fff;
    }

    .cer-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 0 15px 15px;
    }

    .cer-summary {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 9px;
        padding: 0 15px 15px;
    }

    .cer-stat {
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 11px 12px;
        background: #f8fafc;
    }

    .cer-stat-label {
        color: #64748b;
        font-size: 9px;
        text-transform: uppercase;
        font-weight: 800;
    }

    .cer-stat-value {
        margin-top: 3px;
        color: #0f2748;
        font-size: 20px;
        font-weight: 900;
    }

    .cer-table-panel {
        overflow: hidden;
    }

    .cer-table-head {
        padding: 14px 15px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .cer-table-title {
        color: #0f2748;
        font-size: 14px;
        font-weight: 900;
    }

    .cer-table-subtitle {
        margin-top: 2px;
        color: #64748b;
        font-size: 9px;
    }

    .cer-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .cer-table {
        width: 100%;
        min-width: 1350px;
        border-collapse: collapse;
    }

    .cer-table th {
        padding: 8px 7px;
        background: #0f2748;
        color: #fff;
        font-size: 8px;
        text-align: left;
        white-space: nowrap;
        border-right: 1px solid rgba(255,255,255,.12);
    }

    .cer-table td {
        padding: 7px;
        border-bottom: 1px solid #e8edf3;
        color: #334155;
        font-size: 9px;
        vertical-align: top;
    }

    .cer-table tbody tr:nth-child(even) {
        background: #f8fafc;
    }

    .cer-table tbody tr:hover {
        background: #eff6ff;
    }

    .cer-item {
        color: #0f2748;
        font-weight: 900;
        white-space: nowrap;
    }

    .cer-muted {
        color: #64748b;
        font-size: 8px;
        margin-top: 2px;
    }

    .cer-status {
        display: inline-block;
        padding: 3px 7px;
        border-radius: 999px;
        font-size: 7px;
        font-weight: 900;
        white-space: nowrap;
    }

    .s-active {
        background: #dcfce7;
        color: #166534;
    }

    .s-maintenance {
        background: #fef3c7;
        color: #92400e;
    }

    .s-damaged {
        background: #fee2e2;
        color: #991b1b;
    }

    .s-disposed {
        background: #e2e8f0;
        color: #475569;
    }

    .s-missing {
        background: #ede9fe;
        color: #5b21b6;
    }

    .cer-empty {
        padding: 35px 15px;
        text-align: center;
        color: #64748b;
        font-size: 12px;
    }

    .cer-pagination {
        padding: 12px 15px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        border-top: 1px solid #e2e8f0;
    }

    .cer-page-info {
        color: #64748b;
        font-size: 9px;
    }

    .cer-pages {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }

    .cer-page-link {
        min-width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        color: #334155;
        background: #fff;
        text-decoration: none;
        font-size: 9px;
        font-weight: 800;
    }

    .cer-page-link.active {
        background: #0f2748;
        color: #fff;
        border-color: #0f2748;
    }

    .cer-note {
        margin-top: 12px;
        padding: 11px 13px;
        border-left: 4px solid #0f2748;
        background: #f8fafc;
        border-radius: 6px;
        color: #475569;
        font-size: 9px;
        line-height: 1.5;
    }

    @media (max-width: 950px) {
        .cer-filter-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .cer-filter-grid .cer-submit {
            grid-column: span 2;
        }

        .cer-summary {
            grid-template-columns: repeat(2, 1fr);
        }

        .cer-hero-row {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media (max-width: 600px) {
        .cer-page {
            padding: 0 3px 20px;
        }

        .cer-hero {
            padding: 20px 16px;
            border-radius: 11px;
        }

        .cer-title {
            font-size: 21px;
        }

        .cer-filter-grid {
            grid-template-columns: 1fr;
        }

        .cer-filter-grid .cer-submit {
            grid-column: auto;
        }

        .cer-summary {
            grid-template-columns: 1fr 1fr;
        }

        .cer-table-head {
            align-items: flex-start;
            flex-direction: column;
        }

        .cer-pagination {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 7mm;
        }

        body {
            background: #fff !important;
        }

        nav,
        header,
        footer,
        .site-header,
        .site-footer,
        .navbar,
        .cer-filter-panel,
        .cer-actions,
        .cer-pagination,
        .cer-note {
            display: none !important;
        }

        .cer-page {
            max-width: none;
            padding: 0;
        }

        .cer-hero {
            background: #fff !important;
            color: #000 !important;
            box-shadow: none;
            border-radius: 0;
            border-bottom: 2px solid #0f2748;
            padding: 0 0 8px;
        }

        .cer-kicker,
        .cer-subtitle,
        .cer-date-label {
            color: #475569 !important;
        }

        .cer-title,
        .cer-date-value {
            color: #0f2748 !important;
        }

        .cer-date {
            border: 0;
            background: transparent;
            padding: 0;
        }

        .cer-panel {
            border: 0;
            box-shadow: none;
        }

        .cer-table-panel {
            overflow: visible;
        }

        .cer-table {
            min-width: 0;
        }

        .cer-table th {
            background: #0f2748 !important;
            color: #fff !important;
        }

        .cer-table td {
            font-size: 7px;
            padding: 4px;
        }

        .cer-table th {
            font-size: 6.5px;
            padding: 4px;
        }

        .cer-table-wrap {
            overflow: visible;
        }

        .cer-summary {
            padding-left: 0;
            padding-right: 0;
        }
    }
</style>

<div class="cer-page">

    <section class="cer-hero">
        <div class="cer-hero-row">

            <div>
                <div class="cer-kicker">
                    NATIONAL VOCATIONAL TRAINING INSTITUTE – BADDEGAMA
                </div>

                <div class="cer-title">
                    Complete Equipment Register
                </div>

                <p class="cer-subtitle">
                    Complete asset register • Laboratory • Equipment Type •
                    Technical Details • Location • Warranty • Status
                </p>
            </div>

            <div class="cer-date">
                <div class="cer-date-label">Report Date</div>
                <div class="cer-date-value"><?= cer_h(date('d M Y')) ?></div>
            </div>

        </div>
    </section>


    <div class="cer-panel cer-filter-panel">

        <form method="get" class="cer-filter">

            <div class="cer-filter-grid">

                <div class="cer-field">
                    <label for="q">Search</label>

                    <input
                        type="text"
                        id="q"
                        name="q"
                        value="<?= cer_h($q) ?>"
                        placeholder="Item No, model, IB No, serial, location..."
                    >
                </div>


                <div class="cer-field">
                    <label for="lab">Laboratory</label>

                    <select id="lab" name="lab">
                        <option value="0">All Laboratories</option>

                        <?php foreach ($labs as $lab): ?>
                            <option
                                value="<?= (int)$lab['id'] ?>"
                                <?= $labId === (int)$lab['id'] ? 'selected' : '' ?>
                            >
                                <?= cer_h($lab['lab_name']) ?>
                                <?php if (!empty($lab['lab_code'])): ?>
                                    — <?= cer_h($lab['lab_code']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <div class="cer-field">
                    <label for="type">Equipment Type</label>

                    <select id="type" name="type">
                        <option value="0">All Equipment Types</option>

                        <?php foreach ($types as $type): ?>
                            <option
                                value="<?= (int)$type['id'] ?>"
                                <?= $typeId === (int)$type['id'] ? 'selected' : '' ?>
                            >
                                <?= cer_h($type['type_name']) ?>
                                <?php if (!empty($type['type_code'])): ?>
                                    — <?= cer_h($type['type_code']) ?>
                                <?php endif; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <div class="cer-field">
                    <label for="status">Status</label>

                    <select id="status" name="status">
                        <option value="">All Statuses</option>

                        <?php foreach ($allowedStatuses as $itemStatus): ?>
                            <option
                                value="<?= cer_h($itemStatus) ?>"
                                <?= $status === $itemStatus ? 'selected' : '' ?>
                            >
                                <?= cer_h($itemStatus) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>


                <div class="cer-submit">
                    <button type="submit" class="cer-btn cer-btn-primary">
                        🔎 Apply Filters
                    </button>
                </div>

            </div>

        </form>


        <div class="cer-actions">

            <a href="complete_equipment_register.php" class="cer-btn cer-btn-secondary">
                ↺ Reset
            </a>

            <a
                href="complete_equipment_register.php?<?= cer_h($baseQuery) ?>&print=1"
                target="_blank"
                class="cer-btn cer-btn-primary"
            >
                🖨 Print Full Register
            </a>

            <a
                href="export_all_equipment_pdf.php?<?= cer_h($baseQuery) ?>"
                target="_blank"
                class="cer-btn cer-btn-green"
            >
                📄 PDF Export
            </a>

            <a
                href="export_all_equipment_csv.php?<?= cer_h($baseQuery) ?>"
                class="cer-btn cer-btn-secondary"
            >
                📊 Excel / CSV
            </a>

            <a href="reports_center.php" class="cer-btn cer-btn-secondary">
                ← Reports Center
            </a>

        </div>


        <div class="cer-summary">

            <div class="cer-stat">
                <div class="cer-stat-label">Records</div>
                <div class="cer-stat-value"><?= number_format($totalRecords) ?></div>
            </div>

            <div class="cer-stat">
                <div class="cer-stat-label">Total Quantity</div>
                <div class="cer-stat-value"><?= number_format($totalQuantity) ?></div>
            </div>

            <div class="cer-stat">
                <div class="cer-stat-label">Current Page</div>
                <div class="cer-stat-value">
                    <?= number_format($printMode ? $totalRecords : count($items)) ?>
                </div>
            </div>

            <div class="cer-stat">
                <div class="cer-stat-label">Filter</div>
                <div class="cer-stat-value" style="font-size:11px;">
                    <?= cer_h($statusText) ?>
                </div>
            </div>

        </div>

    </div>


    <section class="cer-panel cer-table-panel">

        <div class="cer-table-head">

            <div>
                <div class="cer-table-title">
                    Equipment Asset Register
                </div>

                <div class="cer-table-subtitle">
                    <?= cer_h($labText) ?>
                    •
                    <?= cer_h($typeText) ?>
                    •
                    <?= cer_h($statusText) ?>

                    <?php if ($q !== ''): ?>
                        • Search: <?= cer_h($q) ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="cer-table-subtitle">
                Generated <?= cer_h(date('d M Y, h:i A')) ?>
            </div>

        </div>


        <?php if ($items): ?>

            <div class="cer-table-wrap">

                <table class="cer-table">

                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item No</th>
                            <th>Laboratory</th>
                            <th>Equipment Type</th>
                            <th>Qty</th>
                            <th>Description / Model</th>
                            <th>IB No</th>
                            <th>Serial No</th>
                            <th>Storage / HDD</th>
                            <th>RAM</th>
                            <th>Processor</th>
                            <th>Location</th>
                            <th>Purchase Date</th>
                            <th>Warranty Expiry</th>
                            <th>Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($items as $index => $item): ?>

                            <?php
                            $number = $printMode
                                ? $index + 1
                                : $offset + $index + 1;

                            $itemStatus = $item['status'] ?? '';

                            $statusClass = 's-disposed';

                            if ($itemStatus === 'Active') {
                                $statusClass = 's-active';
                            } elseif ($itemStatus === 'Under Maintenance') {
                                $statusClass = 's-maintenance';
                            } elseif ($itemStatus === 'Damaged') {
                                $statusClass = 's-damaged';
                            } elseif ($itemStatus === 'Missing') {
                                $statusClass = 's-missing';
                            }
                            ?>

                            <tr>

                                <td><?= $number ?></td>

                                <td>
                                    <div class="cer-item">
                                        <?= cer_h($item['itemno']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?= cer_h($item['lab_name']) ?>

                                    <?php if (!empty($item['lab_code'])): ?>
                                        <div class="cer-muted">
                                            <?= cer_h($item['lab_code']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= cer_h($item['type_name']) ?>

                                    <?php if (!empty($item['type_code'])): ?>
                                        <div class="cer-muted">
                                            <?= cer_h($item['type_code']) ?>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <td style="text-align:center;font-weight:800;">
                                    <?= max(1, (int)($item['qty'] ?? 1)) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['description_model']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['ib_no']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['serial_no']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['hdd']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['ram']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['processor']) ?>
                                </td>

                                <td>
                                    <?= cer_h($item['location']) ?>
                                </td>

                                <td>
                                    <?= cer_date($item['purchase_date']) ?>
                                </td>

                                <td>
                                    <?= cer_date($item['warranty_expiry']) ?>
                                </td>

                                <td>
                                    <span class="cer-status <?= $statusClass ?>">
                                        <?= cer_h($itemStatus) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= cer_h($item['notes']) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="cer-empty">
                No equipment records match the selected filters.
            </div>

        <?php endif; ?>


        <?php if (!$printMode && $totalRecords > 0 && $totalPages > 1): ?>

            <div class="cer-pagination">

                <div class="cer-page-info">
                    Showing
                    <?= number_format($offset + 1) ?>
                    –
                    <?= number_format(min($offset + count($items), $totalRecords)) ?>
                    of
                    <?= number_format($totalRecords) ?>
                    records
                </div>


                <div class="cer-pages">

                    <?php if ($page > 1): ?>
                        <a
                            class="cer-page-link"
                            href="?<?= cer_h($baseQuery) ?>&page=<?= $page - 1 ?>"
                        >
                            ‹
                        </a>
                    <?php endif; ?>


                    <?php
                    $startPage = max(1, $page - 2);
                    $endPage = min($totalPages, $page + 2);
                    ?>

                    <?php for ($p = $startPage; $p <= $endPage; $p++): ?>

                        <a
                            class="cer-page-link <?= $p === $page ? 'active' : '' ?>"
                            href="?<?= cer_h($baseQuery) ?>&page=<?= $p ?>"
                        >
                            <?= $p ?>
                        </a>

                    <?php endfor; ?>


                    <?php if ($page < $totalPages): ?>
                        <a
                            class="cer-page-link"
                            href="?<?= cer_h($baseQuery) ?>&page=<?= $page + 1 ?>"
                        >
                            ›
                        </a>
                    <?php endif; ?>

                </div>

            </div>

        <?php endif; ?>

    </section>


    <div class="cer-note">
        <strong>Register scope:</strong>
        This report reads the current equipment register and displays
        Item No, laboratory, equipment type, quantity, description/model,
        IB number, serial number, storage/HDD, RAM, processor, location,
        purchase date, warranty expiry, status and notes. The same equipment
        fields are used by the existing equipment management and export modules.
    </div>

</div>

<?php if ($printMode): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(function () {
        window.print();
    }, 300);
});
</script>
<?php endif; ?>

<?php require 'include/footer.php'; ?>