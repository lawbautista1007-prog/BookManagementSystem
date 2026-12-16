<?php
// Database connection (PDO). The host is "db" (the Docker service name), not localhost.
$host = getenv('DB_HOST') ?: 'db';
$name = getenv('DB_NAME') ?: 'book_management';
$user = getenv('DB_USER') ?: 'bookuser';
$pass = getenv('DB_PASSWORD') ?: '';

$pdo = null;
// MySQL can take a few seconds to start on first run, so retry.
for ($i = 0; $i < 15; $i++) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        break;
    } catch (PDOException $e) {
        sleep(2);
    }
}
if (!$pdo) {
    http_response_code(500);
    die('Database connection failed. Please wait a moment and refresh.');
}
