<?php
/**
 * Dynamic XML sitemap — uses BASE_URL from the current host.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$base = rtrim(BASE_URL, '/');
$today = gmdate('Y-m-d');

$entries = [
    ['loc' => $base . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
    ['loc' => $base . '/bmi-calculator.php', 'changefreq' => 'monthly', 'priority' => '0.8'],
    ['loc' => $base . '/join', 'changefreq' => 'monthly', 'priority' => '0.8'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

foreach ($entries as $row) {
    echo '  <url>' . "\n";
    echo '    <loc>' . htmlspecialchars($row['loc'], ENT_XML1, 'UTF-8') . '</loc>' . "\n";
    echo '    <lastmod>' . $today . '</lastmod>' . "\n";
    echo '    <changefreq>' . htmlspecialchars($row['changefreq'], ENT_XML1, 'UTF-8') . '</changefreq>' . "\n";
    echo '    <priority>' . htmlspecialchars($row['priority'], ENT_XML1, 'UTF-8') . '</priority>' . "\n";
    echo '  </url>' . "\n";
}

echo '</urlset>';
