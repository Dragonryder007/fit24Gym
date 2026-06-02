<?php
/**
 * Page Visit Tracker - Tracks homepage, membership-form, admin, join, bmi-calculator
 */
require_once __DIR__ . '/../config/database.php';

function trackVisit(): void {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $uri = strtok($uri, '?');
    
    $trackUris = ['/', '/index.php', '/membership-form', '/membership-form.php', '/admin', '/admin.php', '/admin-login', '/admin-login.php', '/join', '/join.php', '/bmi-calculator', '/bmi-calculator.php'];
    $track = false;
    foreach ($trackUris as $u) {
        if ($uri === $u || strpos($uri, $u) === 0) {
            $track = true;
            break;
        }
    }
    if (!$track || preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|woff|woff2)$/i', $uri)) {
        return;
    }

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    if (strpos($ip, ',') !== false) {
        $ip = trim(explode(',', $ip)[0]);
    }
    $ua = $_SERVER['HTTP_USER_AGENT'] ?? '';

    try {
        $pdo = getDb();
        $stmt = $pdo->prepare('INSERT INTO page_visits (ip_address, user_agent, page_url) VALUES (?, ?, ?)');
        $stmt->execute([$ip, $ua, $uri]);
    } catch (Exception $e) {
        // Silent fail for tracking
    }
}
