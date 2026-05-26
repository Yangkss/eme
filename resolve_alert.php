<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$alertId = $data['id'] ?? 0;

if (!$alertId) {
    echo json_encode(['success' => false, 'message' => 'Alert ID required']);
    exit;
}

$stmt = $pdo->prepare("UPDATE alerts SET is_resolved = 1 WHERE id = ?");
$stmt->execute([$alertId]);

if ($stmt->rowCount() > 0) {
    echo json_encode(['success' => true, 'message' => 'Alert resolved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Alert not found or already resolved']);
}
?>