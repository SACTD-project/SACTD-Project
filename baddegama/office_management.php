<?php
/*
|--------------------------------------------------------------------------
| NVTI Baddegama - Office / Store Management
|--------------------------------------------------------------------------
| Admin only.
| Add / Edit / Activate / Deactivate offices and stores.
| Existing staff_offices and equipment permissions are not changed.
|--------------------------------------------------------------------------
*/

$pageTitle = 'Office / Store Management';

require 'include/auth.php';
require 'include/equipment_permission.php';

$staff = nvti_current_staff($con);

if (!$staff || !nvti_is_admin($staff)) {
    http_response_code(403);
    exit('403 - Administrator access required.');
}

function osm_h($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = '';
$error = '';

/* -------------------------------------------------------------
   ADD / UPDATE
   ------------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['form_action'] ?? '';

    if ($action === 'save') {

        $id         = (int)($_POST['id'] ?? 0);
        $officeCode = strtoupper(trim($_POST['office_code'] ?? ''));
        $officeName = trim($_POST['office_name'] ?? '');
        $officeType = trim($_POST['office_type'] ?? '');
        $status     = trim($_POST['status'] ?? 'Active');

        if ($officeCode === '' || $officeName === '') {
            $error = 'Office / Store code and name are required.';
        } elseif (!in_array($officeType, ['Office', 'Store'], true)) {
            $error = 'Please select a valid type.';
        } elseif (!in_array($status, ['Active', 'Inactive'], true)) {
            $error = 'Please select a valid status.';
        } else {

            /* Prevent duplicate code. */
            if ($id > 0) {
                $check = $con->prepare(
                    "SELECT id
                     FROM offices
                     WHERE office_code = ?
                       AND id <> ?
                     LIMIT 1"
                );
                if ($check) {
                    $check->bind_param('si', $officeCode, $id);
                    $check->execute();
                    $duplicate = $check->get_result()->fetch_assoc();
                    $check->close();

                    if ($duplicate) {
                        $error = 'This Office / Store code already exists.';
                    }
                }
            } else {
                $check = $con->prepare(
                    "SELECT id
                     FROM offices
                     WHERE office_code = ?
                     LIMIT 1"
                );
                if ($check) {
                    $check->bind_param('s', $officeCode);
                    $check->execute();
                    $duplicate = $check->get_result()->fetch_assoc();
                    $check->close();

                    if ($duplicate) {
                        $error = 'This Office / Store code already exists.';
                    }
                }
            }

            if ($error === '') {

                if ($id > 0) {

                    $stmt = $con->prepare(
                        "UPDATE offices
                         SET office_code = ?,
                             office_name = ?,
                             office_type = ?,
                             status = ?
                         WHERE id = ?
                         LIMIT 1"
                    );

                    if (!$stmt) {
                        $error = 'Database error while preparing the update.';
                    } else {
                        $stmt->bind_param(
                            'ssssi',
                            $officeCode,
                            $officeName,
                            $officeType,
                            $status,
                            $id
                        );

                        if ($stmt->execute()) {
                            $message = 'Office / Store updated successfully.';
                        } else {
                            $error = 'Unable to update Office / Store.';
                        }

                        $stmt->close();
                    }

                } else {

                    $stmt = $con->prepare(
                        "INSERT INTO offices
                            (office_code, office_name, office_type, status)
                         VALUES (?, ?, ?, ?)"
                    );

                    if (!$stmt) {
                        $error = 'Database error while preparing the insert.';
                    } else {
                        $stmt->bind_param(
                            'ssss',
                            $officeCode,
                            $officeName,
                            $officeType,
                            $status
                        );

                        if ($stmt->execute()) {
                            $message = 'Office / Store added successfully.';
                        } else {
                            $error = 'Unable to add Office / Store.';
                        }

                        $stmt->close();
                    }
                }
            }
        }
    }

    /* ---------------------------------------------------------
       ACTIVATE / DEACTIVATE
       --------------------------------------------------------- */
    if ($action === 'toggle_status') {

        $id = (int)($_POST['id'] ?? 0);

        if ($id > 0) {

            $stmt = $con->prepare(
                "UPDATE offices
                 SET status = CASE
                     WHEN status = 'Active' THEN 'Inactive'
                     ELSE 'Active'
                 END
                 WHERE id = ?
                 LIMIT 1"
            );

            if ($stmt) {
                $stmt->bind_param('i', $id);

                if ($stmt->execute()) {
                    $message = 'Office / Store status updated.';
                } else {
                    $error = 'Unable to update Office / Store status.';
                }

                $stmt->close();
            } else {
                $error = 'Database error while updating status.';
            }
        }
    }
}

