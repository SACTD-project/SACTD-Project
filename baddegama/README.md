# NVTI Baddegama Equipment Management System – `/baddegama`

This is a redesigned, role-based front-end for the existing NVTI Baddegama database and existing `/include/connection.php` connection.

## Roles
- **Admin Staff**: `staff.type = 'admin'` → full equipment/lab/type/maintenance management.
- **Instructor / Senior Instructor**: active staff whose position contains `Instructor` → can view equipment and add maintenance records only for labs mapped to their assigned course(s) in `instructor_courses`.
- Public QR: no login required.

## Important course scope
The existing `labs` table did not contain a course mapping. This package adds `labs.course_no` and uses it to restrict instructor access. The migration maps only the existing Software Developer lab (`SD`) to `K72S014.0`, because that relationship is supported by the supplied database. Other labs should be mapped by an admin in **Labs → Course Mapping**.

## URLs
- Admin login/dashboard: `https://nvtibaddegama.site/baddegama`
- Public QR page: `https://nvtibaddegama.site/baddegama/qr.php?itemno=NVTI-BDG-SD-PC-01`

## QR
QR links now point to `/baddegama/qr.php?itemno=...`. Existing QR images do not need to be reprinted immediately; when you regenerate/bulk-download QR stickers, the new path is used.

## Install
1. Back up the current `admin/equipment` folder and database.
2. Run `sql/01_baddegama_equipment_migration.sql` in the existing database.
3. Upload this `baddegama` folder directly into `public_html/`.
4. Keep your existing `public_html/include/connection.php`; the package does not contain or duplicate DB credentials.
5. Open `/baddegama`.
6. Log in with a staff account. Admin staff must have `staff.type = 'admin'`. Instructors need an active row in `instructor_courses`.
7. As admin, open Labs and assign the correct course to each equipment lab.

## Security notes
- All database reads/writes use prepared statements.
- Role checks happen server-side; hiding buttons is not treated as security.
- Public QR exposes equipment identification information only; admin maintenance controls remain protected.
- The supplied connection file contains live credentials. Do not publish or commit that file.
