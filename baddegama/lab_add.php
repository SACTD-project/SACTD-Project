<?php
$pageTitle = 'Add New Laboratory';
require 'include/header.php';

$error = trim($_GET['error'] ?? '');
$msg   = trim($_GET['msg'] ?? '');

$courses = $con->query("
    SELECT course_no, course_name, nvq_level
    FROM course
    WHERE status = 'active'
    ORDER BY course_name
");

$oldLabCode = htmlspecialchars($_GET['lab_code'] ?? '', ENT_QUOTES, 'UTF-8');
$oldLabName = htmlspecialchars($_GET['lab_name'] ?? '', ENT_QUOTES, 'UTF-8');
$oldLocation = htmlspecialchars($_GET['location'] ?? '', ENT_QUOTES, 'UTF-8');
$oldDescription = htmlspecialchars($_GET['description'] ?? '', ENT_QUOTES, 'UTF-8');
$oldCourse = htmlspecialchars($_GET['course_no'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<div class="max-w-4xl mx-auto">

    <div class="mb-5">
        <a href="labs.php" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium">
            ← Back to Labs
        </a>

        <h1 class="text-3xl font-bold text-slate-900 mt-3">
            Add New Laboratory
        </h1>

        <p class="text-slate-500 mt-1">
            Create a laboratory and optionally assign it to a course.
            One course can have multiple laboratories.
        </p>
    </div>

    <?php if ($error !== ''): ?>
        <div class="mb-5 rounded-xl border border-red-200 bg-red-50 text-red-700 px-4 py-3">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <?php if ($msg !== ''): ?>
        <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700 px-4 py-3">
            <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow p-6">

        <div class="mb-6 rounded-xl bg-blue-50 border border-blue-100 p-4">
            <div class="font-semibold text-blue-900">
                Multiple Labs per Course
            </div>
            <div class="text-sm text-blue-700 mt-1">
                The same course can be assigned to Lab 01, Lab 02, Lab 03, etc.
            </div>
        </div>

        <form method="post" action="actions/lab_action.php" class="space-y-5">

            <input type="hidden" name="action" value="create">

            <div>
                <label class="block font-semibold text-slate-800">
                    Lab Code <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="lab_code"
                    value="<?= $oldLabCode ?>"
                    maxlength="20"
                    required
                    placeholder="Example: ICT2"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1">
            </div>

            <div>
                <label class="block font-semibold text-slate-800">
                    Lab Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="lab_name"
                    value="<?= $oldLabName ?>"
                    maxlength="100"
                    required
                    placeholder="Example: ICT Lab Gothatuwa"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1">
            </div>

            <div>
                <label class="block font-semibold text-slate-800">
                    Assign Course
                </label>

                <select
                    name="course_no"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1">

                    <option value="">-- No Course / Assign Later --</option>

                    <?php if ($courses): ?>
                        <?php while ($course = $courses->fetch_assoc()): ?>
                            <option
                                value="<?= htmlspecialchars($course['course_no'], ENT_QUOTES, 'UTF-8') ?>"
                                <?= ($oldCourse === $course['course_no']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($course['course_name'], ENT_QUOTES, 'UTF-8') ?>
                                (<?= htmlspecialchars($course['course_no'], ENT_QUOTES, 'UTF-8') ?>
                                - L<?= (int)$course['nvq_level'] ?>)
                            </option>
                        <?php endwhile; ?>
                    <?php endif; ?>

                </select>
            </div>

            <div>
                <label class="block font-semibold text-slate-800">
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    value="<?= $oldLocation ?>"
                    maxlength="150"
                    placeholder="Example: NVTI Baddegama - Gothatuwa"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1">
            </div>

            <div>
                <label class="block font-semibold text-slate-800">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1"><?= $oldDescription ?></textarea>
            </div>

            <div>
                <label class="block font-semibold text-slate-800">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 mt-1">

                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>

                </select>
            </div>

            <div class="flex flex-wrap gap-3 pt-3">
                <button
                    type="submit"
                    class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold">
                    + Create Laboratory
                </button>

                <a
                    href="labs.php"
                    class="bg-slate-200 hover:bg-slate-300 text-slate-800 px-6 py-3 rounded-lg font-semibold">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<?php require 'include/footer.php'; ?>
