NVTI BADDEGAMA
STEP 7 - ROLE-AWARE EQUIPMENT DASHBOARD

PURPOSE
-------
Connect the Step 6 equipment permission system to a dashboard.

ADMIN DASHBOARD
---------------
- All active labs
- All equipment
- Active / damaged / missing counts
- Maintenance attention count
- All permitted recent equipment
- All maintenance history summary

INSTRUCTOR DASHBOARD
--------------------
- Logged-in instructor name and Staff ID
- My active courses from instructor_courses
- My assigned laboratories from instructor_labs
- Equipment only from assigned laboratories
- Active / damaged / missing counts only for assigned equipment
- Pending / follow-up / out-of-service maintenance only for assigned equipment
- Quick links to permitted maintenance and QR pages

FILES
-----
dashboard.php
view_equipment.php
STEP7_README.txt

IMPORTANT
---------
The dashboard assumes Step 6's:
    include/equipment_permission.php
is already installed.

It also assumes Step 5/6 has an active:
    instructor_labs
mapping table with at least:
    staff_id
    lab_id
    status

COURSE DATA
-----------
Instructor courses are read from instructor_courses using:
    staff_id
    course_no
    status

The existing source database contains course.course_no and course.course_name,
so the dashboard displays the course name where available.

INSTALL
-------
1. BACKUP your existing dashboard.php and view_equipment.php.
2. Copy dashboard.php to the same protected/admin area where your current
   dashboard.php and include/ folder are located.
3. If your existing dashboard has other important widgets, do not blindly
   delete them. Merge the Step 7 equipment section into your existing page,
   or keep this as a separate dashboard page such as equipment_dashboard.php.
4. Replace view_equipment.php only if the existing page is the equipment
   details page. This version adds the Step 6 server-side permission check.
5. Confirm include/equipment_permission.php is present.

SECURITY TEST
-------------
Instructor A:
1. Login.
2. Open dashboard.php.
3. Confirm only assigned labs and equipment appear.
4. Copy another lab's equipment ID and open view_equipment.php?id=OTHER_ID.
5. Expected result: HTTP 403.
6. Open maintenance.php?equipment_id=OTHER_ID.
7. Expected result: HTTP 403.

Admin:
1. Login as an admin account.
2. Dashboard should show all active labs and all equipment.
3. Equipment details should remain accessible.

NOTE ABOUT SENIOR INSTRUCTOR
----------------------------
The Step 6 helper currently treats staff records with type='admin' as admin,
even if the position is Senior Instructor. This matches the supplied helper
logic and existing database records. If Senior Instructor should be limited
to assigned labs, change the Step 6 nvti_is_admin() policy before deployment.

DATA BASIS
----------
The supplied database has:
- course(course_no, course_name, ...)
- instructor_courses(staff_id, course_no, status)
- labs(id, lab_code, lab_name, course_no, ...)
- equipment(id, lab_id, ...)
- equipment_maintenance(equipment_id, ...)
- staff(staff_id, position, type, status)

Step 7 uses those existing structures and the Step 6 instructor_labs mapping.
