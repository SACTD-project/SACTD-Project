<?php
/**
 * SACTD CLI-only Tracked Database Migration Runner
 *
 * Tracks applied SQL migrations in the `schema_migrations` table so only new
 * migration files execute on deploy. Strips hardcoded `USE ...;` and
 * `CREATE DATABASE ...;` statements so migrations always target the database
 * configured in `.env` (important for cPanel prefixed database names).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: This script can only be run from the command line.\n");
}

function print_usage(): void
{
    $usage = <<<TEXT
Usage: php scripts/migrate.php [OPTIONS]

Options:
  --env-file=<path>        Path to .env file (default: <project_root>/.env)
  --migrations-dir=<path>  Path to SQL migrations directory (default: <project_root>/Detabase/migrations)
  --status                 Show applied and pending migrations without executing
  --dry-run                Show pending migrations that would be executed
  --baseline               Mark all existing .sql migrations as applied without executing them
  --help                   Show this help message

TEXT;
    fwrite(STDOUT, $usage);
}

function strip_db_switch_statements(string $sql): string
{
    // Strip UTF-8 BOM if present
    if (strncmp($sql, "\xEF\xBB\xBF", 3) === 0) {
        $sql = substr($sql, 3);
    }
    // Remove standalone USE ...; and CREATE DATABASE ...; lines
    $cleaned = preg_replace('/^\s*(?:USE|CREATE\s+DATABASE)\b[^;]*;\s*$/mi', '', $sql);
    return $cleaned === null ? $sql : $cleaned;
}

function has_executable_sql(string $sql): bool
{
    // Remove block comments and single-line comments to test if anything executable remains
    $stripped = preg_replace('!/\*.*?\*/!s', '', $sql);
    $stripped = preg_replace('/^\s*(?:--|#).*$/m', '', (string) $stripped);
    return trim((string) $stripped) !== '';
}

function migrate_env(string $key, ?string $default = null): ?string
{
    if (array_key_exists($key, $_ENV) && $_ENV[$key] !== null) {
        return (string) $_ENV[$key];
    }
    if (array_key_exists($key, $_SERVER) && is_scalar($_SERVER[$key])) {
        return (string) $_SERVER[$key];
    }
    if (function_exists('getenv')) {
        $value = getenv($key);
        if ($value !== false) {
            return (string) $value;
        }
    }
    return $default;
}

