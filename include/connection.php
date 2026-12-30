<?php
if (!function_exists('sactd_env')) {
    function sactd_env(string $key, ?string $default = null): ?string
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
}

// Load environment variables from project root .env file if present.
// Existing server/runtime environment variables take precedence.
$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile) && is_readable($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines !== false) {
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
}

// Configure DB_HOST, DB_USER, DB_PASSWORD and DB_NAME in .env or the PHP runtime.
$servername = sactd_env('DB_HOST');
$servername = ($servername !== null && $servername !== '') ? $servername : 'localhost';
$username = sactd_env('DB_USER');
$username = ($username !== null && $username !== '') ? $username : 'root';
$password = sactd_env('DB_PASSWORD', '');
$dbname = sactd_env('DB_NAME', '');

if ($dbname === '') {
    $envStatus = is_file($envFile)
        ? (is_readable($envFile) ? 'present and readable' : 'present but not readable')
        : 'not found';
    error_log('Database configuration error: DB_NAME is not set (.env ' . $envStatus . ' at ' . $envFile . ').');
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
