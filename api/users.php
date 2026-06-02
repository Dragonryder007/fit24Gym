<?php
/**
 * GET /api/admin/users - List all registered members
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdminApi();

header('Content-Type: application/json');

try {
    $pdo = getDb();
    $sqlFull = 'SELECT id, name, address, primary_no as primaryNo, secondary_no as secondaryNo, email, dob, form_filled_date as formFilledDate, signature, regulations_accepted as regulationsAccepted, registration_date as registrationDate FROM users ORDER BY registration_date DESC';
    $sqlNoFormDate = 'SELECT id, name, address, primary_no as primaryNo, secondary_no as secondaryNo, email, dob, signature, regulations_accepted as regulationsAccepted, registration_date as registrationDate FROM users ORDER BY registration_date DESC';
    $sqlLegacy = 'SELECT id, name, address, primary_no as primaryNo, secondary_no as secondaryNo, email, dob, signature, registration_date as registrationDate FROM users ORDER BY registration_date DESC';

    $stmt = null;
    $lastQueryErr = null;
    foreach ([$sqlFull, $sqlNoFormDate, $sqlLegacy] as $sql) {
        try {
            $stmt = $pdo->query($sql);
            $lastQueryErr = null;
            break;
        } catch (PDOException $e) {
            $lastQueryErr = $e;
            $info = $e->errorInfo ?? [];
            $unknownCol = (isset($info[1]) && (int) $info[1] === 1054)
                || stripos($e->getMessage(), 'Unknown column') !== false;
            if (!$unknownCol || $sql === $sqlLegacy) {
                throw $e;
            }
        }
    }
    if ($stmt === null) {
        throw $lastQueryErr ?? new Exception('Users query failed');
    }

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($users as &$u) {
        if (isset($u['registrationDate']) && $u['registrationDate'] !== null) {
            $u['registrationDate'] = date('c', strtotime($u['registrationDate']));
        }
        // Avoid empty() — PHP treats string "0" as empty; use explicit int compare
        $u['regulationsAccepted'] = ((int) ($u['regulationsAccepted'] ?? 0)) === 1;
    }
    unset($u);

    echo json_encode($users);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
