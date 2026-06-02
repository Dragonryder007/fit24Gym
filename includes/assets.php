<?php
/**
 * Versioned asset URLs — cache busts when the file on disk changes (production-friendly).
 */
declare(strict_types=1);

/**
 * @param string $webPath Path from site root, e.g. /css/style.css or css/style.css
 */
function asset_url(string $webPath): string
{
    $webPath = '/' . ltrim($webPath, '/');
    $full = ROOT_PATH . $webPath;
    $v = is_readable($full) ? (string) filemtime($full) : (string) time();

    return $webPath . '?v=' . rawurlencode($v);
}

function h_asset(string $webPath): string
{
    return htmlspecialchars(asset_url($webPath), ENT_QUOTES, 'UTF-8');
}
