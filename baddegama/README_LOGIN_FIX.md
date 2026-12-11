LOGIN FIX

The existing database has TWO authentication tables:
- admin: main admin accounts (including serviceid 1119 / Ravi)
- staff: instructors and staff records

The previous login checked only staff, so service ID 1119 was found as a Senior Instructor record rather than the existing main-admin account.

This version checks the admin table first, then staff.

If the current admin-table password for 1119 is not the password you intend to use, run:
  sql/set_admin_1119_password.sql

Do NOT replace public_html/include/connection.php.
