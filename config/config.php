<?php
/**
 * FIT24 - Application Configuration
 */
ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Timezone - India (IST = UTC+5:30)
date_default_timezone_set('Asia/Kolkata');

// Base URL (canonicals, OG, sitemap). Respects HTTPS + reverse-proxy forwarded proto on Hostinger.
$__https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
define('BASE_URL', ($__https ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost'));

// Paths
define('ROOT_PATH', dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/uploads/signatures');

require_once __DIR__ . '/../includes/assets.php';