/* ---------------------------------------------------------
   DELETE OFFICE / STORE
   Safe delete:
   - Only delete if there is NO equipment linked to this office
   - Only delete if there is NO active/inactive staff assignment
   --------------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'delete') {

    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        $error = 'Invalid Office / Store selected.';
    } else {

        $check = $con->prepare(
            "SELECT
                o.id,
                o.office_name,
                (SELECT COUNT(*) FROM equipment WHERE office_id = o.id) AS equipment_count,
                (SELECT COUNT(*) FROM staff_offices WHERE office_id = o.id) AS staff_count
             FROM offices o
             WHERE o.id = ?
             LIMIT 1"
        );

        if (!$check) {
            $error = 'Database error while checking Office / Store.';
        } else {
            $check->bind_param('i', $id);
            $check->execute();
            $row = $check->get_result()->fetch_assoc();
            $check->close();

            if (!$row) {
                $error = 'Office / Store not found.';
            } elseif ((int)$row['equipment_count'] > 0 || (int)$row['staff_count'] > 0) {
                $error = 'This Office / Store cannot be deleted because it is already linked to equipment or staff assignments. Please deactivate it instead.';
            } else {

                $stmt = $con->prepare(
                    "DELETE FROM offices
                     WHERE id = ?
                     LIMIT 1"
                );

                if (!$stmt) {
                    $error = 'Database error while preparing delete.';
                } else {
                    $stmt->bind_param('i', $id);

                    if ($stmt->execute()) {
                        if ($stmt->affected_rows > 0) {
                            $message = 'Office / Store deleted successfully.';
                        } else {
                            $error = 'Office / Store could not be deleted.';
                        }
                    } else {
                        $error = 'Unable to delete Office / Store.';
                    }

                    $stmt->close();
                }
            }
        }
    }
}

/* -------------------------------------------------------------
   EDIT RECORD
   ------------------------------------------------------------- */
$editOffice = null;
$editId = (int)($_GET['edit'] ?? 0);

if ($editId > 0) {

    $stmt = $con->prepare(
        "SELECT id, office_code, office_name, office_type, status
         FROM offices
         WHERE id = ?
         LIMIT 1"
    );

    if ($stmt) {
        $stmt->bind_param('i', $editId);
        $stmt->execute();
        $editOffice = $stmt->get_result()->fetch_assoc();
        $stmt->close();
    }
}

/* -------------------------------------------------------------
   OFFICE LIST
   ------------------------------------------------------------- */
$offices = [];

$result = $con->query(
    "SELECT
        o.id,
        o.office_code,
        o.office_name,
        o.office_type,
        o.status,
        COALESCE(e.equipment_count, 0) AS equipment_count,
        COALESCE(s.staff_count, 0) AS staff_count
     FROM offices o
     LEFT JOIN (
         SELECT office_id, COUNT(*) AS equipment_count
         FROM equipment
         WHERE office_id IS NOT NULL
         GROUP BY office_id
     ) e ON e.office_id = o.id
     LEFT JOIN (
         SELECT office_id, COUNT(*) AS staff_count
         FROM staff_offices
         WHERE status = 'active'
         GROUP BY office_id
     ) s ON s.office_id = o.id
     ORDER BY
         CASE WHEN o.status = 'Active' THEN 0 ELSE 1 END,
         o.office_type ASC,
         o.office_name ASC"
);

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $offices[] = $row;
    }
}

require 'include/header.php';
?>