function load_env_file(string $envFile): void
{
    if (!is_file($envFile) || !is_readable($envFile)) {
        return;
    }
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }
    $canPutenv = function_exists('putenv');
    $canGetenv = function_exists('getenv');
    foreach ($lines as $line) {
        if (strncmp($line, "\xEF\xBB\xBF", 3) === 0) {
            $line = substr($line, 3);
        }
        $line = trim($line);
        if ($line === '' || $line[0] === '#') {
            continue;
        }
        if (stripos($line, 'export ') === 0) {
            $line = ltrim(substr($line, 7));
        }
        if (strpos($line, '=') === false) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        if ($key === '') {
            continue;
        }
        $len = strlen($value);
        if (
            $len >= 2 &&
            (($value[0] === '"' && $value[$len - 1] === '"') ||
             ($value[0] === "'" && $value[$len - 1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        $alreadySet = array_key_exists($key, $_ENV)
            || array_key_exists($key, $_SERVER)
            || ($canGetenv && getenv($key) !== false);
        if (!$alreadySet) {
            $_ENV[$key] = $value;
            $_SERVER[$key] = $value;
            if ($canPutenv) {
                @putenv("$key=$value");
            }
        }
    }
}

function record_migration(mysqli $con, string $filename, string $checksum): void
{
    $stmt = $con->prepare(
        'INSERT INTO schema_migrations (filename, checksum) VALUES (?, ?) ON DUPLICATE KEY UPDATE checksum = VALUES(checksum)'
    );
    if (!$stmt) {
        fwrite(STDERR, "[migrate] ERROR preparing record insert for $filename: " . $con->error . "\n");
        exit(1);
    }
    $stmt->bind_param('ss', $filename, $checksum);
    if (!$stmt->execute()) {
        $err = $stmt->error;
        $stmt->close();
        fwrite(STDERR, "[migrate] ERROR recording migration $filename: $err\n");
        exit(1);
    }
    $stmt->close();
}

$options = getopt('', [
    'env-file:',
    'migrations-dir:',
    'status',
    'dry-run',
    'baseline',
    'help',
]);

if (isset($options['help'])) {
    print_usage();
    exit(0);
}

$projectRoot = dirname(__DIR__);
$envFile = isset($options['env-file']) ? (string) $options['env-file'] : $projectRoot . '/.env';
$migrationsDir = isset($options['migrations-dir']) ? (string) $options['migrations-dir'] : $projectRoot . '/Detabase/migrations';
$modeStatus = isset($options['status']);
$modeDryRun = isset($options['dry-run']);
$modeBaseline = isset($options['baseline']);

if (!is_dir($migrationsDir)) {
    fwrite(STDERR, "[migrate] ERROR: Migrations directory not found: $migrationsDir\n");
    exit(1);
}

load_env_file($envFile);

$dbHost = migrate_env('DB_HOST');
$dbHost = ($dbHost !== null && $dbHost !== '') ? $dbHost : 'localhost';
$dbUser = migrate_env('DB_USER');
$dbUser = ($dbUser !== null && $dbUser !== '') ? $dbUser : 'root';
$dbPass = migrate_env('DB_PASSWORD', '');
$dbName = migrate_env('DB_NAME', '');

if ($dbName === '') {
    fwrite(STDERR, "[migrate] ERROR: DB_NAME is not set in $envFile or environment.\n");
    exit(1);
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = @new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($con->connect_errno) {
    fwrite(STDERR, "[migrate] ERROR: Database connection failed ({$con->connect_errno}): {$con->connect_error}\n");
    exit(1);
}
if (!$con->set_charset('utf8mb4')) {
    fwrite(STDERR, "[migrate] ERROR: Failed to set utf8mb4 charset: {$con->error}\n");
    $con->close();
    exit(1);
}

$createTableSql = <<<SQL
CREATE TABLE IF NOT EXISTS schema_migrations (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    filename VARCHAR(255) NOT NULL,
    checksum CHAR(64) NOT NULL,
    applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uniq_migration_filename (filename)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

if (!$con->query($createTableSql)) {
    fwrite(STDERR, "[migrate] ERROR: Failed to ensure schema_migrations table: {$con->error}\n");
    $con->close();
    exit(1);
}

$applied = [];
$res = $con->query('SELECT filename, checksum, applied_at FROM schema_migrations ORDER BY filename ASC');
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $applied[$row['filename']] = $row;
    }
    $res->free();
}

$files = glob(rtrim($migrationsDir, '/\\') . '/*.sql');
if ($files === false) {
    $files = [];
}
sort($files, SORT_STRING);

$pending = [];
foreach ($files as $filePath) {
    $name = basename($filePath);
    if (!isset($applied[$name])) {
        $pending[] = $filePath;
    }
}

if ($modeStatus) {
    fwrite(STDOUT, "[migrate] Database: $dbName\n");
    fwrite(STDOUT, "[migrate] Migrations dir: $migrationsDir\n");
    if (empty($files)) {
        fwrite(STDOUT, "[migrate] No .sql migration files found.\n");
        $con->close();
        exit(0);
    }
    foreach ($files as $filePath) {
        $name = basename($filePath);
        if (isset($applied[$name])) {
            fwrite(STDOUT, "  [APPLIED] $name ({$applied[$name]['applied_at']})\n");
        } else {
            fwrite(STDOUT, "  [PENDING] $name\n");
        }
    }
    fwrite(STDOUT, "[migrate] Total: " . count($files) . ", Applied: " . count($applied) . ", Pending: " . count($pending) . "\n");
    $con->close();
    exit(0);
}

if ($modeDryRun) {
    fwrite(STDOUT, "[migrate] Dry run against database: $dbName\n");
    if (empty($pending)) {
        fwrite(STDOUT, "[migrate] No pending migrations.\n");
    } else {
        foreach ($pending as $filePath) {
            fwrite(STDOUT, "  [WOULD APPLY] " . basename($filePath) . "\n");
        }
    }
    $con->close();
    exit(0);
}

if ($modeBaseline) {
    $count = 0;
    foreach ($pending as $filePath) {
        $name = basename($filePath);
        $checksum = hash_file('sha256', $filePath);
        if ($checksum === false) {
            fwrite(STDERR, "[migrate] ERROR: Unable to read $filePath\n");
            $con->close();
            exit(1);
        }
        record_migration($con, $name, $checksum);
        fwrite(STDOUT, "[migrate] [BASELINED] $name\n");
        $count++;
    }
    fwrite(STDOUT, "[migrate] Baselined $count migration(s).\n");
    $con->close();
    exit(0);
}

if (empty($pending)) {
    fwrite(STDOUT, "[migrate] Database '$dbName' is up to date. No pending migrations.\n");
    $con->close();
    exit(0);
}

fwrite(STDOUT, "[migrate] Applying " . count($pending) . " pending migration(s) to '$dbName'...\n");

foreach ($pending as $filePath) {
    $name = basename($filePath);
    $rawSql = file_get_contents($filePath);
    if ($rawSql === false) {
        fwrite(STDERR, "[migrate] ERROR: Unable to read migration file: $name\n");
        $con->close();
        exit(1);
    }

    $checksum = hash('sha256', $rawSql);
    $sql = strip_db_switch_statements($rawSql);

    if (!has_executable_sql($sql)) {
        fwrite(STDOUT, "[migrate] [SKIP EMPTY] $name\n");
        record_migration($con, $name, $checksum);
        continue;
    }

    fwrite(STDOUT, "[migrate] [APPLYING] $name\n");

    if (!$con->multi_query($sql)) {
        fwrite(STDERR, "[migrate] ERROR in $name (statement 1): ({$con->errno}) {$con->error}\n");
        $con->close();
        exit(1);
    }

    $statementIndex = 1;
    do {
        if ($result = $con->store_result()) {
            $result->free();
        }
        if ($con->errno) {
            fwrite(STDERR, "[migrate] ERROR in $name (statement $statementIndex): ({$con->errno}) {$con->error}\n");
            $con->close();
            exit(1);
        }
        if (!$con->more_results()) {
            break;
        }
        $statementIndex++;
        if (!$con->next_result()) {
            if ($con->errno) {
                fwrite(STDERR, "[migrate] ERROR in $name (statement $statementIndex): ({$con->errno}) {$con->error}\n");
                $con->close();
                exit(1);
            }
            break;
        }
    } while (true);

    record_migration($con, $name, $checksum);
    fwrite(STDOUT, "[migrate] [DONE] $name\n");
}

fwrite(STDOUT, "[migrate] All pending migrations applied successfully.\n");
$con->close();
exit(0);
