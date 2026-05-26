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
    SELECT a.registration_number, a.name, a.status, a.registration_date,
           o.name as owner_name
    FROM animals a
    LEFT JOIN owners o ON a.owner_id = o.id
    ORDER BY a.registration_date DESC
    LIMIT 5
");
$registrations = $stmt->fetchAll();
echo json_encode($registrations);
?>