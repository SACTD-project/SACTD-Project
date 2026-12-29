<?php
/**
 * NVTI Baddegama - Event Management Backend
 * Structure / Mysqli Method (No PDO)
 * 
 * Features:
 * - All events listed below in a clean full-width table
 * - Instant Show / Hide toggle to control visibility on the public website
 * - Centered large popup modal for Adding and Editing events
 * - Image uploads stored in admin/upload/
 */
include_once('../include/header.php');
include('../../include/connection.php');
// require_once __DIR__ . '/../../include/connection.php';

$uploadDir = __DIR__ . '/../upload/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$message = '';
$messageType = '';

// Helper function to upload an image safely
function uploadImage($fileKey, $targetDir) {
    if (!isset($_FILES[$fileKey]) || $_FILES[$fileKey]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $fileInfo = pathinfo($_FILES[$fileKey]['name']);
    $ext = strtolower($fileInfo['extension'] ?? '');
    
    if (!in_array($ext, $allowed)) {
        return false;
    }
    
    $newName = uniqid('evt_' . $fileKey . '_', true) . '.' . $ext;
    $destination = $targetDir . $newName;
    
    if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $destination)) {
        return $newName;
    }
    return false;
}

// 1. Handle Visibility Toggle (Instant Show / Hide)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'toggle_visibility') {
    $eventId = (int)$_POST['event_id'];
    $currentStatus = (int)$_POST['current_status'];
    $newStatus = ($currentStatus === 1) ? 0 : 1;
    
    $sql = "UPDATE events SET is_visible = '$newStatus' WHERE id = '$eventId'";
    if (mysqli_query($con, $sql)) {
        $message = ($newStatus === 1) ? "Event is now visible on the public website!" : "Event is now hidden from the public website.";
        $messageType = "success";
    } else {
        $message = "Error changing visibility: " . mysqli_error($con);
        $messageType = "error";
    }
}

// 2. Handle Event Deletion
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $deleteId = (int)$_POST['event_id'];
    
    $selQuery = "SELECT main_image, sub_image1, sub_image2, sub_image3 FROM events WHERE id = '$deleteId'";
    $selRes = mysqli_query($con, $selQuery);
    
    if ($selRes && $row = mysqli_fetch_assoc($selRes)) {
        foreach (['main_image', 'sub_image1', 'sub_image2', 'sub_image3'] as $col) {
            if (!empty($row[$col])) {
                $file = $uploadDir . $row[$col];
                if (file_exists($file)) {
                    @unlink($file);
                }
            }
        }
    }
    
    $delSql = "DELETE FROM events WHERE id = '$deleteId'";
    if (mysqli_query($con, $delSql)) {
        $message = "Event deleted successfully!";
        $messageType = "success";
    } else {
        $message = "Database error while deleting: " . mysqli_error($con);
        $messageType = "error";
    }
}

