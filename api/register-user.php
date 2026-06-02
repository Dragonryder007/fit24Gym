<?php
/**
 * POST /api/admin/register-user - Register new member
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true) ?: [];
$name = trim($input['name'] ?? '');
$address = trim($input['address'] ?? '');
$primaryNo = trim($input['primaryNo'] ?? '');
$secondaryNo = trim($input['secondaryNo'] ?? '');
$email = trim($input['email'] ?? '');
$dob = trim($input['dob'] ?? '');
$signature = $input['signature'] ?? '';
$regulationsAccepted = !empty($input['regulationsAccepted']);

// Always use server date (Asia/Kolkata from config) — not client-supplied.
if (!$regulationsAccepted) {
    http_response_code(400);
    echo json_encode(['error' => 'You must accept the club regulations.']);
    exit;
}

try {
    $pdo = getDb();
    $formFilledDate = date('Y-m-d');
    $paramsFull = [$name, $address, $primaryNo ?: null, $secondaryNo ?: null, $email, $dob ?: null, $formFilledDate, $signature ?: null];
    $paramsLegacy = [$name, $address, $primaryNo ?: null, $secondaryNo ?: null, $email, $dob ?: null, $signature ?: null];
    $insertTries = [
        ['sql' => 'INSERT INTO users (name, address, primary_no, secondary_no, email, dob, form_filled_date, signature, regulations_accepted, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, NOW())', 'params' => $paramsFull],
        ['sql' => 'INSERT INTO users (name, address, primary_no, secondary_no, email, dob, form_filled_date, signature, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())', 'params' => $paramsFull],
        ['sql' => 'INSERT INTO users (name, address, primary_no, secondary_no, email, dob, signature, regulations_accepted, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, 1, NOW())', 'params' => $paramsLegacy],
        ['sql' => 'INSERT INTO users (name, address, primary_no, secondary_no, email, dob, signature, registration_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())', 'params' => $paramsLegacy],
    ];
    $inserted = false;
    $lastInsertError = null;
    foreach ($insertTries as $try) {
        try {
            $stmt = $pdo->prepare($try['sql']);
            $stmt->execute($try['params']);
            $inserted = true;
            break;
        } catch (PDOException $e) {
            $lastInsertError = $e;
            $info = $e->errorInfo ?? [];
            $unknownCol = (isset($info[1]) && (int) $info[1] === 1054) || stripos($e->getMessage(), 'Unknown column') !== false;
            if (!$unknownCol) {
                throw $e;
            }
        }
    }
    if (!$inserted) {
        throw $lastInsertError ?? new Exception('Could not insert member');
    }
    echo json_encode(['message' => 'User registered successfully!']);
} catch (Exception $e) {
    http_response_code(500);
    $msg = (strpos($_SERVER['HTTP_HOST'] ?? '', 'localhost') !== false)
        ? $e->getMessage()
        : 'Database error';
    echo json_encode(['error' => $msg]);
}
