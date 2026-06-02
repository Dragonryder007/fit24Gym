<?php
/**
 * FIT24 - Homepage
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/visit_tracker.php';
trackVisit();

$PAGE_SEO = [
    'title' => 'FIT24 Fitness Club JP Nagar | Gym & Personal Training Bengaluru',
    'description' => 'FIT24 is JP Nagar’s elite gym — personal training, fat-loss and transformation programs, premium equipment, and expert coaches. Visit FIT24 Fitness Club, Bengaluru.',
    'path' => '/',
    'og_image' => '/img/about-facility.png',
    'include_gym_schema' => true,
];
include __DIR__ . '/templates/index.php';
