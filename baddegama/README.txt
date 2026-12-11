STEP 3 BACKEND SECURITY PATCH

This package intentionally does not replace the missing exact files:
view_equipment.php, actions/equipment.php, export_all_equipment_csv.php.

For those files, add the same central permission guard using
include/equipment_permission.php and nvti_can_access_equipment().

Existing Instructor -> Lab permission remains based on instructor_labs.
Management Assistant / Assistant Instructor can use staff_offices scope.
Admin keeps full access.
