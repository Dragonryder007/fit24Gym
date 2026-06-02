<?php
/**
 * Generate a bcrypt hash for updating admin password in MySQL.
 * Usage (CLI): php scripts/hash-password.php "YourNewPassword"
 * Then update admins SET password_hash = '<output>' WHERE username = 'fit24admin';
 */
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('CLI only');
}
$pass = $argv[1] ?? '';
if ($pass === '') {
    fwrite(STDERR, "Usage: php hash-password.php \"YourNewPassword\"\n");
    exit(1);
}
echo password_hash($pass, PASSWORD_DEFAULT) . PHP_EOL;
