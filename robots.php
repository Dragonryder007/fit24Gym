<?php
/**
 * Dynamic robots.txt — Disallow admin; sitemap URL matches live host.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

header('Content-Type: text/plain; charset=UTF-8');

$base = rtrim(BASE_URL, '/');

echo "User-agent: *\n";
echo "Allow: /\n";
echo "\n";
echo "Disallow: /admin\n";
echo "Disallow: /admin.php\n";
echo "Disallow: /admin-login\n";
echo "Disallow: /admin-login.php\n";
echo "Disallow: /api/\n";
echo "\n";
echo 'Sitemap: ' . $base . "/sitemap.xml\n";
