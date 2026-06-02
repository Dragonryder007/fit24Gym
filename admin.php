<?php
/**
 * FIT24 - Admin Dashboard (requires server-side session login)
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
requireAdminPage();
require_once __DIR__ . '/includes/visit_tracker.php';
trackVisit();

$PAGE_SEO = [
    'title' => 'FIT24 - Admin Dashboard',
    'description' => 'FIT24 administration.',
    'path' => '/admin',
    'noindex' => true,
];
include __DIR__ . '/templates/admin-dashboard.php';
