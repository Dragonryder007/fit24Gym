<?php
/**
 * POST /api/admin/login — JSON { "username": "...", "password": "..." }
 * Sets PHP session on success.
 */
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$username = trim($input['username'] ?? '');
$password = $input['password'] ?? '';

if ($username === '' || $password === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Username and password required']);
    exit;
}

try {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row || !password_verify($password, $row['password_hash'])) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid username or password']);
        exit;
    }

    $_SESSION['admin_id'] = (int) $row['id'];
    $_SESSION['admin_username'] = $row['username'];

    echo json_encode(['ok' => true, 'username' => $row['username']]);
} catch (Exception $e) {
    http_response_code(500);
    $msg = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false)
        ? $e->getMessage()
        : 'Server error';
    echo json_encode(['error' => $msg]);
}
