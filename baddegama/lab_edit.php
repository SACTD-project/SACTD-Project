<?php
$pageTitle = 'Edit Laboratory';

require 'include/auth.php';
require 'include/header.php';

function e($v) {
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: labs.php?error=' . urlencode('Invalid laboratory ID.'));
    exit;
}

$stmt = $con->prepare("
    SELECT id, lab_code, lab_name, course_no, location, description, status
    FROM labs
    WHERE id = ?
    LIMIT 1
");

if (!$stmt) die('Database Error: ' . e($con->error));

$stmt->bind_param('i', $id);
$stmt->execute();

$lab = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$lab) {
    header('Location: labs.php?error=' . urlencode('Laboratory not found.'));
    exit;
}

$courses = [];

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
?>

<div class="max-w-3xl mx-auto">

    <div class="mb-5">
        <a href="labs.php" class="text-indigo-600 hover:text-indigo-800 font-semibold text-sm">
            ← Back to Labs
        </a>

        <h1 class="text-3xl font-bold text-slate-900 mt-3">Edit Laboratory</h1>
        <p class="text-slate-500 mt-1">
            Update laboratory details and course mapping.
        </p>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">

        <form method="post" action="actions/lab_action.php" class="space-y-5">

            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= $id ?>">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Lab Code <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="lab_code"
                       required
                       maxlength="20"
                       value="<?= e($lab['lab_code']) ?>"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2.5 uppercase">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Lab Name <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="lab_name"
                       required
                       maxlength="100"
                       value="<?= e($lab['lab_name']) ?>"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Assigned Course
                </label>

                <select name="course_no"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5">

                    <option value="">-- Not assigned --</option>

                    <?php foreach ($courses as $course): ?>

                        <option value="<?= e($course['course_no']) ?>"
                            <?= (string)$course['course_no'] === (string)$lab['course_no'] ? 'selected' : '' ?>>

                            <?= e($course['course_name']) ?>
                            (<?= e($course['course_no']) ?> • L<?= (int)$course['nvq_level'] ?>)

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Location
                </label>

                <input type="text"
                       name="location"
                       maxlength="150"
                       value="<?= e($lab['location']) ?>"
                       class="w-full border border-slate-300 rounded-lg px-3 py-2.5">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Description
                </label>

                <textarea name="description"
                          rows="4"
                          class="w-full border border-slate-300 rounded-lg px-3 py-2.5"><?= e($lab['description']) ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Status
                </label>

                <select name="status"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5">

                    <option value="Active" <?= $lab['status'] === 'Active' ? 'selected' : '' ?>>
                        Active
                    </option>

                    <option value="Inactive" <?= $lab['status'] === 'Inactive' ? 'selected' : '' ?>>
                        Inactive
                    </option>

                </select>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">

                <a href="labs.php"
                   class="px-5 py-2.5 bg-slate-200 hover:bg-slate-300 rounded-lg font-semibold">
                    Cancel
                </a>

                <button type="submit"
                        class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700
                               text-white rounded-lg font-semibold">
                    Save Changes
                </button>

            </div>

        </form>
    </div>
</div>

<?php require 'include/footer.php'; ?>
