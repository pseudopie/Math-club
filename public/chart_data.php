<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Unauthorised']);
    exit;
}

$studentId = isset($_GET['student_id']) ? (int) $_GET['student_id'] : 0;
if ($studentId <= 0) {
    echo json_encode(['ok' => false, 'error' => 'Missing student.']);
    exit;
}

$query = $pdo->prepare('SELECT status, COUNT(*) as count FROM student_task WHERE student_id = ? GROUP BY status');
$query->execute([$studentId]);
$rows = $query->fetchAll();

$counts = [0 => 0, 1 => 0, 2 => 0, 3 => 0, 4 => 0];
foreach ($rows as $row) {
    $status = (int) $row['status'];
    if (isset($counts[$status])) {
        $counts[$status] = (int) $row['count'];
    }
}

echo json_encode([
    'ok' => true,
    'rows' => [
        ['Status', 'Count'],
        ['Approved', $counts[2]],
        ['Pending review', $counts[1]],
        ['Needs revision', $counts[3]],
        ['Not done / overdue', $counts[0] + $counts[4]],
    ],
]);
