<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/schema.php';

$host = getenv('DB_HOST') ?: '127.0.0.1';
$database = getenv('DB_NAME') ?: 'youth_affair';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';
$port = getenv('DB_PORT') ?: '3306';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

$databaseUrl = getenv('DATABASE_URL');
if ($databaseUrl !== false && trim($databaseUrl) !== '') {
    $parsedUrl = parse_url((string) $databaseUrl);
    if (is_array($parsedUrl)) {
        if (!empty($parsedUrl['host'])) {
            $host = (string) $parsedUrl['host'];
        }
        if (!empty($parsedUrl['port'])) {
            $port = (string) $parsedUrl['port'];
        }
        if (!empty($parsedUrl['user'])) {
            $username = (string) $parsedUrl['user'];
        }
        if (array_key_exists('pass', $parsedUrl)) {
            $password = (string) ($parsedUrl['pass'] ?? '');
        }
        if (!empty($parsedUrl['path'])) {
            $database = ltrim((string) $parsedUrl['path'], '/');
        }
    }
}

$dsn = "mysql:host={$host};port={$port};dbname={$database};charset={$charset}";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $username, $password, $options);
    ensure_database_schema($pdo);
} catch (PDOException $exception) {
    error_log(
        sprintf(
            '[DB_CONNECTION_ERROR] %s | host=%s port=%s db=%s user=%s',
            $exception->getMessage(),
            $host,
            $port,
            $database,
            $username
        )
    );

    http_response_code(500);

    if (getenv('SHOW_DB_ERROR') === '1') {
        die('Database connection failed: ' . $exception->getMessage());
    }

    die('Database connection failed. Verify DB env values or import database.sql for local setup.');
}