<div class="max-w-6xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
        <div>
            <h1 class="text-3xl font-bold text-slate-900">
                Office / Store Management
            </h1>
            <p class="text-slate-500 mt-1">
                Add and manage offices and stores used by the Equipment Management System.
            </p>
        </div>

        <a href="office_assignment.php"
           class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-semibold">
            ← Office Assignment
        </a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800">
            <?= osm_h($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error !== ''): ?>
        <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800">
            <?= osm_h($error) ?>
        </div>
    <?php endif; ?>

    <!-- ADD / EDIT -->
    <div class="bg-white border border-slate-200 rounded-xl p-5 mb-6">

        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">
                    <?= $editOffice ? 'Edit Office / Store' : 'Add Office / Store' ?>
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    <?= $editOffice
                        ? 'Update the selected Office / Store.'
                        : 'Create a new Office or Store. It will automatically become available for assignment and equipment scope selection when Active.' ?>
                </p>
            </div>

            <?php if ($editOffice): ?>
                <a href="office_management.php"
                   class="text-sm font-semibold text-slate-600 hover:text-slate-900">
                    Cancel Edit
                </a>
            <?php endif; ?>
        </div>

        <form method="post" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

            <input type="hidden" name="form_action" value="save">
            <input type="hidden" name="id" value="<?= (int)($editOffice['id'] ?? 0) ?>">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Code *
                </label>
                <input type="text"
                       name="office_code"
                       required
                       maxlength="50"
                       value="<?= osm_h($editOffice['office_code'] ?? '') ?>"
                       placeholder="CGU-OFF"
                       class="w-full border border-slate-300 rounded-lg px-3 py-3 uppercase">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Office / Store Name *
                </label>
                <input type="text"
                       name="office_name"
                       required
                       maxlength="150"
                       value="<?= osm_h($editOffice['office_name'] ?? '') ?>"
                       placeholder="CGU Office"
                       class="w-full border border-slate-300 rounded-lg px-3 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Type *
                </label>
                <select name="office_type"
                        required
                        class="w-full border border-slate-300 rounded-lg px-3 py-3">
                    <option value="Office" <?= (($editOffice['office_type'] ?? '') === 'Office') ? 'selected' : '' ?>>
                        Office
                    </option>
                    <option value="Store" <?= (($editOffice['office_type'] ?? '') === 'Store') ? 'selected' : '' ?>>
                        Store
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Status
                </label>
                <div class="flex gap-2">
                    <select name="status"
                            class="flex-1 border border-slate-300 rounded-lg px-3 py-3">
                        <option value="Active" <?= (($editOffice['status'] ?? 'Active') === 'Active') ? 'selected' : '' ?>>
                            Active
                        </option>
                        <option value="Inactive" <?= (($editOffice['status'] ?? '') === 'Inactive') ? 'selected' : '' ?>>
                            Inactive
                        </option>
                    </select>

                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold whitespace-nowrap">
                        <?= $editOffice ? 'Update' : 'Add' ?>
                    </button>
                </div>
            </div>

        </form>
    </div>

    <!-- OFFICE LIST -->
    <div class="bg-white border border-slate-200 rounded-xl overflow-hidden">

        <div class="px-5 py-4 border-b bg-slate-50">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 class="font-bold text-slate-900">Offices / Stores</h2>
                    <p class="text-xs text-slate-500 mt-1">
                        Active locations are automatically available to Office Assignment and Office equipment.
                    </p>
                </div>

                <span class="px-3 py-2 rounded-full bg-blue-50 text-blue-700 text-xs font-semibold">
                    <?= count($offices) ?> location(s)
                </span>
            </div>
        </div>

        <?php if ($offices): ?>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead class="bg-slate-900 text-white">
                        <tr>
                            <th class="px-4 py-3 text-left">Code</th>
                            <th class="px-4 py-3 text-left">Office / Store</th>
                            <th class="px-4 py-3 text-left">Type</th>
                            <th class="px-4 py-3 text-center">Staff</th>
                            <th class="px-4 py-3 text-center">Equipment</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                    <?php foreach ($offices as $office): ?>

                        <tr class="hover:bg-slate-50">

                            <td class="px-4 py-3 font-semibold text-slate-800">
                                <?= osm_h($office['office_code']) ?>
                            </td>

                            <td class="px-4 py-3">
                                <div class="font-semibold text-slate-900">
                                    <?= osm_h($office['office_name']) ?>
                                </div>
                            </td>

                            <td class="px-4 py-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    <?= $office['office_type'] === 'Store'
                                        ? 'bg-amber-50 text-amber-700'
                                        : 'bg-blue-50 text-blue-700' ?>">
                                    <?= osm_h($office['office_type']) ?>
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center font-semibold">
                                <?= (int)$office['staff_count'] ?>
                            </td>

                            <td class="px-4 py-3 text-center font-semibold">
                                <?= (int)$office['equipment_count'] ?>
                            </td>

                            <td class="px-4 py-3 text-center">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                    <?= $office['status'] === 'Active'
                                        ? 'bg-emerald-50 text-emerald-700'
                                        : 'bg-slate-100 text-slate-500' ?>">
                                    <?= osm_h($office['status']) ?>
                                </span>
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex flex-wrap justify-center gap-2">

                                    <a href="office_management.php?edit=<?= (int)$office['id'] ?>"
                                       class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold">
                                        Edit
                                    </a>

                                    <form method="post" class="inline">
                                        <input type="hidden" name="form_action" value="toggle_status">
                                        <input type="hidden" name="id" value="<?= (int)$office['id'] ?>">

                                        <button type="submit"
                                                class="<?= $office['status'] === 'Active'
                                                    ? 'bg-slate-600 hover:bg-slate-700'
                                                    : 'bg-emerald-600 hover:bg-emerald-700' ?>
                                                    text-white px-3 py-1.5 rounded-md text-xs font-semibold"
                                                onclick="return confirm('Change the status of this Office / Store?');">
                                            <?= $office['status'] === 'Active' ? 'Deactivate' : 'Activate' ?>
                                        </button>
                                    </form>

                                    <?php if ((int)$office['staff_count'] === 0 && (int)$office['equipment_count'] === 0): ?>
                                        <form method="post" class="inline">
                                            <input type="hidden" name="form_action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int)$office['id'] ?>">

                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-xs font-semibold"
                                                    onclick="return confirm('Delete this Office / Store permanently? This action cannot be undone.');">
                                                Delete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button type="button"
                                                disabled
                                                title="Cannot delete: this location has equipment or staff assignments."
                                                class="bg-slate-200 text-slate-400 px-3 py-1.5 rounded-md text-xs font-semibold cursor-not-allowed">
                                            Delete
                                        </button>
                                    <?php endif; ?>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        <?php else: ?>

            <div class="p-12 text-center text-slate-500">
                No Office / Store locations found.
            </div>

        <?php endif; ?>

    </div>

    <!-- FUTURE FLOW -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-5">
        <h3 class="font-bold text-blue-900">Future Office Flow</h3>
        <p class="text-sm text-blue-800 mt-1">
            Add a new location here → it appears automatically in Office Assignment →
            assign MA / AI staff → add Office equipment under that location.
        </p>
    </div>

</div>

<?php require 'include/footer.php'; ?>
