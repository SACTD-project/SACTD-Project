<?php
// Load environment variables from project root .env file if present.
// Existing server/runtime environment variables take precedence.
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '' || $line[0] === '#' || strpos($line, '=') === false) {
                continue;
            }
            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            if ($key === '') {
                continue;
            }
            if (
                strlen($value) >= 2 &&
                (($value[0] === '"' && $value[strlen($value) - 1] === '"') ||
                 ($value[0] === "'" && $value[strlen($value) - 1] === "'"))
            ) {
                $value = substr($value, 1, -1);
            }
            if (getenv($key) === false) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Configure DB_HOST, DB_USER, DB_PASSWORD and DB_NAME in .env or the PHP runtime.
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD');
$dbname = getenv('DB_NAME') ?: '';

if ($password === false) {
    $password = '';
}

if ($dbname === '') {
    error_log('Database configuration error: DB_NAME is not set.');
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Database configuration error: DB_NAME is not set in .env or environment.\n");
        exit(1);
    }
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again shortly.');
}

mysqli_report(MYSQLI_REPORT_OFF);
$con = @new mysqli($servername, $username, $password, $dbname);

if ($con->connect_errno) {
    error_log('NVTI database connection failed (code ' . $con->connect_errno . '): ' . $con->connect_error);
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Database connection failed (' . $con->connect_errno . '): ' . $con->connect_error . "\n");
        exit(1);
    }
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again shortly.');
}

if (!$con->set_charset('utf8mb4')) {
    error_log('NVTI database charset setup failed (code ' . $con->errno . ').');
    $con->close();
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Database charset setup failed.\n");
        exit(1);
    }
    http_response_code(503);
    exit('The database is temporarily unavailable. Please try again shortly.');
}
?>
