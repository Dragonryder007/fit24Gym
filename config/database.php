<?php
/**
 * FIT24 - Database Configuration
 * Update these values for your Hostinger MySQL database
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'u197726555_fit24');
define('DB_USER', 'u197726555_admin');
define('DB_PASS', 'admin@Fit24');

require_once __DIR__ . '/../includes/schema_ensure.php';

function getDb(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("SET time_zone = '+05:30'"); // India (IST)
        fit24_ensure_users_regulations_column($pdo);
        fit24_ensure_users_form_filled_date_column($pdo);
    }
    return $pdo;
}
