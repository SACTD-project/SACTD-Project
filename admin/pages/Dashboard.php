<?php
$PAGE_TITLE = 'Dashboard';
include_once('../include/header.php');
include_once('../../include/connection.php');

// --- 1. Fetch Statistics (safe defaults) ---
$total_courses = 0;
$total_instructors = 0;
$total_non_academic = 0;
$total_enrolled = 0;
$total_open_jobs = 0;
$recent_audit_logs = [];

if (isset($con) && !$con->connect_errno) {
    $r = @$con->query("SELECT COUNT(*) AS count FROM course");
    if ($r && ($row = $r->fetch_assoc())) $total_courses = (int) $row['count'];

    $r = @$con->query("SELECT COUNT(*) AS count FROM staff WHERE position = 'Instructor' OR position = 'Senior Instructor'");
    if ($r && ($row = $r->fetch_assoc())) $total_instructors = (int) $row['count'];

    $r = @$con->query("SELECT COUNT(*) AS count FROM staff WHERE position != 'Instructor' AND position != 'Senior Instructor'");
    if ($r && ($row = $r->fetch_assoc())) $total_non_academic = (int) $row['count'];

    $r = @$con->query("SELECT COUNT(*) AS count FROM student_enrollments");
    if ($r && ($row = $r->fetch_assoc())) $total_enrolled = (int) $row['count'];

    $r = @$con->query("SELECT COUNT(*) AS count FROM job_openings WHERE status = 'open'");
    if ($r && ($row = $r->fetch_assoc())) $total_open_jobs = (int) $row['count'];

    $r = @$con->query("SELECT actor, action, object_type, description, created_at FROM activity_log ORDER BY created_at DESC, id DESC LIMIT 4");
    if ($r) {
        while ($row = $r->fetch_assoc()) $recent_audit_logs[] = $row;
    }
}

// --- 2. Fetch Data for "Recent Activity" ---
$latest_student = null;
$latest_course = null;
$latest_staff = null;

if (isset($con) && !$con->connect_errno) {
    $res = @$con->query("SELECT full_name, application_date FROM student_enrollments ORDER BY application_date DESC LIMIT 1");
    if ($res && $res->num_rows > 0) $latest_student = $res->fetch_assoc();

    $res = @$con->query("SELECT course_name, id FROM course ORDER BY id DESC LIMIT 1");
    if ($res && $res->num_rows > 0) $latest_course = $res->fetch_assoc();

    $res = @$con->query("SELECT first_name, last_name, position FROM staff ORDER BY staff_id DESC LIMIT 1");
    if ($res && $res->num_rows > 0) $latest_staff = $res->fetch_assoc();
}

// --- 3. Fetch Data for "Latest Enrollments" Table ---
$enrollments = [];
if (isset($con) && !$con->connect_errno) {
    $enrollment_result = @$con->query(
        "SELECT id, Student_id, full_name, nic, course_option_one, application_date, is_processed
         FROM student_enrollments
         ORDER BY application_date DESC
         LIMIT 5"
    );
    if ($enrollment_result && $enrollment_result->num_rows > 0) {
        while ($row = $enrollment_result->fetch_assoc()) {
            $enrollments[] = $row;
        }
    }
}

// --- 4. Fetch Data for Enrollment Chart (Last 7 Days) ---
$chart_data = [];
$chart_labels = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $chart_labels[] = date('M j', strtotime($date));
    $chart_data[$date] = 0;
}

if (isset($con) && !$con->connect_errno) {
    $chart_result = @$con->query(
        "SELECT DATE(application_date) AS enrollment_date, COUNT(*) AS count
         FROM student_enrollments
         WHERE application_date >= CURDATE() - INTERVAL 7 DAY
         GROUP BY DATE(application_date)"
    );
    if ($chart_result) {
        while ($row = $chart_result->fetch_assoc()) {
            if (isset($chart_data[$row['enrollment_date']])) {
                $chart_data[$row['enrollment_date']] = (int) $row['count'];
            }
        }
    }
}

$chart_labels_json = json_encode(array_values($chart_labels));
$chart_data_json = json_encode(array_values($chart_data));
?>

<div class="aw-page-head">
    <div>
        <p class="aw-page-eyebrow">Overview · <?= strtoupper(date('d M Y')) ?></p>
        <h2 class="aw-page-title">Workspace Dashboard</h2>
        <p class="aw-page-sub">Live summary of programmes, staff records, and incoming student applications.</p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="site_settings.php" class="aw-btn">Site Settings</a>
        <a href="add_course.php" class="aw-btn aw-btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add Programme
        </a>
    </div>
</div>

