<?php
/**
 * FIT24 - BMI Calculator
 */
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/visit_tracker.php';
trackVisit();

$PAGE_SEO = [
    'title' => 'BMI Calculator | FIT24 JP Nagar',
    'description' => 'Free BMI calculator with fitness plan suggestions. FIT24 gym in JP Nagar, Bengaluru — check your body metrics and find the right program.',
    'path' => '/bmi-calculator.php',
    'og_image' => '/img/about-facility.png',
];
include __DIR__ . '/templates/bmi-calculator.php';
