<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Office / Store Staff Assignment
| STEP 2
|--------------------------------------------------------------------------
| Admin only.
| Existing Instructor -> Lab assignment is NOT changed.
*/

$pageTitle = 'Office / Store Assignment';

require 'include/auth.php';
require 'include/equipment_permission.php';

$adminStaff = nvti_require_admin($con);

function e2($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = trim($_GET['msg'] ?? '');
$error   = trim($_GET['error'] ?? '');

/* Active offices / stores */
$offices = [];
$r = $con->query("
    SELECT id, office_code, office_name, office_type, status
    FROM offices
    WHERE status='Active'
    ORDER BY office_type, office_name
");
if ($r) {
    while ($row = $r->fetch_assoc()) {
        $offices[] = $row;
    }
}

/* Management Assistants / Assistant Instructors / office-management staff */
$staffRows = [];
$s = $con->prepare("
    SELECT
        s.staff_id,
        s.service_id,
        s.first_name,
        s.last_name,
        s.position,
        s.status,
        GROUP_CONCAT(
            CONCAT(o.office_name, ' [', o.office_type, ']')
            ORDER BY o.office_name
            SEPARATOR '||'
        ) AS assigned_locations
    FROM staff s
    LEFT JOIN staff_offices so
        ON so.staff_id=s.staff_id
       AND so.status='active'
    LEFT JOIN offices o
        ON o.id=so.office_id
       AND o.status='Active'
    WHERE s.status='active'
      AND (
          LOWER(TRIM(s.position)) LIKE '%management assistant%'
          OR LOWER(TRIM(s.position)) LIKE '%assistant instructor%'
      )
    GROUP BY
        s.staff_id, s.service_id, s.first_name, s.last_name,
        s.position, s.status
    ORDER BY s.first_name, s.last_name
");
if ($s) {
    $s->execute();
    $res = $s->get_result();
    while ($row = $res->fetch_assoc()) {
        $staffRows[] = $row;
    }
    $s->close();
}

/* Existing active assignments for edit/checkbox display */
$assignments = [];
$a = $con->query("
    SELECT staff_id, office_id
    FROM staff_offices
    WHERE status='active'
");
if ($a) {
    while ($row = $a->fetch_assoc()) {
        $assignments[$row['staff_id']][] = (int)$row['office_id'];
    }
}

require 'include/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-6">

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">
            Office / Store Staff Assignment
        </h1>
        <p class="text-sm text-slate-500 mt-1">
            Assign Management Assistants or Assistant Instructors to their authorized office / store locations.
        </p>
    </div>

    <?php if ($message !== ''): ?>
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50
                    px-4 py-3 text-sm font-semibold text-emerald-800">
            <?= e2($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50
                    px-4 py-3 text-sm font-semibold text-red-800">
            <?= e2($error) ?>
        </div>
    <?php endif; ?>

    <!-- Responsive Office / Store cards -->
    <div class="grid gap-5 mb-7"
         style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">

        <?php foreach ($offices as $office): ?>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="text-xs font-bold uppercase tracking-wide text-slate-400">
                            <?= e2($office['office_type']) ?>
                        </div>
                        <div class="font-bold text-slate-900 mt-1">
                            <?= e2($office['office_name']) ?>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                        <?= e2($office['office_code']) ?>
                    </span>
                </div>
            </div>
        <?php endforeach; ?>

    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Management Assistants / Assistant Instructors</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Select the location(s) this staff member is authorized to manage.
                    </p>
                </div>
                <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-1 text-xs font-bold text-slate-600">
                    <?= count($offices) ?> Active Location<?= count($offices) === 1 ? '' : 's' ?>
                </span>
            </div>
        </div>

        <div class="divide-y divide-slate-100">

            <?php if (!$staffRows): ?>

                <div class="p-8 text-center text-slate-500">
                    No active Management Assistant / Assistant Instructor accounts found.
                </div>

            <?php else: ?>

                <?php foreach ($staffRows as $row): ?>
                    <?php
                        $sid = (string)$row['staff_id'];
                        $fullName = trim($row['first_name'].' '.$row['last_name']);
                        $current = $assignments[$sid] ?? [];
                    ?>

                    <form method="post"
                          action="actions/office_assignment.php"
                          class="p-4 sm:p-5">

                        <input type="hidden" name="staff_id"
                               value="<?= e2($sid) ?>">

                        <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

                            <div class="xl:col-span-3">
                                <div class="font-bold text-slate-900">
                                    <?= e2($fullName) ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-1">
                                    Staff ID: <?= e2($sid) ?>
                                    <?php if (!empty($row['service_id'])): ?>
                                        · Service ID: <?= e2($row['service_id']) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="text-xs text-indigo-600 font-semibold mt-1">
                                    <?= e2($row['position']) ?>
                                </div>
                            </div>

                            <div class="xl:col-span-9">

                                <div class="grid gap-3"
                                     style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">

                                <?php foreach ($offices as $office): ?>
                                    <?php $oid = (int)$office['id']; ?>

                                    <label class="flex items-start gap-3 rounded-xl
                                                  border border-slate-200 p-3 min-h-[76px]
                                                  hover:bg-slate-50 hover:border-indigo-200 cursor-pointer transition">

                                        <input type="checkbox"
                                               name="office_ids[]"
                                               value="<?= $oid ?>"
                                               class="mt-1 rounded border-slate-300"
                                               <?= in_array($oid, $current, true) ? 'checked' : '' ?>>

                                        <span>
                                            <span class="block text-sm font-semibold text-slate-800">
                                                <?= e2($office['office_name']) ?>
                                            </span>
                                            <span class="block text-xs text-slate-400 mt-0.5">
                                                <?= e2($office['office_type']) ?>
                                            </span>
                                        </span>

                                    </label>
                                <?php endforeach; ?>
                                </div>

                                <div class="mt-4 flex justify-end">
                                    <button type="submit"
                                            class="w-full sm:w-auto min-w-[180px] rounded-xl bg-indigo-600 hover:bg-indigo-700
                                                   text-white px-5 py-3 text-sm font-bold transition">
                                        Save Assignment
                                    </button>
                                </div>

                            </div>

                        </div>

                    </form>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>
    </div>

    <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
        <strong>Security:</strong>
        This page is Admin-only. Instructor → Lab assignments continue to use
        the existing <code>instructor_labs</code> permission system.
    </div>

</div>

<?php require 'include/footer.php'; ?>
