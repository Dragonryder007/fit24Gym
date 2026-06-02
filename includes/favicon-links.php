<?php
declare(strict_types=1);
/**
 * Favicon markup. Browsers request /favicon.ico by default — keep favicon.ico at web root
 * or rely on .htaccess mapping in .htaccess (see project .htaccess).
 */
?>
<link rel="icon" href="/favicon.ico" sizes="32x32">
<link rel="icon" href="<?= h_asset('/img/favicon-48.png') ?>" type="image/png" sizes="48x48">
<link rel="icon" href="<?= h_asset('/img/favicon-32.png') ?>" type="image/png" sizes="32x32">
<link rel="icon" href="<?= h_asset('/img/favicon-16.png') ?>" type="image/png" sizes="16x16">
<link rel="apple-touch-icon" href="<?= h_asset('/img/apple-touch-icon.png') ?>" sizes="180x180">
