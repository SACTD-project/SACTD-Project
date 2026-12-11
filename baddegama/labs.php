<?php
$pageTitle = 'Labs Management';

require 'include/auth.php';
bdg_require_admin();
require 'include/header.php';

function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$labs = [];
$courses = [];
$error = '';
$message = '';

$result = $con->query("
    SELECT
        l.id,
        l.lab_code,
        l.lab_name,
        l.course_no,
        l.location,
        l.description,
        l.status,
        l.created_at,
        c.course_name,
        c.nvq_level,
        (
            SELECT COUNT(*)
            FROM equipment e
            WHERE e.lab_id = l.id
        ) AS equipment_count
    FROM labs l
    LEFT JOIN course c ON c.course_no = l.course_no
    ORDER BY l.status = 'Active' DESC, l.lab_name ASC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
    }
} else {
    $error = $con->error;
}

$result = $con->query("
    SELECT course_no, course_name, nvq_level, course_type
    FROM course
    WHERE status = 'active'
    ORDER BY course_name ASC
");

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

$message = trim($_GET['message'] ?? '');
$errorFromUrl = trim($_GET['error'] ?? '');
if ($errorFromUrl !== '') $error = $errorFromUrl;
?>

<div class="max-w-7xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">Labs Management</h1>
            <p class="text-slate-500 mt-1">
                Create and manage physical laboratories used by NVTI Baddegama courses.
            </p>
        </div>

        <a href="lab_add.php"
           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700
                  text-white px-5 py-3 rounded-lg font-semibold">
            <span class="text-lg">+</span> Add New Lab
        </a>
    </div>

    <?php if ($message): ?>
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Total Labs</div>
            <div class="text-3xl font-bold text-slate-900 mt-2"><?= count($labs) ?></div>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Active Labs</div>
            <div class="text-3xl font-bold text-emerald-600 mt-2">
                <?= count(array_filter($labs, fn($x) => $x['status'] === 'Active')) ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Mapped Labs</div>
            <div class="text-3xl font-bold text-indigo-600 mt-2">
                <?= count(array_filter($labs, fn($x) => !empty($x['course_no']))) ?>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Laboratory List</h2>
                <p class="text-sm text-slate-500">Course → Lab → Equipment relationship</p>
            </div>

            <a href="course_lab_assignment.php"
               class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
                Course &amp; Lab Assignment →
            </a>
        </div>

        <?php if (!$labs): ?>

            <div class="p-12 text-center text-slate-500">
                No laboratories found.
                <div class="mt-3">
                    <a href="lab_add.php" class="text-indigo-600 font-semibold">Create the first lab</a>
                </div>
            </div>

        <?php else: ?>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-slate-950 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Lab</th>
                        <th class="px-4 py-3 text-left">Assigned Course</th>
                        <th class="px-4 py-3 text-left">Location</th>
                        <th class="px-4 py-3 text-center">Equipment</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($labs as $i => $lab): ?>

                    <tr class="border-b border-slate-200 hover:bg-slate-50 align-top">

                        <td class="px-4 py-4 text-slate-500"><?= $i + 1 ?></td>

                        <td class="px-4 py-4 min-w-[220px]">
                            <div class="font-bold text-slate-900"><?= e($lab['lab_name']) ?></div>
                            <div class="text-xs text-slate-500 mt-1">
                                <?= e($lab['lab_code']) ?>
                            </div>
                        </td>

                        <td class="px-4 py-4 min-w-[260px]">
                            <?php if (!empty($lab['course_no'])): ?>
                                <div class="font-semibold text-slate-900">
                                    <?= e($lab['course_name'] ?: 'Course') ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-1">
                                    <?= e($lab['course_no']) ?>
                                    <?php if ($lab['nvq_level'] !== null): ?>
                                        • NVQ L<?= (int)$lab['nvq_level'] ?>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <span class="text-amber-600 font-semibold">Not assigned</span>
                            <?php endif; ?>
                        </td>

                        <td class="px-4 py-4">
                            <?= e($lab['location'] ?: '-') ?>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <span class="inline-flex min-w-10 justify-center px-3 py-1
                                         rounded-full bg-slate-100 font-bold">
                                <?= (int)$lab['equipment_count'] ?>
                            </span>
                        </td>

                        <td class="px-4 py-4 text-center">
                            <?php if ($lab['status'] === 'Active'): ?>
                                <span class="inline-flex px-3 py-1 rounded-full
                                             bg-emerald-100 text-emerald-700 font-semibold">
                                    Active
                                </span>
                            <?php else: ?>
                                <span class="inline-flex px-3 py-1 rounded-full
                                             bg-slate-200 text-slate-600 font-semibold">
                                    Inactive
                                </span>
                            <?php endif; ?>
                        </td>

                        <td class="px-4 py-4">
                            <div class="flex flex-wrap justify-center gap-2">

                                <a href="lab_edit.php?id=<?= (int)$lab['id'] ?>"
                                   class="bg-indigo-600 hover:bg-indigo-700 text-white
                                          px-3 py-2 rounded-lg text-xs font-semibold">
                                    Edit
                                </a>

                                <?php if ($lab['status'] === 'Active'): ?>

                                    <form method="post"
                                          action="actions/lab_action.php"
                                          onsubmit="return confirm('Set this laboratory to Inactive?');">

                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?= (int)$lab['id'] ?>">
                                        <input type="hidden" name="status" value="Inactive">

                                        <button type="submit"
                                                class="bg-amber-500 hover:bg-amber-600 text-white
                                                       px-3 py-2 rounded-lg text-xs font-semibold">
                                            Disable
                                        </button>
                                    </form>

                                <?php else: ?>

                                    <form method="post"
                                          action="actions/lab_action.php">

                                        <input type="hidden" name="action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?= (int)$lab['id'] ?>">
                                        <input type="hidden" name="status" value="Active">

                                        <button type="submit"
                                                class="bg-emerald-600 hover:bg-emerald-700 text-white
                                                       px-3 py-2 rounded-lg text-xs font-semibold">
                                            Activate
                                        </button>
                                    </form>

                                <?php endif; ?>

                                <a href="equipment/index.php?lab_id=<?= (int)$lab['id'] ?>"
                                   class="bg-slate-700 hover:bg-slate-800 text-white
                                          px-3 py-2 rounded-lg text-xs font-semibold">
                                    Equipment
                                </a>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php require 'include/footer.php'; ?>
