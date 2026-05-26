<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->query("
    SELECT description, created_at,
           TIMESTAMPDIFF(HOUR, created_at, NOW()) as hours_ago,
           TIMESTAMPDIFF(DAY, created_at, NOW()) as days_ago
    FROM activity_logs
    ORDER BY created_at DESC
    LIMIT 10
");
$activities = $stmt->fetchAll();

// Format time_ago string
foreach ($activities as &$act) {
    if ($act['hours_ago'] < 1) {
        $act['time_ago'] = 'Just now';
    } elseif ($act['hours_ago'] < 24) {
        $act['time_ago'] = $act['hours_ago'] . ' hour(s) ago';
    } else {
        $act['time_ago'] = $act['days_ago'] . ' day(s) ago';
    }
    // Assign a default icon based on action_type (optional)
    $act['icon'] = 'fa-bell';
}
echo json_encode($activities);
?>