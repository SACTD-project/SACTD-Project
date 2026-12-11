STEP 8 FIXED

1. Dashboard counts for Instructor now use instructor_labs, not only instructor_courses. This removes the misleading situation where Dashboard shows 64 equipment while My Equipment shows 0.
2. If an Instructor has 0 active instructor_labs assignments, the dashboard and equipment/maintenance pages clearly explain that an Admin must assign a physical lab.
3. Instructor equipment access remains restricted to active instructor_labs assignments.
4. Instructor can Add/Edit/Delete equipment inside assigned labs; actions are server-side permission checked.
5. Instructor can Add/Edit/Delete maintenance records for permitted equipment.
6. QR generation/download remains permission checked.
7. Maintenance page uses the common styled header/footer.

IMPORTANT: For E.A.R. Lakshman, if the dashboard shows 0 assigned labs, go to Admin -> Instructor -> Course -> Lab Assignment and create an active assignment for the correct course and physical lab. Course assignment alone does not identify which of multiple labs the instructor manages.
