<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/includes/schema.php';

$host = getenv('DB_HOST') ?: 'localhost';
$database = getenv('DB_NAME') ?: 'azlantra_youth_affair';
$username = getenv('DB_USER') ?: 'azlantra_irfanuser';
$password = getenv('DB_PASS') !== false ? (string) getenv('DB_PASS') : '';
$port = getenv('DB_PORT') ?: '3306';
$charset = getenv('DB_CHARSET') ?: 'utf8mb4';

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
