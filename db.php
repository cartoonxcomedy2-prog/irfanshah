<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/schema.php';

$host = 'localhost';
$database = 'azlantra_youth_affair';
$username = 'azlantra_irfanuser';
$password = 'CHANGE_THIS_DB_PASSWORD';
$port = '3306';
$charset = 'utf8mb4';

$host = getenv('DB_HOST') ?: $host;
$database = getenv('DB_NAME') ?: $database;
$username = getenv('DB_USER') ?: $username;
$envPassword = getenv('DB_PASS');
if ($envPassword !== false && $envPassword !== '') {
    $password = (string) $envPassword;
}
$port = getenv('DB_PORT') ?: $port;
$charset = getenv('DB_CHARSET') ?: $charset;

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
    http_response_code(500);
    die('Database connection failed. Verify cPanel DB host/user/password and import database.sql.');
}
