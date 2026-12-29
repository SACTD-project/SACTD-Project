<?php
// SACTD Live Site Content Migration Runner
// Executes the migration SQL files against the local database

require_once __DIR__ . '/include/connection.php';

if (!isset($con) || $con->connect_error) {
    fwrite(STDERR, "Database connection failed.\n");
    exit(1);
}

$migrationFiles = [
    __DIR__ . '/Detabase/migrations/20261229_migrate_live_site_content.sql',
    __DIR__ . '/Detabase/migrations/20261229_migrate_live_site_data.sql',
    __DIR__ . '/Detabase/migrations/20261229_migrate_live_site_content_final.sql',
];

foreach ($migrationFiles as $file) {
    if (!file_exists($file)) {
        echo "Skipping missing file: $file\n";
        continue;
    }
    echo "Executing: $file\n";
    $sql = file_get_contents($file);
    if (!$con->multi_query($sql)) {
        echo "Error: " . $con->error . "\n";
        continue;
    }
    do {
        if ($result = $con->store_result()) {
            while ($row = $result->fetch_row()) {
                echo "  " . implode(' | ', $row) . "\n";
            }
            $result->free();
        }
        if ($con->errno) {
            echo "Warning: " . $con->error . "\n";
        }
    } while ($con->more_results() && $con->next_result());
    echo "Done.\n";
}

echo "Migration complete.\n";
$con->close();
