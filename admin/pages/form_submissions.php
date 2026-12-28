<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_username'])) {
    header("Location: ../../log/login.php?error=Please_Login");
    exit();
}

// Load submissions from /storage/*.jsonl
$storageDir = dirname(__DIR__, 2) . '/storage';
$submissions = [];
$formTypes = [];

if (is_dir($storageDir)) {
    foreach (glob($storageDir . '/*.jsonl') ?: [] as $file) {
        $type = basename($file, '.jsonl');
        $formTypes[$type] = true;
        $lines = @file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) continue;
        foreach ($lines as $idx => $line) {
            $decoded = json_decode($line, true);
            if (!is_array($decoded)) continue;
            $decoded['_form'] = $decoded['type'] ?? $type;
            $decoded['_id'] = strtoupper(substr($type, 0, 3)) . '-' . ($idx + 1);
            $submissions[] = $decoded;
        }
    }
}

usort($submissions, static function (array $a, array $b): int {
    return strcmp((string) ($b['at'] ?? ''), (string) ($a['at'] ?? ''));
});

$filterForm = trim($_GET['form'] ?? '');
$filtered = $filterForm === ''
    ? $submissions
    : array_values(array_filter($submissions, static fn($s) => ($s['_form'] ?? '') === $filterForm));

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="sactd-submissions-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Form', 'Date', 'Name', 'Email', 'Summary', 'IP']);
    foreach ($filtered as $s) {
        $name = $s['name'] ?? ($s['full_name'] ?? '');
        $email = $s['email'] ?? '';
        $summary = $s['message'] ?? ($s['feedback'] ?? ($s['course'] ?? ($s['subject'] ?? '')));
        fputcsv($out, [
            $s['_id'] ?? '',
            $s['_form'] ?? '',
            $s['at'] ?? '',
            $name,
            $email,
            $summary,
            $s['ip'] ?? '',
        ]);
    }
    fclose($out);
    exit();
}

$PAGE_TITLE = 'Form Submissions';
include_once('../include/header.php');
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Inbox · Public Forms</p>
        <h2 class="aw-page-title">Form Submissions</h2>
        <p class="aw-page-sub">Unified log of contact inquiries, online applications, and feedback submitted on the public site.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="form_submissions.php?export=csv<?= $filterForm !== '' ? '&form=' . urlencode($filterForm) : '' ?>" class="aw-btn aw-btn-primary">
            Export CSV
        </a>
    </div>
</div>

<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Entries (<?= count($filtered) ?>)</h3>
        <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="form_submissions.php" class="aw-btn aw-btn-sm <?= $filterForm === '' ? 'aw-btn-primary' : '' ?>">All</a>
            <?php foreach (array_keys($formTypes) as $ft): ?>
                <a href="form_submissions.php?form=<?= urlencode($ft) ?>" class="aw-btn aw-btn-sm <?= $filterForm === $ft ? 'aw-btn-primary' : '' ?>">
                    <?= htmlspecialchars(ucfirst($ft), ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="aw-table-wrap">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Form</th>
                    <th>Sender</th>
                    <th>Details</th>
                    <th>IP</th>
                    <th>Submitted At</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($filtered)): ?>
                    <?php foreach ($filtered as $s): ?>
                        <?php
                        $name = $s['name'] ?? ($s['full_name'] ?? '—');
                        $email = $s['email'] ?? '';
                        $summary = $s['message'] ?? ($s['feedback'] ?? ($s['course'] ?? ($s['subject'] ?? '')));
                        ?>
                        <tr>
                            <td class="aw-cell-mono"><?= htmlspecialchars((string) ($s['_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="aw-badge"><?= htmlspecialchars((string) ($s['_form'] ?? 'form'), ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <div class="aw-cell-primary"><?= htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') ?></div>
                                <?php if ($email !== ''): ?>
                                    <div class="aw-cell-mono" style="font-size:11px;"><?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </td>
                            <td style="max-width:420px;"><?= htmlspecialchars(mb_strimwidth((string) $summary, 0, 140, '…'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= htmlspecialchars((string) ($s['ip'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= htmlspecialchars((string) ($s['at'] ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">
                            No form submissions recorded yet.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php include_once('../include/footer.php'); ?>
