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
    SELECT v.id, a.name as animal_name, v.vaccine_type,
           v.date_administered, v.next_due, v.status
    FROM vaccinations v
    JOIN animals a ON v.animal_id = a.id
    ORDER BY v.date_administered DESC
");
$vaccinations = $stmt->fetchAll();
echo json_encode($vaccinations);
?>