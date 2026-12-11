<?php
/* STEP 8 - Admin-only guard for pages such as edit/delete configuration. */
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/equipment_permission.php';
nvti_require_admin($con);
?>
