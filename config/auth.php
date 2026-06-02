<?php
/**
 * FIT24 - Server-side admin authentication
 * Include after config.php (session must be started).
 */
require_once __DIR__ . '/config.php';

function isAdminLoggedIn(): bool
{
    return isset($_SESSION['admin_id'], $_SESSION['admin_username'])
        && (int) $_SESSION['admin_id'] > 0;
}

/** Block unauthenticated API access (returns JSON 401). */
function requireAdminApi(): void
{
    if (!isAdminLoggedIn()) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }
}

/** Redirect to login if not authenticated (for HTML pages). */
function requireAdminPage(): void
{
    if (!isAdminLoggedIn()) {
        header('Location: /admin-login.php');
        exit;
    }
}
