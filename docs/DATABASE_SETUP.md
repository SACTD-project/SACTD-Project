# Database configuration

`include/connection.php` reads these PHP runtime environment variables:

- `DB_HOST`
- `DB_USER`
- `DB_PASSWORD`
- `DB_NAME`

The local defaults (`localhost`, `root`, an empty password, and `nvti_baddegama`) are for a local development database. On a hosted server, set all four values in the hosting control panel or the PHP/Apache runtime configuration. Do not put production credentials in PHP source or commit them to the project.

The checked-in schema is `Detabase/nvtibadde_vta_baddegama.sql`. Import it into the database configured as `DB_NAME` before serving the site. If MySQL rejects the configured user, grant that user access to the configured database in the hosting database panel; the PHP code cannot grant server-side permissions.


Student application email uses these PHP runtime variables: MAIL_HOST (defaults to smtp.mailgun.org), MAIL_USERNAME, MAIL_PASSWORD, and MAIL_FROM_ADDRESS. Configure them in the hosting runtime. Email notification is logged if values are missing; the application itself is still saved.


For an existing database whose course table does not have a category column, apply Detabase/migrations/20261203_add_course_category.sql once. The local database migration has already been applied; the two existing courses were assigned to category 1 (ICT).

For the public-site repair on an existing local database, run php Detabase/migrations/20261204_public_site_repair.php once. It adds missing public tables and the optional course video column. Any seeded event, review, success story, or syllabus row is marked [DEMO] or [DEMO PREVIEW] and must be replaced or removed before publishing.

Apply `Detabase/migrations/20261229_add_researchx_islamabad_event.sql` once to make event dates optional, add event locations, and publish the RESEARCHX gathering in Islamabad. The event is displayed without a date and uses the site's existing event image.