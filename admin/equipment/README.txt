NVTI Baddegama - Equipment Management Module
=============================================
This is a NEW independent module. It does NOT modify the existing /admin/ files.
Upload admin/equipment/ to public_html/admin/equipment/.
Run sql/equipment_management.sql in the existing NVTI database first.
Open https://nvtibaddegama.site/admin/equipment/
Uses existing login session $_SESSION['admin_username'] and existing ../../include/connection.php ($con).
QR destination: https://nvtibaddegama.site/exeiupment/?itemno=ASSET-ID


IMPORTANT FIX - MAINTENANCE PAGE
--------------------------------
The updated maintenance.php now:
1. Uses the existing equipment module auth/connection.
2. Correctly reads ?equipment_id=8 on the admin maintenance page.
3. Shows an equipment selector when no equipment_id is supplied.
4. Displays equipment details.
5. Provides the Add Maintenance Record form.
6. Displays maintenance history.
7. Provides delete controls.
8. Uses actions/maintenance_action.php for saving/deleting.

Admin URL examples:
  /admin/equipment/maintenance.php
  /admin/equipment/maintenance.php?equipment_id=8

Do NOT use itemno on the ADMIN maintenance page.
The public QR page should continue using itemno.