<!-- KPI Stat Grid -->
<section class="aw-kpi-grid" aria-label="Key metrics">
    <div class="aw-kpi-card">
        <div class="aw-kpi-top">
            <span class="aw-kpi-kicker">KPI · 01</span>
            <span class="aw-badge aw-badge-success">Active</span>
        </div>
        <div class="aw-kpi-value"><?= $total_courses ?></div>
        <div class="aw-kpi-label">Total Programmes</div>
        <div class="aw-kpi-sub">Published training courses in catalogue</div>
    </div>

    <div class="aw-kpi-card">
        <div class="aw-kpi-top">
            <span class="aw-kpi-kicker">KPI · 02</span>
            <span class="aw-badge">Faculty</span>
        </div>
        <div class="aw-kpi-value"><?= $total_instructors ?></div>
        <div class="aw-kpi-label">Academic Instructors</div>
        <div class="aw-kpi-sub">Instructors &amp; senior instructors</div>
    </div>

    <div class="aw-kpi-card">
        <div class="aw-kpi-top">
            <span class="aw-kpi-kicker">KPI · 03</span>
            <span class="aw-badge">Support</span>
        </div>
        <div class="aw-kpi-value"><?= $total_non_academic ?></div>
        <div class="aw-kpi-label">Non-Academic Staff</div>
        <div class="aw-kpi-sub">Administrative &amp; operational staff</div>
    </div>

    <div class="aw-kpi-card">
        <div class="aw-kpi-top">
            <span class="aw-kpi-kicker">KPI · 04</span>
            <span class="aw-badge aw-badge-warning">Intake</span>
        </div>
        <div class="aw-kpi-value"><?= $total_enrolled ?></div>
        <div class="aw-kpi-label">Student Applications</div>
        <div class="aw-kpi-sub">Total recorded enrollment requests</div>
    </div>

    <div class="aw-kpi-card">
        <div class="aw-kpi-top">
            <span class="aw-kpi-kicker">KPI · 05</span>
            <span class="aw-badge aw-badge-success">Hiring</span>
        </div>
        <div class="aw-kpi-value"><?= $total_open_jobs ?></div>
        <div class="aw-kpi-label">Open Vacancies</div>
        <div class="aw-kpi-sub">Active career postings in Recruitment</div>
    </div>
</section>

<!-- Quick Actions -->
<section class="aw-card" style="margin-bottom:20px;">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Quick Actions</h3>
        <span class="aw-card-meta">Shortcuts</span>
    </div>
    <div class="aw-card-body">
        <div class="aw-action-grid">
            <a href="add_course.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Add Programme</div>
                    <div class="aw-action-desc">Publish a new training course</div>
                </span>
            </a>

            <a href="student_register.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Register Student</div>
                    <div class="aw-action-desc">Create a new enrollment record</div>
                </span>
            </a>

            <a href="manage_staff.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="1"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Manage Staff</div>
                    <div class="aw-action-desc">Directory, roles &amp; status</div>
                </span>
            </a>

            <a href="site_settings.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Site Settings</div>
                    <div class="aw-action-desc">Public identity &amp; contact info</div>
                </span>
            </a>

            <a href="manage_jobs.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="1"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Job Openings</div>
                    <div class="aw-action-desc">Vacancies &amp; applications</div>
                </span>
            </a>

            <a href="manage_homepage.php" class="aw-action-card">
                <span class="aw-action-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="1"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
                </span>
                <span>
                    <div class="aw-action-title">Homepage Blocks</div>
                    <div class="aw-action-desc">Hero slides, stats &amp; downloads</div>
                </span>
            </a>
        </div>
    </div>
</section>

