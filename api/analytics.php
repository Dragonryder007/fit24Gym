    <?php
/**
 * GET /api/analytics - Dashboard analytics data for admin
 */
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

requireAdminApi();

header('Content-Type: application/json');

try {
    $pdo = getDb();

    $statsStmt = $pdo->query('SELECT COUNT(*) AS totalVisits, COUNT(DISTINCT ip_address) AS uniqueVisitors FROM page_visits');
    $stats = $statsStmt->fetch(PDO::FETCH_ASSOC);

    $visitStmt = $pdo->query('SELECT ip_address AS ipAddress, user_agent AS userAgent, page_url AS pageUrl, visit_time AS visitTime FROM page_visits ORDER BY visit_time DESC LIMIT 20');
    $recentVisits = $visitStmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($recentVisits as &$visit) {
        if (!empty($visit['visitTime'])) {
            $visit['visitTime'] = date('c', strtotime($visit['visitTime']));
        }
    }
    unset($visit);

    echo json_encode([
        'totalVisits' => (int) ($stats['totalVisits'] ?? 0),
        'uniqueVisitors' => (int) ($stats['uniqueVisitors'] ?? 0),
        'recentVisits' => $recentVisits,
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error']);
}
