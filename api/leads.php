<?php
/**
 * GET /api/admin/leads - List all WhatsApp leads
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdminApi();

header('Content-Type: application/json');

try {
    $pdo = getDb();
    $stmt = $pdo->query('SELECT id, name, email, phone, registration_date as registrationDate FROM leads ORDER BY registration_date DESC');
    $leads = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($leads as &$l) {
        if (isset($l['registrationDate'])) {
            $l['registrationDate'] = date('c', strtotime($l['registrationDate']));
        }
    }
    
    echo json_encode($leads);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
