NVTI BADDEGAMA - STEP 8
INSTRUCTOR EQUIPMENT MANAGEMENT

Purpose
-------
Create one role-aware Equipment page:

ADMIN
  -> all laboratories
  -> all equipment
  -> Add / View / Edit / Maintenance / QR / Delete

INSTRUCTOR / SENIOR INSTRUCTOR
  -> assigned laboratories only
  -> assigned equipment only
  -> View / Maintenance / QR
  -> no Add / Edit / Delete buttons

Files
-----
equipment.php
  Replace the current /baddegama/equipment.php with this version.
  The page uses instructor_labs and equipment.lab_id for server-side filtering.

dashboard.php
  Replace the Step 7 dashboard with this version.
  Instructor lab cards now open equipment.php?lab=LAB_ID.
  Quick Action 'My Equipment' opens equipment.php.

header_fixed.php
  This is the corrected navigation header from the previous step.
  Rename to header.php when uploading.

include/equipment_permission.php
  Step 6 helper plus nvti_require_admin().

include/admin_guard.php
  Optional reusable admin-only guard for existing edit/configuration pages.

IMPORTANT - Existing edit page
-------------------------------
The Step 8 equipment list hides Edit/Delete for instructors.
Your existing edit_equipment.php should also have a server-side admin guard.
At the very top, after auth.php/equipment_permission.php is available, use:

    require 'include/admin_guard.php';

If edit_equipment.php is in another directory, adjust the relative path.
Do NOT rely only on hiding the Edit button.

Database
--------
No new database table is required for Step 8.
The page uses the existing instructor_labs table created in Step 5.

Required relationship:
    instructor_labs.staff_id -> staff.staff_id
    instructor_labs.lab_id   -> labs.id
    equipment.lab_id         -> labs.id

Testing
-------
1. Login as Admin.
   Equipment -> all labs/equipment.
   Add/Edit/Delete buttons visible.

2. Login as Instructor/Senior Instructor.
   Equipment -> only assigned lab equipment.
   Add/Edit/Delete hidden.
   View/Maintenance/QR available.

3. Select an assigned lab in the filter.
   Results must stay inside the instructor's permitted labs.

4. Try another lab ID manually:
   /baddegama/equipment.php?lab=OTHER_LAB_ID
   It must return 403 if that lab is not assigned.

5. Try another equipment ID in view_equipment.php.
   Step 6 permission helper must return 403.

6. Try maintenance on another lab's equipment.
   Step 6 maintenance action must reject it.

7. Directly open the existing edit_equipment.php as an instructor.
   Add the admin_guard line above if it is not already protected.

Do not change the database before testing this step.
