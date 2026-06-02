<?php
/**
 * Router for PHP built-in server - mimics .htaccess URL rewrites
 * Run from this directory: php -S localhost:8080 router.php
 *
 * Without this router, `php -S localhost:8080` serves index.php for unknown paths,
 * so /bmi-calculator would show the homepage — use router.php or link to /bmi-calculator.php
 */
chdir(__DIR__);
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$uri = rtrim($uri, '/') ?: '/';

// Root favicon: built-in server serves static file if present; else map to PNG
if ($uri === '/favicon.ico') {
    $ico = __DIR__ . '/favicon.ico';
    $png = __DIR__ . '/img/favicon-32.png';
    if (is_readable($ico)) {
        return false;
    }
    if (is_readable($png)) {
        header('Content-Type: image/png');
        header('Cache-Control: public, max-age=86400');
        readfile($png);
        return true;
    }
}

// SEO / crawlers (matches .htaccess rewrites)
$utilityRoutes = [
    '/robots.txt' => 'robots.php',
    '/sitemap.xml' => 'sitemap.php',
];
foreach ($utilityRoutes as $path => $file) {
    if ($uri === $path || strpos($uri, $path . '?') === 0) {
        $_SERVER['SCRIPT_NAME'] = '/' . $file;
        include __DIR__ . '/' . $file;
        return true;
    }
}

// API routes
$apiRoutes = [
    '/api/gallery-images' => 'api/gallery-images.php',
    '/api/gallery-images.php' => 'api/gallery-images.php',
    '/api/admin/login' => 'api/admin/login.php',
    '/api/admin/login.php' => 'api/admin/login.php',
    '/api/admin/logout' => 'api/admin/logout.php',
    '/api/admin/logout.php' => 'api/admin/logout.php',
    '/api/admin/users' => 'api/users.php',
    '/api/users.php' => 'api/users.php',
    '/api/admin/leads' => 'api/leads.php',
    '/api/leads.php' => 'api/leads.php',
    '/api/admin/analytics' => 'api/analytics.php',
    '/api/analytics.php' => 'api/analytics.php',
    '/api/admin/register-user' => 'api/register-user.php',
    '/api/register-user.php' => 'api/register-user.php',
    '/api/leads' => 'api/save-lead.php',
    '/api/save-lead.php' => 'api/save-lead.php',
];

// Page routes
$pageRoutes = [
    '/admin-login' => 'admin-login.php',
    '/admin-login/' => 'admin-login.php',
    '/admin-login.php' => 'admin-login.php',
    '/admin' => 'admin.php',
    '/admin/' => 'admin.php',
    '/admin.php' => 'admin.php',
    '/membership-form' => 'membership-form.php',
    '/membership-form.php' => 'membership-form.php',
    '/join' => 'membership-form.php',
    '/bmi-calculator' => 'bmi-calculator.php',
    '/bmi-calculator/' => 'bmi-calculator.php',
    '/bmi-calculator.php' => 'bmi-calculator.php',
];

// Check API routes
foreach ($apiRoutes as $path => $file) {
    if ($uri === $path || strpos($uri, $path . '?') === 0) {
        $_SERVER['SCRIPT_NAME'] = '/' . $file;
        include __DIR__ . '/' . $file;
        return true;
    }
}

// Check page routes (only for exact match, not for static files)
if (!preg_match('/\.(css|js|png|jpg|jpeg|gif|ico|woff|woff2|svg)$/i', $uri)) {
    foreach ($pageRoutes as $path => $file) {
        if ($uri === $path || $uri === $path . '/') {
            $_SERVER['SCRIPT_NAME'] = '/' . $file;
            include __DIR__ . '/' . $file;
            return true;
        }
    }
}

// Explicitly handle homepage directory paths in built-in server
if ($uri === '/' || $uri === '/index.html' || $uri === '/index.php') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    include __DIR__ . '/index.php';
    return true;
}

// Let PHP serve the file normally (css, js, img, etc.)
return false;
