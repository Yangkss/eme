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
    SELECT o.id, o.name, o.contact, o.email, o.status,
           COUNT(a.id) as pets_count
    FROM owners o
    LEFT JOIN animals a ON o.id = a.owner_id
    GROUP BY o.id
    ORDER BY o.name
");
$owners = $stmt->fetchAll();
echo json_encode($owners);
?>