<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stmt = $pdo->query("SELECT * FROM alerts WHERE is_resolved = 0 ORDER BY created_at DESC");
$alerts = $stmt->fetchAll();
echo json_encode($alerts);
?>