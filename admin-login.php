<?php
/**
 * FIT24 - Admin Login
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
if (isAdminLoggedIn()) {
    header('Location: /admin.php');
    exit;
}
require_once __DIR__ . '/includes/visit_tracker.php';
trackVisit();

$PAGE_SEO = [
    'title' => 'FIT24 - Admin Login',
    'description' => 'Staff sign-in for FIT24 admin.',
    'path' => '/admin-login',
    'noindex' => true,
];
include __DIR__ . '/templates/admin-login.php';
