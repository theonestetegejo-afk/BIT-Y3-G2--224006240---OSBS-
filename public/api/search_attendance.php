<?php
// public/api/search_attendance.php
require_once '../../config/database.php';
require_once '../../app/Helpers/security.php';

header('Content-Type: application/json');

// Security Check: Ensure user is Admin
if (!isLoggedIn() || $_SESSION['role'] !== 'admin') {
    echo json_encode(['error' => 'Unauthorized']);
    http_response_code(401);
    exit();
}

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : '';

$sql = "
    SELECT a.*, s.full_name, s.reg_number, b.plate_no 
    FROM attendance_logs a 
    JOIN students s ON a.student_id = s.student_id 
    JOIN buses b ON a.bus_id = b.bus_id 
    WHERE 1=1
";
$params = [];

if (!empty($query)) {
    $sql .= " AND (s.full_name LIKE ? OR s.reg_number LIKE ?)";
    $params[] = "%$query%";
    $params[] = "%$query%";
}

if (!empty($date)) {
    $sql .= " AND a.date = ?";
    $params[] = $date;
}

$sql .= " ORDER BY a.boarded_at DESC LIMIT 50";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$logs = $stmt->fetchAll();

// Format data for JSON
$response = [];
foreach ($logs as $log) {
    $response[] = [
        'id' => $log['log_id'],
        'date' => $log['date'],
        'student_name' => $log['full_name'],
        'reg_number' => $log['reg_number'],
        'bus_plate' => $log['plate_no'],
        'boarded_at' => date('H:i:s', strtotime($log['boarded_at'])),
        'alighted_at' => $log['alighted_at'] ? date('H:i:s', strtotime($log['alighted_at'])) : null,
        'status' => $log['alighted_at'] ? 'Completed' : 'On Board'
    ];
}

echo json_encode($response);