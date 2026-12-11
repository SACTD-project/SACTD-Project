<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Reports Center
|--------------------------------------------------------------------------
| Admin-only navigation hub for equipment asset management reports.
|--------------------------------------------------------------------------
*/

$pageTitle = 'Reports Center';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff) {
    http_response_code(403);
    exit('403 - Staff account could not be resolved.');
}

if (!nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Reports Center is available to administrators only.');
}

function rc_h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$adminName = trim(($staff['first_name'] ?? '') . ' ' . ($staff['last_name'] ?? ''));

if ($adminName === '') {
    $adminName = $staff['staff_id'] ?? 'Administrator';
}

require 'include/header.php';
?>

<style>
/* UI Polish */
.rc-header{position:relative;overflow:hidden}
.rc-header:after{content:"";position:absolute;right:-70px;top:-90px;width:220px;height:220px;border-radius:50%;background:rgba(15,39,72,.06);pointer-events:none}
.rc-card{position:relative!important;transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease!important}
.rc-card:hover{transform:translateY(-3px);box-shadow:0 10px 24px rgba(15,39,72,.10);border-color:#9fb4ca}
.rc-card.primary:before{content:"AVAILABLE";position:absolute;top:12px;right:12px;padding:3px 7px;border-radius:999px;background:#e8f7ef;color:#137a43;font-size:8px;font-weight:900;letter-spacing:.5px}
.rc-card.disabled:before{content:"COMING";position:absolute;top:12px;right:12px;padding:3px 7px;border-radius:999px;background:#f1f5f9;color:#64748b;font-size:8px;font-weight:900;letter-spacing:.5px}
.rc-icon{display:flex!important;align-items:center;justify-content:center;width:48px!important;height:48px!important;border-radius:12px!important;background:#f3f7fb!important;margin-bottom:12px!important}
.rc-card.primary .rc-icon{background:#eaf2fa!important}
.rc-open{margin-top:14px!important;font-weight:800!important}
.rc-card.primary .rc-open{color:#0f5f9a!important}
.rc-footer-note{border-radius:10px!important;background:#f8fafc!important;border:1px solid #e2e8f0!important}
</style>

<?php
?>

<style>
    .reports-center {
        max-width: 1180px;
        margin: 0 auto;
        padding: 8px 4px 30px;
    }

    .rc-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #0f2748 0%, #173e70 55%, #1e5b8f 100%);
        color: #fff;
        border-radius: 16px;
        padding: 28px 30px;
        margin-bottom: 18px;
        box-shadow: 0 10px 30px rgba(15, 39, 72, .16);
    }

    .rc-hero::after {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        right: -55px;
        top: -75px;
        border-radius: 50%;
        background: rgba(255,255,255,.08);
    }

    .rc-hero-content {
        position: relative;
        z-index: 1;
        max-width: 760px;
    }

    .rc-kicker {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        opacity: .78;
        font-weight: 700;
    }

    .rc-title {
        margin: 5px 0 6px;
        font-size: 28px;
        font-weight: 900;
        line-height: 1.15;
    }

    .rc-subtitle {
        margin: 0;
        font-size: 13px;
        line-height: 1.55;
        opacity: .88;
    }

    .rc-meta {
        margin-top: 14px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .rc-meta span {
        padding: 5px 9px;
        border-radius: 999px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.12);
        font-size: 10px;
    }

    .rc-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .rc-toolbar h2 {
        margin: 0;
        color: #0f2748;
        font-size: 18px;
        font-weight: 800;
    }

    .rc-toolbar p {
        margin: 3px 0 0;
        color: #64748b;
        font-size: 11px;
    }

    .rc-back {
        text-decoration: none;
        background: #e2e8f0;
        color: #334155;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
    }

    .rc-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 13px;
    }

    .rc-card {
        position: relative;
        display: flex;
        flex-direction: column;
        min-height: 175px;
        padding: 18px;
        border: 1px solid #dbe3ec;
        border-radius: 13px;
        background: #fff;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        transition: transform .16s ease, box-shadow .16s ease, border-color .16s ease;
    }

    .rc-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(15, 23, 42, .10);
        border-color: #93c5fd;
    }

    .rc-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        font-size: 22px;
        margin-bottom: 12px;
        background: #eff6ff;
    }

    .rc-card h3 {
        margin: 0;
        color: #0f2748;
        font-size: 14px;
        font-weight: 800;
    }

    .rc-card p {
        margin: 6px 0 0;
        color: #64748b;
        font-size: 10.5px;
        line-height: 1.5;
    }

    .rc-open {
        margin-top: auto;
        padding-top: 13px;
        color: #2563eb;
        font-size: 10px;
        font-weight: 800;
    }

    .rc-card.primary {
        border-color: #bfdbfe;
        background: linear-gradient(180deg, #eff6ff 0%, #fff 72%);
    }

    .rc-card.primary .rc-icon {
        background: #dbeafe;
    }

    .rc-card.disabled {
        cursor: default;
        background: #f8fafc;
        opacity: .88;
    }

    .rc-card.disabled:hover {
        transform: none;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .05);
        border-color: #dbe3ec;
    }

    .rc-coming {
        display: inline-block;
        margin-left: 6px;
        padding: 2px 6px;
        border-radius: 999px;
        background: #e2e8f0;
        color: #64748b;
        font-size: 7px;
        vertical-align: middle;
    }

    .rc-footer-note {
        margin-top: 16px;
        padding: 13px 15px;
        border-left: 4px solid #0f2748;
        border-radius: 7px;
        background: #f8fafc;
        color: #475569;
        font-size: 10px;
        line-height: 1.55;
    }

    @media (max-width: 900px) {
        .rc-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .reports-center {
            padding: 4px 2px 20px;
        }

        .rc-hero {
            padding: 22px 18px;
            border-radius: 12px;
        }

        .rc-title {
            font-size: 22px;
        }

        .rc-subtitle {
            font-size: 11px;
        }

        .rc-toolbar {
            align-items: flex-start;
            flex-direction: column;
        }

        .rc-grid {
            grid-template-columns: 1fr;
        }

        .rc-card {
            min-height: 150px;
        }
    }
</style>

<div class="reports-center">

    <section class="rc-hero">
        <div class="rc-hero-content">
            <div class="rc-kicker">NVTI Baddegama • Administration</div>

            <div class="rc-title">
                📊 Reports Center
            </div>

            <p class="rc-subtitle">
                Centralized reporting area for equipment assets, laboratories,
                courses, equipment status and maintenance activities.
                Reports are prepared for administrative review and official reporting.
            </p>

            <div class="rc-meta">
                <span>👤 <?= rc_h($adminName) ?></span>
                <span>🔐 Administrator Access</span>
                <span>📅 <?= date('d F Y') ?></span>
            </div>
        </div>
    </section>

    <div class="rc-toolbar">
        <div>
            <h2>Available Reports</h2>
            <p>Select a report to preview, print or save as PDF.</p>
        </div>

        <a href="dashboard.php" class="rc-back">
            ← Dashboard
        </a>
    </div>

    
<div class="rc-toolbar">
    <div class="rc-toolbar-left">
        <span class="rc-section-label">Official Reports</span>
        <span class="rc-available-count">● Live Reports</span>
    </div>

    <input
        type="search"
        id="reportSearch"
        class="rc-search"
        placeholder="Search reports..."
        aria-label="Search reports"
        autocomplete="off"
    >
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('reportSearch');

    if (!input) {
        return;
    }

    input.addEventListener('input', function () {
        var query = input.value.toLowerCase().trim();
        var cards = document.querySelectorAll('.rc-card');

        cards.forEach(function (card) {
            var text = card.textContent.toLowerCase();
            card.classList.toggle('rc-hidden', query !== '' && text.indexOf(query) === -1);
        });
    });
});
</script>

<div class="rc-grid">

        <a href="reports.php" class="rc-card primary">

            <div class="rc-icon">📊</div>

            <h3>Management Summary Report</h3>

            <p>
                Overall equipment, laboratory, equipment type, course and
                maintenance summary for Deputy Director / Training Officer review.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="export_all_equipment_pdf_OFFICIAL_COMPLETE.php" class="rc-card primary">

            <div class="rc-icon">📋</div>

            <h3>
                Complete Equipment Register
            </h3>

            <p>
                Detailed official asset register with Asset ID, equipment type,
                IB number, laboratory, course, serial number, location and status.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="laboratory_wise_report.php" class="rc-card primary">

            <div class="rc-icon">🏢</div>

            <h3>
                Laboratory-wise Report
            </h3>

            <p>
                Equipment totals and status breakdown for each laboratory.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="course_wise_report.php" class="rc-card primary">

            <div class="rc-icon">📚</div>

            <h3>
                Course-wise Report
            </h3>

            <p>
                Course, NVQ level, laboratory and related equipment summary.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="instructor_lab_assignment_report.php" class="rc-card primary">

            <div class="rc-icon">👨‍🏫</div>

            <h3>
                Instructor / Lab Assignment
            </h3>

            <p>
                Instructor assignments showing courses and laboratories under
                each instructor.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="equipment_status_report.php" class="rc-card primary">

            <div class="rc-icon">📦</div>

            <h3>
                Equipment Status Report
            </h3>

            <p>
                Active, under maintenance, damaged and missing equipment analysis.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="maintenance_report.php" class="rc-card primary">

            <div class="rc-icon">🔧</div>

            <h3>
                Maintenance Report
            </h3>

            <p>
                Maintenance history, pending work, follow-up requirements and
                out-of-service equipment.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>


        <a href="damaged_missing_report.php" class="rc-card primary">

            <div class="rc-icon">⚠️</div>

            <h3>
                Damaged / Missing Report
            </h3>

            <p>
                Items requiring investigation, replacement, repair or management
                attention.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>

    </div>

        <a href="final_official_print.php" class="rc-card primary">

            <div class="rc-icon">📑</div>

            <h3>
                Final Official Print
            </h3>

            <p>
                Consolidated official equipment management report for
                administrative review, printing and record keeping.
            </p>

            <div class="rc-open">
                Open Report →
            </div>

        </a>

    <div class="rc-footer-note">
        <strong>Note:</strong>
        Reports available in this center use the live equipment, laboratory,
        course and maintenance records maintained in the system. Additional
        reports will be added to this center step-by-step.
    </div>

</div>

<?php
require 'include/footer.php';
?>
