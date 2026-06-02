<?php
/**
 * FIT24 - Membership Form
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/visit_tracker.php';
trackVisit();

$PAGE_SEO = [
    'title' => 'Join FIT24 | Membership Registration | JP Nagar',
    'description' => 'Register for FIT24 membership in JP Nagar, Bengaluru. Complete your details and start your fitness journey with elite coaching and facilities.',
    'path' => '/join',
    'og_image' => '/img/about-facility.png',
];
include __DIR__ . '/templates/admin-register.php';
