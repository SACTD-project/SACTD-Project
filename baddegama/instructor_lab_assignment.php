<?php
/*
 * STEP 5
 * Instructor -> Course -> Lab Assignment
 *
 * Admin-only management page.
 * Existing instructor_courses table is used to determine
 * which courses each instructor is allowed to receive.
 *
 * This page does NOT replace instructor_courses.
 * It adds the physical lab assignment layer.
 */

require 'include/header.php';

$error = trim($_GET['error'] ?? '');
$msg   = trim($_GET['msg'] ?? '');

/*
 * Load active instructors.
 * The staff table contains both position and type.
 */
$instructors = [];
$q = $con->query("
    SELECT staff_id, service_id, first_name, last_name, position
    FROM staff
    WHERE status = 'active'
      AND position IN ('Instructor', 'Senior Instructor')
    ORDER BY first_name, last_name
");

if ($q) {
    while ($row = $q->fetch_assoc()) {
        $instructors[] = $row;
    }
}

/*
 * Load active courses.
 */
$courses = [];
$q = $con->query("
    SELECT course_no, course_name, nvq_level
    FROM course
    WHERE status = 'active'
    ORDER BY course_name
");

if ($q) {
    while ($row = $q->fetch_assoc()) {
        $courses[] = $row;
    }
}

/*
 * Load all active labs.
 */
$labs = [];
$q = $con->query("
    SELECT l.id, l.lab_code, l.lab_name, l.location,
           l.course_no,
           c.course_name
    FROM labs l
    LEFT JOIN course c ON c.course_no = l.course_no
    WHERE l.status = 'Active'
    ORDER BY l.lab_name
");

if ($q) {
    while ($row = $q->fetch_assoc()) {
        $labs[] = $row;
    }
}

/*
 * Existing assignments.
 */
$assignments = [];
$q = $con->query("
    SELECT
        il.id,
        il.staff_id,
        il.course_no,
        il.lab_id,
        il.assigned_date,
        il.status,
        CONCAT(
            COALESCE(s.first_name,''), ' ',
            COALESCE(s.last_name,'')
        ) AS instructor_name,
        s.position,
        c.course_name,
        c.nvq_level,
        l.lab_code,
        l.lab_name,
        l.location
    FROM instructor_labs il
    INNER JOIN staff s
        ON s.staff_id = il.staff_id
    INNER JOIN course c
        ON c.course_no = il.course_no
    INNER JOIN labs l
        ON l.id = il.lab_id
    WHERE il.status = 'active'
    ORDER BY c.course_name, l.lab_name, instructor_name
");

if ($q) {
    while ($row = $q->fetch_assoc()) {
        $assignments[] = $row;
    }
}

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
?>

<div class="max-w-7xl mx-auto">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-slate-900">
            Instructor → Course → Lab Assignment
        </h1>

        <p class="text-slate-500 mt-1">
            Assign each Instructor or Senior Instructor to the physical
            laboratory they manage.
        </p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50
                    text-red-700 px-4 py-3">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <?php if ($msg !== ''): ?>
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50
                    text-emerald-700 px-4 py-3">
            <?= e($msg) ?>
        </div>
    <?php endif; ?>

    <!-- FLOW -->
    <div class="bg-white rounded-2xl shadow p-5 mb-6">
        <div class="text-sm font-semibold text-slate-700 mb-3">
            Access Flow
        </div>

        <div class="grid md:grid-cols-4 gap-3 text-sm">
            <div class="rounded-xl bg-blue-50 border border-blue-100 p-4">
                <div class="font-bold text-blue-900">1. Course</div>
                <div class="text-blue-700 mt-1">ICT Technician L4</div>
            </div>

            <div class="rounded-xl bg-indigo-50 border border-indigo-100 p-4">
                <div class="font-bold text-indigo-900">2. Lab</div>
                <div class="text-indigo-700 mt-1">Baddegama / Gothatuwa</div>
            </div>

            <div class="rounded-xl bg-emerald-50 border border-emerald-100 p-4">
                <div class="font-bold text-emerald-900">3. Instructor</div>
                <div class="text-emerald-700 mt-1">Instructor / Senior Instructor</div>
            </div>

            <div class="rounded-xl bg-amber-50 border border-amber-100 p-4">
                <div class="font-bold text-amber-900">4. Equipment</div>
                <div class="text-amber-700 mt-1">Only assigned lab equipment</div>
            </div>
        </div>
    </div>

    <!-- ADD ASSIGNMENT -->
    <div class="bg-white rounded-2xl shadow p-6 mb-6">

        <h2 class="text-xl font-bold text-slate-900">
            Assign Instructor to Lab
        </h2>

        <p class="text-sm text-slate-500 mt-1 mb-5">
            The selected instructor must already be assigned to the selected course.
        </p>

        <form method="post" action="actions/instructor_lab_action.php"
              class="grid lg:grid-cols-4 gap-4 items-end">

            <input type="hidden" name="action" value="assign">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Course
                </label>

                <select name="course_no" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="">-- Select Course --</option>

                    <?php foreach ($courses as $course): ?>
                        <option value="<?= e($course['course_no']) ?>">
                            <?= e($course['course_name']) ?>
                            (<?= e($course['course_no']) ?> • L<?= (int)$course['nvq_level'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Laboratory
                </label>

                <select name="lab_id" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">

                    <option value="">-- Select Lab --</option>

                    <?php foreach ($labs as $lab): ?>
                        <option value="<?= (int)$lab['id'] ?>">
                            <?= e($lab['lab_name']) ?>
                            [<?= e($lab['lab_code']) ?>]
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Instructor
                </label>

                <select name="staff_id" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">

                    <option value="">-- Select Instructor --</option>

                    <?php foreach ($instructors as $staff): ?>
                        <option value="<?= e($staff['staff_id']) ?>">
                            <?= e(trim($staff['first_name'].' '.$staff['last_name'])) ?>
                            — <?= e($staff['position']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <button type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700
                           text-white px-5 py-3 rounded-lg font-semibold">
                + Assign Lab
            </button>

        </form>

        <div class="mt-4 text-xs text-slate-500">
            Example:
            <strong>ICT Technician L4</strong> →
            <strong>ICT Baddegama LAB</strong> →
            <strong>M.W.S. Prasadika</strong>
        </div>

    </div>

    <!-- CURRENT ASSIGNMENTS -->
    <div class="bg-white rounded-2xl shadow overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-200">
            <h2 class="text-xl font-bold text-slate-900">
                Current Instructor / Lab Assignments
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                <?= count($assignments) ?> active assignment(s)
            </p>
        </div>

        <?php if ($assignments): ?>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-950 text-white">
                        <tr>
                            <th class="text-left px-4 py-3">#</th>
                            <th class="text-left px-4 py-3">Instructor</th>
                            <th class="text-left px-4 py-3">Course</th>
                            <th class="text-left px-4 py-3">Laboratory</th>
                            <th class="text-left px-4 py-3">Location</th>
                            <th class="text-center px-4 py-3">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                    <?php foreach ($assignments as $i => $row): ?>

                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3 text-slate-400">
                                <?= $i + 1 ?>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">
                                    <?= e($row['instructor_name']) ?>
                                </div>

                                <div class="text-xs text-slate-500">
                                    <?= e($row['staff_id']) ?>
                                    • <?= e($row['position']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-medium">
                                    <?= e($row['course_name']) ?>
                                </div>

                                <div class="text-xs text-slate-500">
                                    <?= e($row['course_no']) ?>
                                    • L<?= (int)$row['nvq_level'] ?>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-semibold text-indigo-700">
                                    <?= e($row['lab_name']) ?>
                                </div>

                                <div class="text-xs text-slate-500">
                                    <?= e($row['lab_code']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                <?= e($row['location']) ?>
                            </td>

                            <td class="px-4 py-3 text-center">

                                <form method="post"
                                      action="actions/instructor_lab_action.php"
                                      onsubmit="return confirm('Remove this instructor lab assignment?');">

                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="id"
                                           value="<?= (int)$row['id'] ?>">

                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700
                                                   text-white px-3 py-2 rounded-lg
                                                   text-xs font-semibold">
                                        Remove
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="p-10 text-center text-slate-500">
                No instructor-lab assignments yet.
            </div>

        <?php endif; ?>

    </div>

</div>

<?php require 'include/footer.php'; ?>