<!-- Chart + Recent Activity -->
<section class="aw-grid-main">
    <div class="aw-card">
        <div class="aw-card-head">
            <h3 class="aw-card-title">Student Enrollments</h3>
            <span class="aw-card-meta">Last 7 Days</span>
        </div>
        <div class="aw-card-body">
            <div style="height:260px;position:relative;">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>
    </div>

    <div class="aw-card">
        <div class="aw-card-head">
            <h3 class="aw-card-title">Recent Activity</h3>
            <a href="activity_log.php" class="aw-btn aw-btn-sm">Audit Log</a>
        </div>
        <div class="aw-card-body">
            <ul class="aw-activity-list">
                <?php foreach ($recent_audit_logs as $alog): ?>
                    <li class="aw-activity-item">
                        <span class="aw-activity-dot"></span>
                        <div>
                            <p class="aw-activity-title">
                                <?= htmlspecialchars($alog['action'] . ' · ' . $alog['object_type'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                            <p class="aw-activity-meta">
                                <?= htmlspecialchars($alog['description'], ENT_QUOTES, 'UTF-8') ?>
                                &middot; <span class="aw-mono"><?= htmlspecialchars($alog['actor'], ENT_QUOTES, 'UTF-8') ?></span>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
                <?php if ($latest_student): ?>
                    <li class="aw-activity-item">
                        <span class="aw-activity-dot"></span>
                        <div>
                            <p class="aw-activity-title">New Student Application</p>
                            <p class="aw-activity-meta">
                                <?= htmlspecialchars($latest_student['full_name'], ENT_QUOTES, 'UTF-8') ?>
                                &middot;
                                <span class="aw-mono"><?= date('Y-m-d', strtotime($latest_student['application_date'])) ?></span>
                            </p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($latest_course): ?>
                    <li class="aw-activity-item">
                        <span class="aw-activity-dot"></span>
                        <div>
                            <p class="aw-activity-title">Latest Programme Added</p>
                            <p class="aw-activity-meta">
                                <?= htmlspecialchars($latest_course['course_name'], ENT_QUOTES, 'UTF-8') ?>
                            </p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if ($latest_staff): ?>
                    <li class="aw-activity-item">
                        <span class="aw-activity-dot"></span>
                        <div>
                            <p class="aw-activity-title">Latest Staff Member</p>
                            <p class="aw-activity-meta">
                                <?= htmlspecialchars($latest_staff['first_name'] . ' ' . $latest_staff['last_name'], ENT_QUOTES, 'UTF-8') ?>
                                (<?= htmlspecialchars($latest_staff['position'], ENT_QUOTES, 'UTF-8') ?>)
                            </p>
                        </div>
                    </li>
                <?php endif; ?>

                <?php if (!$latest_student && !$latest_course && !$latest_staff): ?>
                    <li class="aw-activity-item">
                        <p class="aw-activity-meta" style="margin:0;">No recent activity recorded yet.</p>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</section>

<!-- Latest Enrollments Table -->
<section class="aw-card">
    <div class="aw-card-head">
        <h3 class="aw-card-title">Latest Enrollments</h3>
        <a href="manage_students.php" class="aw-btn aw-btn-sm">View All</a>
    </div>
    <div class="aw-table-wrap">
        <table class="aw-table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Programme Choice</th>
                    <th>NIC</th>
                    <th>Applied Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($enrollments)): ?>
                    <?php foreach ($enrollments as $student): ?>
                        <tr>
                            <td class="aw-cell-primary"><?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($student['course_option_one'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= htmlspecialchars($student['nic'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="aw-cell-mono"><?= date('Y-m-d', strtotime($student['application_date'])) ?></td>
                            <td>
                                <?php if ((int) $student['is_processed'] === 1): ?>
                                    <span class="aw-badge aw-badge-success">Processed</span>
                                <?php else: ?>
                                    <span class="aw-badge aw-badge-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="aw-row-actions">
                                    <a href="view_student_details.php?id=<?= (int) $student['id'] ?>" class="aw-btn aw-btn-sm">View</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center;padding:28px 14px;color:var(--aw-text-muted);">
                            No recent enrollments found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var ctx = document.getElementById('enrollmentChart');
    if (!ctx || typeof Chart === 'undefined') return;

    var chartLabels = <?= $chart_labels_json ?>;
    var chartData = <?= $chart_data_json ?>;
    var chartInstance = null;

    function readToken(name, fallback) {
        var val = getComputedStyle(document.documentElement).getPropertyValue(name);
        return val ? val.trim() : fallback;
    }

    function renderChart() {
        var accent = readToken('--aw-accent', '#5f46d8');
        var accentSoft = readToken('--aw-accent-soft', 'rgba(95, 70, 216, 0.08)');
        var border = readToken('--aw-border', '#dad8d2');
        var muted = readToken('--aw-text-muted', '#737887');

        if (chartInstance) {
            chartInstance.destroy();
        }

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartLabels,
                datasets: [{
                    label: 'Enrollments',
                    data: chartData,
                    fill: true,
                    borderColor: accent,
                    backgroundColor: accentSoft,
                    borderWidth: 2,
                    pointRadius: 3,
                    pointBackgroundColor: accent,
                    tension: 0.15
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: muted, font: { size: 11 } }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: border },
                        ticks: { stepSize: 1, color: muted, font: { size: 11 } }
                    }
                },
                plugins: {
                    legend: { display: false },
                    tooltip: { mode: 'index', intersect: false }
                }
            }
        });
    }

    renderChart();
    document.addEventListener('aw:theme-change', renderChart);
});
</script>

<?php
if (isset($con)) {
    $con->close();
}
include_once('../include/footer.php');
?>