// 3. Handle Update Event (EDIT)
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    $eventId = (int)$_POST['event_id'];
    $title = mysqli_real_escape_string($con, trim($_POST['title'] ?? ''));
    $eventDate = trim($_POST['event_date'] ?? '');
    $eventDateSql = $eventDate === '' ? 'NULL' : "'" . mysqli_real_escape_string($con, $eventDate) . "'";
    $location = mysqli_real_escape_string($con, trim($_POST['location'] ?? ''));
    $description = mysqli_real_escape_string($con, trim($_POST['description'] ?? ''));
    $is_visible = isset($_POST['is_visible']) ? (int)$_POST['is_visible'] : 1;

    if (empty($title) || empty($location) || empty($description)) {
        $message = "Please fill in all required fields (Title, Location, Description).";
        $messageType = "error";
    } else {
        $selQuery = "SELECT * FROM events WHERE id = '$eventId'";
        $selRes = mysqli_query($con, $selQuery);
        $current = ($selRes) ? mysqli_fetch_assoc($selRes) : null;

        if ($current) {
            $mainImg = $current['main_image'];
            if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
                $newMain = uploadImage('main_image', $uploadDir);
                if ($newMain) {
                    if (!empty($current['main_image']) && file_exists($uploadDir . $current['main_image'])) {
                        @unlink($uploadDir . $current['main_image']);
                    }
                    $mainImg = $newMain;
                }
            }

            $subImg1 = $current['sub_image1'];
            if (isset($_FILES['sub_image1']) && $_FILES['sub_image1']['error'] === UPLOAD_ERR_OK) {
                $newSub1 = uploadImage('sub_image1', $uploadDir);
                if ($newSub1) {
                    if (!empty($current['sub_image1']) && file_exists($uploadDir . $current['sub_image1'])) {
                        @unlink($uploadDir . $current['sub_image1']);
                    }
                    $subImg1 = $newSub1;
                }
            }

            $subImg2 = $current['sub_image2'];
            if (isset($_FILES['sub_image2']) && $_FILES['sub_image2']['error'] === UPLOAD_ERR_OK) {
                $newSub2 = uploadImage('sub_image2', $uploadDir);
                if ($newSub2) {
                    if (!empty($current['sub_image2']) && file_exists($uploadDir . $current['sub_image2'])) {
                        @unlink($uploadDir . $current['sub_image2']);
                    }
                    $subImg2 = $newSub2;
                }
            }

            $subImg3 = $current['sub_image3'];
            if (isset($_FILES['sub_image3']) && $_FILES['sub_image3']['error'] === UPLOAD_ERR_OK) {
                $newSub3 = uploadImage('sub_image3', $uploadDir);
                if ($newSub3) {
                    if (!empty($current['sub_image3']) && file_exists($uploadDir . $current['sub_image3'])) {
                        @unlink($uploadDir . $current['sub_image3']);
                    }
                    $subImg3 = $newSub3;
                }
            }

            $mainImgEsc = mysqli_real_escape_string($con, $mainImg);
            $sub1Esc = !empty($subImg1) ? "'" . mysqli_real_escape_string($con, $subImg1) . "'" : "NULL";
            $sub2Esc = !empty($subImg2) ? "'" . mysqli_real_escape_string($con, $subImg2) . "'" : "NULL";
            $sub3Esc = !empty($subImg3) ? "'" . mysqli_real_escape_string($con, $subImg3) . "'" : "NULL";

            $updateSql = "UPDATE events SET 
                title = '$title', 
                event_date = $eventDateSql,
                location = '$location',
                description = '$description', 
                main_image = '$mainImgEsc', 
                sub_image1 = $sub1Esc, 
                sub_image2 = $sub2Esc, 
                sub_image3 = $sub3Esc, 
                is_visible = '$is_visible' 
                WHERE id = '$eventId'";

            if (mysqli_query($con, $updateSql)) {
                $message = "Event updated successfully!";
                $messageType = "success";
            } else {
                $message = "Error updating event: " . mysqli_error($con);
                $messageType = "error";
            }
        }
    }
}

// 4. Handle Add Event
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $title = mysqli_real_escape_string($con, trim($_POST['title'] ?? ''));
    $eventDate = trim($_POST['event_date'] ?? '');
    $eventDateSql = $eventDate === '' ? 'NULL' : "'" . mysqli_real_escape_string($con, $eventDate) . "'";
    $location = mysqli_real_escape_string($con, trim($_POST['location'] ?? ''));
    $description = mysqli_real_escape_string($con, trim($_POST['description'] ?? ''));
    $is_visible = isset($_POST['is_visible']) ? (int)$_POST['is_visible'] : 1;

    if (empty($title) || empty($location) || empty($description)) {
        $message = "Please fill in all required fields (Title, Location, Description).";
        $messageType = "error";
    } elseif (!isset($_FILES['main_image']) || $_FILES['main_image']['error'] !== UPLOAD_ERR_OK) {
        $message = "Please upload the main Big Image for this event.";
        $messageType = "error";
    } else {
        $mainImg = uploadImage('main_image', $uploadDir);
        if ($mainImg === false) {
            $message = "Invalid image file for Main Image. Supported: JPG, PNG, WEBP, GIF.";
            $messageType = "error";
        } else {
            $subImg1 = uploadImage('sub_image1', $uploadDir);
            $subImg2 = uploadImage('sub_image2', $uploadDir);
            $subImg3 = uploadImage('sub_image3', $uploadDir);

            $mainImgEsc = mysqli_real_escape_string($con, $mainImg);
            $sub1Esc = !empty($subImg1) ? "'" . mysqli_real_escape_string($con, $subImg1) . "'" : "NULL";
            $sub2Esc = !empty($subImg2) ? "'" . mysqli_real_escape_string($con, $subImg2) . "'" : "NULL";
            $sub3Esc = !empty($subImg3) ? "'" . mysqli_real_escape_string($con, $subImg3) . "'" : "NULL";

            $insertSql = "INSERT INTO events (title, event_date, location, description, main_image, sub_image1, sub_image2, sub_image3, is_visible) 
                          VALUES ('$title', $eventDateSql, '$location', '$description', '$mainImgEsc', $sub1Esc, $sub2Esc, $sub3Esc, '$is_visible')";

            if (mysqli_query($con, $insertSql)) {
                $message = "Event added successfully!";
                $messageType = "success";
            } else {
                $message = "Error inserting event into database: " . mysqli_error($con);
                $messageType = "error";
            }
        }
    }
}

