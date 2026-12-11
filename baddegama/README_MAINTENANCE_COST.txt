NVTI BADDEGAMA - MAINTENANCE COST UPDATE

This update adds maintenance_cost to equipment_maintenance without removing existing fields or records.

DATABASE
- Add/keep equipment_maintenance.maintenance_cost DECIMAL(12,2) NOT NULL DEFAULT 0.00
- Existing maintenance records automatically use 0.00 until edited.

FILES UPDATED (only maintenance-cost related changes)
- maintenance.php
- actions/maintenance_action.php
- actions/maintenance.php (legacy save endpoint)
- maintenance_center.php
- view_equipment.php
- view.php (legacy detail page)
- maintenance_report.php
- qr_public.php
- equipment/index.php

DEPLOY
1. Backup the live files first.
2. Import the supplied SQL if the column is not already present.
3. Upload each PHP file to the same path under public_html.
4. Test Add Maintenance -> Cost -> Save -> Edit -> Update -> History -> Maintenance Center -> Public QR.

Existing fields, permissions, styles and functionality were preserved; this package only adds maintenance cost storage/input/display.
