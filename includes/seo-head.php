<?php
/**
 * FIT24 — meta tags, canonical, Open Graph, Twitter, optional LocalBusiness JSON-LD.
 * Requires config.php (BASE_URL). Set $PAGE_SEO in the parent script before including the template.
 */
declare(strict_types=1);

$seo = is_array($PAGE_SEO ?? null) ? $PAGE_SEO : [];

$title = (string) ($seo['title'] ?? 'FIT24 | Elite Fitness - JP Nagar');
$description = trim((string) ($seo['description'] ?? ''));
$path = (string) ($seo['path'] ?? '/');
if ($path === '') {
    $path = '/';
}
$ogImagePath = (string) ($seo['og_image'] ?? '/img/about-facility.png');
$ogType = (string) ($seo['og_type'] ?? 'website');
$noindex = !empty($seo['noindex']);
$includeGymSchema = !empty($seo['include_gym_schema']);

$base = rtrim(BASE_URL, '/');
$canonicalPath = $path === '/' ? '/' : $path;
$canonicalUrl = $base . ($canonicalPath === '/' ? '/' : $canonicalPath);
$ogImageUrl = $base . (str_starts_with($ogImagePath, '/') ? $ogImagePath : '/' . $ogImagePath);

echo '<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . "</title>\n";

if ($noindex) {
    echo '<meta name="robots" content="noindex, nofollow">' . "\n";
} else {
    echo '<meta name="robots" content="index, follow">' . "\n";
}

if ($description !== '') {
    echo '<meta name="description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '">' . "\n";
}

echo '<link rel="canonical" href="' . htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";

echo '<meta property="og:type" content="' . htmlspecialchars($ogType, ENT_QUOTES, 'UTF-8') . '">' . "\n";
echo '<meta property="og:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">' . "\n";
if ($description !== '') {
    echo '<meta property="og:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '">' . "\n";
}
echo '<meta property="og:url" content="' . htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";
echo '<meta property="og:image" content="' . htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";
echo '<meta property="og:locale" content="en_IN">' . "\n";
echo '<meta property="og:site_name" content="' . htmlspecialchars('FIT24 Fitness Club JP Nagar', ENT_QUOTES, 'UTF-8') . '">' . "\n";

echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
echo '<meta name="twitter:title" content="' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '">' . "\n";
if ($description !== '') {
    echo '<meta name="twitter:description" content="' . htmlspecialchars($description, ENT_QUOTES, 'UTF-8') . '">' . "\n";
}
echo '<meta name="twitter:image" content="' . htmlspecialchars($ogImageUrl, ENT_QUOTES, 'UTF-8') . '">' . "\n";

if ($includeGymSchema) {
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ExerciseGym',
        'name' => 'FIT24 Fitness Club JP Nagar',
        'alternateName' => ['FIT24', 'FIT24 JP Nagar', 'FIT24 Bengaluru'],
        'description' => $description !== '' ? $description : 'Elite fitness gym in JP Nagar, Bengaluru. Personal training, transformation programs, and premium equipment.',
        'url' => $base . '/',
        'image' => $ogImageUrl,
        'telephone' => '+91-9743777871',
        'email' => 'contact@fit24.fitness',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => '20 Vishnu Tower, 3rd Floor, Above Girias, 9th Cross, Indira Gandhi Circle, 1st Phase',
            'addressLocality' => 'Bengaluru',
            'addressRegion' => 'Karnataka',
            'postalCode' => '560078',
            'addressCountry' => 'IN',
        ],
        'geo' => [
            '@type' => 'GeoCoordinates',
            'latitude' => 12.9109107,
            'longitude' => 77.5809062,
        ],
        'priceRange' => '₹₹',
    ];
    $json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($json !== false) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n";
    }

    $webSite = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'FIT24 Fitness Club JP Nagar',
        'alternateName' => 'FIT24',
        'url' => $base . '/',
        'description' => $description !== '' ? $description : 'Elite fitness gym in JP Nagar, Bengaluru — personal training, transformations, and premium equipment.',
        'inLanguage' => 'en-IN',
    ];
    $webJson = json_encode($webSite, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    if ($webJson !== false) {
        echo '<script type="application/ld+json">' . $webJson . '</script>' . "\n";
    }
}
