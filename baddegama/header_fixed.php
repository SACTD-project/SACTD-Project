<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Equipment Management';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | NVTI Baddegama</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .nav a {
            font-size: .9rem;
        }

        .card {
            box-shadow: 0 6px 22px rgba(15, 23, 42, .06);
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen">

<nav class="bg-slate-950 text-white">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap gap-3 items-center justify-between">

        <a href="/baddegama/" class="font-bold text-lg">
            NVTI Baddegama
            <span class="text-emerald-400">| Equipment</span>
        </a>

        <div class="nav flex flex-wrap gap-1 items-center">

            <a class="px-3 py-2 hover:bg-slate-800 rounded"
               href="/baddegama/">
                Dashboard
            </a>

            <a class="px-3 py-2 hover:bg-slate-800 rounded"
               href="/baddegama/equipment.php">
                Equipment
            </a>

            <!-- Physical Laboratory Management -->
            <a class="px-3 py-2 hover:bg-slate-800 rounded"
               href="/baddegama/labs.php">
                Labs
            </a>

            <!-- Maintenance / Repair Management -->
            <a class="px-3 py-2 hover:bg-slate-800 rounded"
               href="/baddegama/maintenance.php">
                Maintenance
            </a>

            <?php if (bdg_is_admin()): ?>

                <!-- Course Management -->
                <a class="px-3 py-2 hover:bg-slate-800 rounded"
                   href="/baddegama/courses.php">
                    Courses
                </a>

                <!-- Course -> Lab Assignment -->
                <a class="px-3 py-2 hover:bg-slate-800 rounded"
                   href="/baddegama/course_lab_assignment.php">
                    Course &amp; Labs
                </a>

                <!-- Instructor -> Course / Lab Assignment -->
                <a class="px-3 py-2 hover:bg-slate-800 rounded"
                   href="/baddegama/instructor_courses.php">
                    Instructors
                </a>

                <!-- Equipment Type Management -->
                <a class="px-3 py-2 hover:bg-slate-800 rounded"
                   href="/baddegama/types.php">
                    Types
                </a>

            <?php endif; ?>

            <span class="px-3 py-2 text-slate-300">
                <?= h($_SESSION['bdg_name'] ?? 'User') ?>
            </span>

            <a class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 rounded"
               href="/baddegama/logout.php">
                Logout
            </a>

        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto p-4 md:p-6">

<?php if (isset($_GET['msg'])): ?>
    <div class="mb-4 p-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800">
        <?= h($_GET['msg']) ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-800">
        <?= h($_GET['error']) ?>
    </div>
<?php endif; ?>