// 5. Fetch all events for management table (Structure Method)
$listSql = "SELECT * FROM events ORDER BY event_date DESC, id DESC";
$listRes = mysqli_query($con, $listSql);
$allEvents = [];
if ($listRes) {
    while ($row = mysqli_fetch_assoc($listRes)) {
        $allEvents[] = $row;
    }
}

$current_page = 'event_admin.php';
?>
<!--<!DOCTYPE html>-->
<!--<html lang="en">-->
<!--<head>-->
<!--    <meta charset="UTF-8">-->
<!--    <meta name="viewport" content="width=device-width, initial-scale=1.0">-->
<!--    <title>Event Management Dashboard | NVTI Baddegama</title>-->
<!--    <link rel="icon" href="../../images/logo/NVTI_logo.png" type="image/png">-->

    <!-- Tailwind CSS CDN -->
<!--    <script src="https://cdn.tailwindcss.com"></script>-->
<!--    <script>-->
<!--        tailwind.config = {-->
<!--            theme: {-->
<!--                extend: {-->
<!--                    colors: {-->
<!--                        primary: '#7c1c20',-->
<!--                    }-->
<!--                }-->
<!--            }-->
<!--        }-->
<!--    </script>-->
    <!-- Flowbite CSS -->
<!--    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.2.1/flowbite.min.css" rel="stylesheet" />-->
<!--    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">-->
    <!-- Custom styling -->
