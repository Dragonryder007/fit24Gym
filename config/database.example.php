<?php
/**
 * FIT24 - Database Configuration (EXAMPLE)
 * 
 * 1. Copy this file to database.php
 * 2. Replace the values below with your Hostinger MySQL credentials
 * 3. Never commit database.php with real passwords to git
 */
define('DB_HOST', 'localhost');              // Usually 'localhost' on Hostinger
define('DB_NAME', 'u123456789_fit24');       // Your Hostinger database name (from hPanel)
define('DB_USER', 'u123456789_fit24user');   // Your Hostinger database username
define('DB_PASS', 'your_secure_password');  // Your database password

function getDb(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("SET time_zone = '+05:30'"); // India (IST)
    }
    return $pdo;
}
