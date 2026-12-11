<?php
require_once dirname(__DIR__, 2) . '/include/connection.php';
$column = $con->query("SHOW COLUMNS FROM course LIKE 'course_video'");
if (!$column || $column->num_rows === 0) {
    if (!$con->query('ALTER TABLE course ADD COLUMN course_video VARCHAR(255) NULL AFTER course_image')) {
        fwrite(STDERR, $con->error . PHP_EOL); exit(1);
    }
}
$sql = file_get_contents(__DIR__ . '/20261204_public_site_repair.sql');
if (!$con->multi_query($sql)) { fwrite(STDERR, $con->error . PHP_EOL); exit(1); }
do {
    if ($result = $con->store_result()) { $result->free(); }
    if ($con->errno) { fwrite(STDERR, $con->error . PHP_EOL); exit(1); }
} while ($con->more_results() && $con->next_result());
if ($con->errno) { fwrite(STDERR, $con->error . PHP_EOL); exit(1); }
echo "Public site database migration applied." . PHP_EOL;