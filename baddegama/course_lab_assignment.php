<?php
/*
 * NVTI Baddegama
 * Course & Lab Assignment - FIXED
 *
 * Uses the existing database:
 * course
 * labs
 * equipment
 * instructor_courses
 * staff
 */

$pageTitle = 'Course & Lab Assignment';

require 'include/auth.php';
require 'include/header.php';

function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$courses = [];
$labs = [];
$instructors = [];
$assignments = [];
$dbError = '';

/* ---------------------------------------------------------
   ACTIVE COURSES
   Existing course.status = active
   --------------------------------------------------------- */
$result = $con->query("
    SELECT course_no, course_name, nvq_level, course_type, status
    FROM course
    WHERE status = 'active'
    ORDER BY course_name ASC
");

if ($result === false) {
    $dbError = 'Course query failed: ' . $con->error;
} else {
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row;
    }
}

/* ---------------------------------------------------------
   ACTIVE LABS
   Existing labs.status = Active
   --------------------------------------------------------- */
$result = $con->query("
    SELECT id, lab_code, lab_name, course_no, location, status
    FROM labs
    WHERE status = 'Active'
    ORDER BY lab_name ASC
");

if ($result === false) {
    $dbError = 'Lab query failed: ' . $con->error;
} else {
    while ($row = $result->fetch_assoc()) {
        $labs[] = $row;
    }
}

/* ---------------------------------------------------------
   INSTRUCTORS / SENIOR INSTRUCTORS
   --------------------------------------------------------- */
$result = $con->query("
    SELECT staff_id, first_name, last_name, position
    FROM staff
    WHERE status = 'active'
      AND position IN ('Instructor', 'Senior Instructor')
    ORDER BY first_name ASC, last_name ASC
");

if ($result === false) {
    $dbError = 'Staff query failed: ' . $con->error;
} else {
    while ($row = $result->fetch_assoc()) {
        $instructors[] = $row;
    }
}

/* ---------------------------------------------------------
   CURRENT INSTRUCTOR COURSE ASSIGNMENTS
   --------------------------------------------------------- */
$result = $con->query("
    SELECT
        ic.id,
        ic.staff_id,
        ic.course_no,
        ic.status,
        s.first_name,
        s.last_name,
        s.position
    FROM instructor_courses ic
    INNER JOIN staff s ON s.staff_id = ic.staff_id
    WHERE ic.status = 'active'
    ORDER BY s.first_name ASC, s.last_name ASC
");

if ($result === false) {
    $dbError = 'Instructor assignment query failed: ' . $con->error;
} else {
    while ($row = $result->fetch_assoc()) {
        $assignments[$row['course_no']][] = $row;
    }
}

/* ---------------------------------------------------------
   EQUIPMENT COUNTS BY LAB
   --------------------------------------------------------- */
$equipmentCounts = [];

$result = $con->query("
    SELECT lab_id, COUNT(*) AS total
    FROM equipment
    GROUP BY lab_id
");

if ($result !== false) {
    while ($row = $result->fetch_assoc()) {
        $equipmentCounts[(int)$row['lab_id']] = (int)$row['total'];
    }
}

$message = trim($_GET['message'] ?? '');
$error = trim($_GET['error'] ?? '');
?>

<div class="max-w-7xl mx-auto">

    <div class="flex flex-wrap justify-between items-center gap-4 mb-5">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Course &amp; Lab Assignment
            </h1>
            <p class="text-slate-500 mt-1">
                Assign each course to a physical laboratory and manage instructor access.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="labs.php"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold">
                Manage Labs
            </a>

            <a href="instructor_courses.php"
               class="bg-slate-800 hover:bg-slate-900 text-white px-5 py-3 rounded-lg font-semibold">
                Instructors
            </a>
        </div>
    </div>

    <?php if ($dbError !== ''): ?>
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <div class="font-bold">Database Error</div>
            <div class="text-sm mt-1"><?= e($dbError) ?></div>
        </div>
    <?php endif; ?>

    <?php if ($message !== ''): ?>
        <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl p-4">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="mb-5 bg-red-50 border border-red-200 text-red-700 rounded-xl p-4">
            <?= e($error) ?>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-5">

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Active Courses</div>
            <div class="text-3xl font-bold text-slate-900 mt-2">
                <?= count($courses) ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Active Labs</div>
            <div class="text-3xl font-bold text-indigo-600 mt-2">
                <?= count($labs) ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Mapped Courses</div>
            <div class="text-3xl font-bold text-emerald-600 mt-2">
                <?php
                $mapped = 0;
                foreach ($courses as $c) {
                    foreach ($labs as $l) {
                        if ((string)$l['course_no'] === (string)$c['course_no']) {
                            $mapped++;
                            break;
                        }
                    }
                }
                echo $mapped;
                ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <div class="text-xs uppercase text-slate-500 font-semibold">Instructors</div>
            <div class="text-3xl font-bold text-blue-600 mt-2">
                <?= count($instructors) ?>
            </div>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-xl font-bold text-slate-900">All Active Courses</h2>
            <p class="text-sm text-slate-500 mt-1">
                Course → Lab → Equipment → Instructor access
            </p>
        </div>

        <?php if (!$courses): ?>

            <div class="p-10 text-center text-slate-500">
                No active courses found.
            </div>

        <?php else: ?>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-950 text-white">
                    <tr>
                        <th class="px-4 py-3 text-left">#</th>
                        <th class="px-4 py-3 text-left">Course</th>
                        <th class="px-4 py-3 text-left">Assigned Lab</th>
                        <th class="px-4 py-3 text-center">Equipment</th>
                        <th class="px-4 py-3 text-left">Instructor(s)</th>
                        <th class="px-4 py-3 text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php $no = 1; ?>

                <?php foreach ($courses as $course): ?>

                    <?php
                    $courseLab = null;

                    foreach ($labs as $lab) {
                        if ((string)$lab['course_no'] === (string)$course['course_no']) {
                            $courseLab = $lab;
                            break;
                        }
                    }
                    ?>

                    <tr class="border-b border-slate-200 hover:bg-slate-50 align-top">

                        <td class="px-4 py-4 text-slate-500">
                            <?= $no++ ?>
                        </td>

                        <td class="px-4 py-4 min-w-[260px]">

                            <div class="font-bold text-slate-900">
                                <?= e($course['course_name']) ?>
                            </div>

                            <div class="text-xs text-slate-500 mt-1">
                                <?= e($course['course_no']) ?>
                                • NVQ L<?= (int)$course['nvq_level'] ?>
                                • <?= e($course['course_type']) ?>
                            </div>

                        </td>

                        <td class="px-4 py-4 min-w-[220px]">

                            <?php if ($courseLab): ?>

                                <div class="font-semibold text-slate-900">
                                    <?= e($courseLab['lab_name']) ?>
                                </div>

                                <div class="text-xs text-slate-500 mt-1">
                                    <?= e($courseLab['lab_code']) ?>
                                    • <?= e($courseLab['location']) ?>
                                </div>

                            <?php else: ?>

                                <span class="inline-flex px-3 py-1 rounded-full
                                             bg-amber-50 text-amber-700 font-semibold">
                                    Not assigned
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-4 py-4 text-center">

                            <?php
                            $equipmentTotal = $courseLab
                                ? ($equipmentCounts[(int)$courseLab['id']] ?? 0)
                                : 0;
                            ?>

                            <span class="inline-flex min-w-10 justify-center
                                         px-3 py-1 rounded-full bg-slate-100
                                         text-slate-800 font-bold">
                                <?= $equipmentTotal ?>
                            </span>

                        </td>

                        <td class="px-4 py-4 min-w-[280px]">

                            <?php if (!empty($assignments[$course['course_no']])): ?>

                                <div class="space-y-2">

                                <?php foreach ($assignments[$course['course_no']] as $person): ?>

                                    <div class="flex items-center justify-between gap-2">

                                        <div>
                                            <div class="font-semibold text-slate-800">
                                                <?= e(trim($person['first_name'].' '.$person['last_name'])) ?>
                                            </div>

                                            <div class="text-xs text-slate-500">
                                                <?= e($person['position']) ?>
                                            </div>
                                        </div>

                                        <form method="post"
                                              action="actions/course_lab_assignment_action.php"
                                              onsubmit="return confirm('Remove this instructor from this course?');">

                                            <input type="hidden"
                                                   name="action"
                                                   value="remove_instructor">

                                            <input type="hidden"
                                                   name="id"
                                                   value="<?= (int)$person['id'] ?>">

                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-800 text-xs font-semibold">
                                                Remove
                                            </button>

                                        </form>

                                    </div>

                                <?php endforeach; ?>

                                </div>

                            <?php else: ?>

                                <span class="text-slate-400">
                                    No instructor assigned
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-4 py-4 text-center">

                            <button type="button"
                                    class="open-assignment bg-indigo-600 hover:bg-indigo-700
                                           text-white px-3 py-2 rounded-lg text-xs font-semibold"
                                    data-course-no="<?= e($course['course_no']) ?>"
                                    data-course-name="<?= e($course['course_name']) ?>"
                                    data-lab-id="<?= $courseLab ? (int)$courseLab['id'] : 0 ?>">

                                Assign / Update

                            </button>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php endif; ?>

    </div>

</div>


<!-- =========================================================
     ASSIGNMENT MODAL
     ========================================================= -->

<div id="assignmentModal"
     class="hidden fixed inset-0 z-50 bg-slate-950/60 items-center justify-center p-4">

    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">

        <div class="px-6 py-5 border-b">
            <h3 class="text-xl font-bold text-slate-900">
                Course Assignment
            </h3>

            <p id="modalCourse"
               class="text-sm text-slate-500 mt-1">
            </p>
        </div>

        <form method="post"
              action="actions/course_lab_assignment_action.php"
              class="p-6 space-y-5">

            <input type="hidden"
                   name="action"
                   value="assign">

            <input type="hidden"
                   name="course_no"
                   id="modalCourseNo">

            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Laboratory
                </label>

                <select name="lab_id"
                        id="modalLab"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5">

                    <option value="0">-- Not assigned --</option>

                    <?php foreach ($labs as $lab): ?>

                        <option value="<?= (int)$lab['id'] ?>">

                            <?= e($lab['lab_name']) ?>
                            (<?= e($lab['lab_code']) ?>)

                            <?php if (!empty($lab['course_no'])): ?>
                                • Assigned
                            <?php endif; ?>

                        </option>

                    <?php endforeach; ?>

                </select>

                <p class="text-xs text-slate-500 mt-1">
                    A laboratory can be mapped to one course.
                </p>

            </div>

            <div>

                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Add Instructor / Senior Instructor
                </label>

                <select name="staff_id"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5">

                    <option value="">
                        -- Do not add instructor --
                    </option>

                    <?php foreach ($instructors as $person): ?>

                        <option value="<?= e($person['staff_id']) ?>">

                            <?= e(trim($person['first_name'].' '.$person['last_name'])) ?>
                            — <?= e($person['position']) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="flex justify-end gap-2 pt-4 border-t">

                <button type="button"
                        id="closeAssignment"
                        class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 rounded-lg font-semibold">
                    Cancel
                </button>

                <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700
                               text-white rounded-lg font-semibold">
                    Save
                </button>

            </div>

        </form>

    </div>

</div>


<script>
(function () {

    var modal = document.getElementById('assignmentModal');
    var courseNo = document.getElementById('modalCourseNo');
    var courseText = document.getElementById('modalCourse');
    var lab = document.getElementById('modalLab');
    var close = document.getElementById('closeAssignment');

    document.querySelectorAll('.open-assignment').forEach(function (button) {

        button.addEventListener('click', function () {

            courseNo.value = button.getAttribute('data-course-no') || '';
            courseText.textContent =
                (button.getAttribute('data-course-name') || '') +
                ' • ' +
                courseNo.value;

            lab.value = button.getAttribute('data-lab-id') || '0';

            modal.classList.remove('hidden');
            modal.classList.add('flex');

        });

    });

    close.addEventListener('click', function () {

        modal.classList.add('hidden');
        modal.classList.remove('flex');

    });

    modal.addEventListener('click', function (event) {

        if (event.target === modal) {

            modal.classList.add('hidden');
            modal.classList.remove('flex');

        }

    });

})();
</script>

<?php require 'include/footer.php'; ?>