<!--    <link rel="stylesheet" href="../../css/event_style.css">-->
<!--</head>-->
<body class="bg-gray-100 text-gray-800 min-h-screen flex flex-col">

    <!-- Main Container (Full Width Layout) -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 py-8">

        <!-- Top Header & Action Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center bg-white p-5 rounded-2xl border border-gray-200 shadow-sm mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2.5">
                    <i class="fa-solid fa-calendar-days text-primary"></i> Events Management
                </h1>
                <p class="text-xs text-gray-500 mt-1">Manage, add, update, and publish events for NVTI Baddegama</p>
            </div>

            <!-- Header Action Buttons -->
            <div class="flex items-center gap-3">
                <a href="../../pages/events.php" target="_blank"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-semibold px-4 py-2.5 rounded-xl border border-gray-300 transition duration-200">
                    <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                    <span>View Public Page</span>
                </a>
                
                <button type="button" onclick="openAddModal()" 
                        class="inline-flex items-center gap-2 bg-[#7c1c20] hover:bg-[#601518] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-md transition duration-200 cursor-pointer">
                    <i class="fa-solid fa-plus text-xs"></i>
                    <span>Add New Event</span>
                </button>
            </div>
        </div>

        <!-- Notification Banner -->
        <?php if ($message): ?>
            <div class="mb-6 p-4 rounded-xl flex items-center justify-between <?php echo $messageType === 'success' ? 'bg-green-50 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200'; ?>">
                <div class="flex items-center gap-3">
                    <i class="fa-solid <?php echo $messageType === 'success' ? 'fa-circle-check text-green-600 text-lg' : 'fa-triangle-exclamation text-red-600 text-lg'; ?>"></i>
                    <span class="font-medium text-sm"><?php echo htmlspecialchars($message); ?></span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-gray-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        <?php endif; ?>

        <!-- ALL EVENTS DISPLAYED BELOW (Clean Full-Width Table) -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex items-center justify-between bg-gray-50/50">
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-gray-800 text-lg">All Events</h2>
                    <span class="bg-gray-200 text-gray-700 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                        <?php echo count($allEvents); ?> Total
                    </span>
                </div>
            </div>

            <?php if (!empty($allEvents)): ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-xs font-semibold uppercase text-gray-600 tracking-wider">
                                <th class="py-3.5 px-4 w-24">Main Photo</th>
                                <th class="py-3.5 px-4 w-32">Date</th>
                                <th class="py-3.5 px-4">Event Details</th>
                                <th class="py-3.5 px-4 w-32 text-center">Sub Photos</th>
                                <th class="py-3.5 px-4 w-36 text-center">Public Status</th>
                                <th class="py-3.5 px-4 w-36 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm">
                            <?php foreach ($allEvents as $ev): 
                                $formattedDate = !empty($ev['event_date'])
                                    ? (new DateTime($ev['event_date']))->format('M d, Y')
                                    : 'Date not provided';
                                
                                $mainImgUrl = (!empty($ev['main_image']) && file_exists($uploadDir . $ev['main_image'])) 
                                    ? '../upload/' . htmlspecialchars($ev['main_image']) 
                                    : ((!empty($ev['main_image']) && file_exists(__DIR__ . '/../../uploads/events/' . $ev['main_image']))
                                        ? '../../uploads/events/' . htmlspecialchars($ev['main_image'])
                                        : (strpos($ev['main_image'], 'img/') === 0
                                            ? '../../assets/' . htmlspecialchars($ev['main_image'])
                                            : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=200&auto=format&fit=crop&q=80'));

                                // Count valid sub-images
                                $subImgCount = 0;
                                for ($s = 1; $s <= 3; $s++) {
                                    if (!empty($ev["sub_image{$s}"])) $subImgCount++;
                                }

                                $isVisible = !isset($ev['is_visible']) || $ev['is_visible'] == 1;

                                // JSON payload for instant edit modal population
                                $eventJson = htmlspecialchars(json_encode([
                                    'id' => $ev['id'],
                                    'title' => $ev['title'],
                                    'event_date' => $ev['event_date'],
                                    'location' => $ev['location'],
                                    'description' => $ev['description'],
                                    'main_image' => $ev['main_image'],
                                    'sub_image1' => $ev['sub_image1'],
                                    'sub_image2' => $ev['sub_image2'],
                                    'sub_image3' => $ev['sub_image3'],
                                    'is_visible' => $isVisible ? 1 : 0
                                ]), ENT_QUOTES, 'UTF-8');
                            ?>
                                <tr class="hover:bg-gray-50/80 transition <?php echo !$isVisible ? 'bg-gray-50/50 opacity-75' : ''; ?>">
                                    <!-- Main Thumbnail -->
                                    <td class="py-3.5 px-4 align-top">
                                        <div class="w-20 h-16 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-xs">
                                            <img src="<?php echo $mainImgUrl; ?>" alt="Thumb" class="w-full h-full object-cover">
                                        </div>
                                    </td>

                                    <!-- Date Badge -->
                                    <td class="py-3.5 px-4 align-top">
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-red-50 text-[#7c1c20] rounded-lg text-xs font-semibold border border-red-100">
                                            <i class="fa-regular fa-calendar"></i>
                                            <span><?php echo $formattedDate; ?></span>
                                        </div>
                                    </td>

                                    <!-- Title & Description -->
                                    <td class="py-3.5 px-4 align-top">
                                        <h3 class="font-bold text-gray-900 text-base mb-1">
                                            <?php echo htmlspecialchars($ev['title']); ?>
                                        </h3>
                                        <p class="text-xs text-gray-600 line-clamp-2 leading-relaxed">
                                            <?php echo htmlspecialchars($ev['description']); ?>
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1"><?php echo htmlspecialchars($ev['location']); ?></p>
                                    </td>

                                    <!-- Sub Images Count -->
                                    <td class="py-3.5 px-4 align-top text-center">
                                        <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full font-medium <?php echo $subImgCount > 0 ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-gray-100 text-gray-500'; ?>">
                                            <i class="fa-regular fa-images"></i>
                                            <span><?php echo $subImgCount; ?> / 3</span>
                                        </span>
                                    </td>

                                    <!-- Visibility Status (Show / Hide Badge) -->
                                    <td class="py-3.5 px-4 align-top text-center">
                                        <?php if ($isVisible): ?>
                                            <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full font-semibold bg-green-50 text-green-700 border border-green-200">
                                                <i class="fa-solid fa-circle-check text-green-500 text-[10px]"></i> Public (Shown)
                                            </span>
                                        <?php else: ?>
                                            <span class="inline-flex items-center gap-1 text-xs px-2.5 py-1 rounded-full font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                <i class="fa-solid fa-eye-slash text-amber-500 text-[10px]"></i> Hidden (Draft)
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <!-- Actions: Toggle Visibility, Edit, Delete -->
                                    <td class="py-3.5 px-4 align-top text-center">
                                        <div class="inline-flex items-center gap-1.5">
                                            
                                            <!-- Toggle Visibility Button (One-click Show/Hide) -->
                                            <form action="event_admin.php" method="POST" class="inline">
                                                <input type="hidden" name="action" value="toggle_visibility">
                                                <input type="hidden" name="event_id" value="<?php echo $ev['id']; ?>">
                                                <input type="hidden" name="current_status" value="<?php echo $isVisible ? '1' : '0'; ?>">
                                                <button type="submit" 
                                                        class="p-2 <?php echo $isVisible ? 'bg-amber-50 hover:bg-amber-100 text-amber-700' : 'bg-green-50 hover:bg-green-100 text-green-700'; ?> rounded-lg text-xs font-medium transition cursor-pointer" 
                                                        title="<?php echo $isVisible ? 'Hide from public website' : 'Show on public website'; ?>">
                                                    <i class="fa-solid <?php echo $isVisible ? 'fa-eye-slash' : 'fa-eye'; ?> text-sm"></i>
                                                </button>
                                            </form>

                                            <!-- Edit Button (Opens Popup Modal in center) -->
                                            <button type="button" 
                                                    onclick='openEditModal(<?php echo $eventJson; ?>)'
                                                    class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-medium transition cursor-pointer" 
                                                    title="Edit this Event">
                                                <i class="fa-solid fa-pen-to-square text-sm"></i>
                                            </button>

                                            <!-- Delete Button -->
                                            <form action="event_admin.php" method="POST" onsubmit="return confirm('Are you sure you want to permanently delete this event?');" class="inline">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="event_id" value="<?php echo $ev['id']; ?>">
                                                <button type="submit" 
                                                        class="p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs font-medium transition cursor-pointer" 
                                                        title="Delete this Event">
                                                    <i class="fa-regular fa-trash-can text-sm"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <!-- Empty State -->
                <div class="text-center py-16 px-4">
                    <div class="w-16 h-16 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center mx-auto mb-3 text-2xl">
                        <i class="fa-regular fa-calendar-xmark"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-1">No Events Found</h3>
                    <p class="text-gray-500 text-xs max-w-sm mx-auto mb-5">There are currently no events published. Click the button below to add your first event.</p>
                    <button type="button" onclick="openAddModal()" 
                            class="bg-[#7c1c20] hover:bg-[#601518] text-white text-xs font-semibold px-4 py-2 rounded-lg shadow-sm transition">
                        + Add First Event
                    </button>
                </div>
            <?php endif; ?>
        </div>

    </main>

    <!-- ============================================================ -->
    <!-- CENTER SCREEN POPUP MODAL (FOR BOTH ADD & UPDATE EVENTS)     -->
    <!-- ============================================================ -->
    <div id="eventModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 backdrop-blur-xs p-4 overflow-y-auto">
        
        <div class="relative w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-gray-100 overflow-hidden my-6 transition-all duration-300">
            
            <!-- Modal Header -->
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 flex items-center justify-between">
                <div>
                    <h3 id="modalTitle" class="text-xl font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-plus text-primary"></i> Add New Event
                    </h3>
                </div>
                <button type="button" onclick="closeModal()" class="text-gray-400 hover:text-gray-600 p-2 rounded-lg transition focus:outline-none">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form id="eventForm" action="event_admin.php" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-5 max-h-[75vh] overflow-y-auto">
                <input type="hidden" id="formAction" name="action" value="add">
                <input type="hidden" id="eventId" name="event_id" value="">

                <!-- Event Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Event Name / Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="title" name="title" required
                           placeholder="e.g. Annual Skills Exhibition & Career Fair 2026"
                           class="w-full rounded-lg border-gray-300 shadow-xs focus:border-red-600 focus:ring-red-600 text-sm p-3 border">
                </div>

                <!-- Event Date & Visibility (in 2 columns) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Event Date -->
                    <div>
                        <label for="event_date" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Event Date <span class="text-xs font-normal text-gray-500">(Optional)</span>
                        </label>
                        <input type="date" id="event_date" name="event_date"
                               class="w-full rounded-lg border-gray-300 shadow-xs focus:border-red-600 focus:ring-red-600 text-sm p-3 border">
                    </div>

                    <!-- Visibility Option (Show or Hide from public website) -->
                    <div>
                        <label for="is_visible" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Website Visibility <span class="text-red-500">*</span>
                        </label>
                        <select id="is_visible" name="is_visible" 
                                class="w-full rounded-lg border-gray-300 shadow-xs focus:border-red-600 focus:ring-red-600 text-sm p-3 border bg-white">
                            <option value="1">Visible on Website (Public)</option>
                            <option value="0">Hidden from Website (Draft / Private)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="location" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Location <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="location" name="location" required
                           placeholder="e.g. Islamabad, Pakistan"
                           class="w-full rounded-lg border-gray-300 shadow-xs focus:border-red-600 focus:ring-red-600 text-sm p-3 border">
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="Provide details about the event, highlights, and students' achievements..."
                              class="w-full rounded-lg border-gray-300 shadow-xs focus:border-red-600 focus:ring-red-600 text-sm p-3 border"></textarea>
                </div>

                <!-- Main Big Image (Required on Add, Optional on Edit) -->
                <div class="border-t border-gray-100 pt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Main Big Image <span id="mainImgNotice" class="text-red-500">*</span>
                    </label>
                    
                    <input type="file" id="main_image" name="main_image" accept="image/*"
                           onchange="previewImg(this, 'mainImgPreview', 'mainImgPreviewContainer')"
                           class="block w-full text-xs sm:text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-primary hover:file:bg-red-100 cursor-pointer">
                    
                    <div id="mainImgPreviewContainer" class="mt-3 hidden">
                        <p class="text-xs text-gray-500 mb-1">Preview:</p>
                        <img id="mainImgPreview" src="" alt="Main Preview" class="h-36 rounded-xl object-cover border border-gray-200 shadow-xs">
                    </div>
                </div>

                <!-- 3 Sub Images (Optional) -->
                <div class="border-t border-gray-100 pt-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Sub Images (Up to 3 thumbnails)
                    </label>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- Sub Image 1 -->
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Sub Image 1</label>
                            <input type="file" id="sub_image1" name="sub_image1" accept="image/*" 
                                   onchange="previewImg(this, 'subPreview1')"
                                   class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-100">
                            <img id="subPreview1" src="" class="mt-2 h-16 w-full object-cover rounded-lg border hidden">
                        </div>

                        <!-- Sub Image 2 -->
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Sub Image 2</label>
                            <input type="file" id="sub_image2" name="sub_image2" accept="image/*" 
                                   onchange="previewImg(this, 'subPreview2')"
                                   class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-100">
                            <img id="subPreview2" src="" class="mt-2 h-16 w-full object-cover rounded-lg border hidden">
                        </div>

                        <!-- Sub Image 3 -->
                        <div class="bg-gray-50 p-3 rounded-xl border border-gray-200">
                            <label class="block text-xs font-semibold text-gray-700 mb-1">Sub Image 3</label>
                            <input type="file" id="sub_image3" name="sub_image3" accept="image/*" 
                                   onchange="previewImg(this, 'subPreview3')"
                                   class="block w-full text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-md file:border-0 file:text-xs file:font-medium file:bg-white file:text-gray-700 hover:file:bg-gray-100">
                            <img id="subPreview3" src="" class="mt-2 h-16 w-full object-cover rounded-lg border hidden">
                        </div>
                    </div>
                </div>

                <!-- Modal Footer Buttons -->
                <div class="pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeModal()" 
                            class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2.5 px-5 rounded-xl transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" 
                            class="bg-[#7c1c20] hover:bg-[#601518] text-white text-sm font-semibold py-2.5 px-6 rounded-xl shadow-md transition duration-200 flex items-center gap-2 cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="submitBtnText">Publish Event</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

    <!-- Modal and Image Preview Script -->
    <script>
        const eventModal = document.getElementById('eventModal');
        const modalTitle = document.getElementById('modalTitle');
        const formAction = document.getElementById('formAction');
        const eventIdInput = document.getElementById('eventId');
        const eventForm = document.getElementById('eventForm');
        const submitBtnText = document.getElementById('submitBtnText');
        const mainImageInput = document.getElementById('main_image');
        const mainImgNotice = document.getElementById('mainImgNotice');
        const isVisibleSelect = document.getElementById('is_visible');

        // Open Modal in ADD Mode
        function openAddModal() {
            modalTitle.innerHTML = '<i class="fa-solid fa-calendar-plus text-primary mr-1.5"></i> Add New Event';
            formAction.value = 'add';
            eventIdInput.value = '';
            eventForm.reset();
            isVisibleSelect.value = '1';

            mainImageInput.required = true;
            mainImgNotice.innerText = '*';
            mainImgNotice.className = 'text-red-500';

            // Hide previews
            document.getElementById('mainImgPreviewContainer').classList.add('hidden');
            document.getElementById('subPreview1').classList.add('hidden');
            document.getElementById('subPreview2').classList.add('hidden');
            document.getElementById('subPreview3').classList.add('hidden');

            submitBtnText.innerText = 'Publish Event';
            eventModal.classList.remove('hidden');
            eventModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Open Modal in EDIT Mode
        function openEditModal(event) {
            modalTitle.innerHTML = '<i class="fa-solid fa-pen-to-square text-blue-600 mr-1.5"></i> Edit Event #' + event.id;
            formAction.value = 'update';
            eventIdInput.value = event.id;
            
            document.getElementById('title').value = event.title || '';
            document.getElementById('event_date').value = event.event_date || '';
            document.getElementById('location').value = event.location || '';
            document.getElementById('description').value = event.description || '';
            isVisibleSelect.value = (event.is_visible !== undefined) ? event.is_visible : '1';

            // Main image optional when editing
            mainImageInput.required = false;
            mainImgNotice.innerText = '(Leave empty to keep current)';
            mainImgNotice.className = 'text-xs font-normal text-gray-500';

            // Show current main image preview if exists
            const mainContainer = document.getElementById('mainImgPreviewContainer');
            const mainPreview = document.getElementById('mainImgPreview');
            if (event.main_image) {
                mainPreview.src = event.main_image.startsWith('img/')
                    ? '../../assets/' + event.main_image
                    : '../upload/' + event.main_image;
                mainContainer.classList.remove('hidden');
            } else {
                mainContainer.classList.add('hidden');
            }

            // Sub images
            for (let i = 1; i <= 3; i++) {
                const subVal = event['sub_image' + i];
                const preview = document.getElementById('subPreview' + i);
                if (subVal) {
                    preview.src = '../upload/' + subVal;
                    preview.classList.remove('hidden');
                } else {
                    preview.classList.add('hidden');
                }
            }

            submitBtnText.innerText = 'Save Event Changes';
            eventModal.classList.remove('hidden');
            eventModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        // Close Modal
        function closeModal() {
            eventModal.classList.add('hidden');
            eventModal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        // Close when clicking modal backdrop or pressing Escape
        eventModal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // File input live preview helper
        function previewImg(input, targetId, containerId) {
            const preview = document.getElementById(targetId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if (containerId) {
                        const container = document.getElementById(containerId);
                        if (container) container.classList.remove('hidden');
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
