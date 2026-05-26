<?php
session_start();
header('Content-Type: application/json');
require_once '../config/db.php';

// Check if user is logged in (optional, but recommended)
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$stats = [];

// Total animals
$stmt = $pdo->query("SELECT COUNT(*) FROM animals");
$stats['total_animals'] = (int)$stmt->fetchColumn();

// Vaccinated this year
$stmt = $pdo->query("SELECT COUNT(*) FROM vaccinations WHERE YEAR(date_administered) = YEAR(CURDATE())");
$stats['vaccinated_this_year'] = (int)$stmt->fetchColumn();

// Pending renewals (animals with status = 'expired')
$stmt = $pdo->query("SELECT COUNT(*) FROM animals WHERE status = 'expired'");
$stats['pending_renewals'] = (int)$stmt->fetchColumn();

// Active alerts (not resolved)
$stmt = $pdo->query("SELECT COUNT(*) FROM alerts WHERE is_resolved = 0");
$stats['active_alerts'] = (int)$stmt->fetchColumn();

echo json_encode($stats);
?>