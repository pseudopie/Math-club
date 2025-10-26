<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Unauthorised']);
    exit;
}

$studentId = isset($_POST['student_id']) ? (int) $_POST['student_id'] : 0;
$taskId = isset($_POST['task_id']) ? (int) $_POST['task_id'] : 0;
$action = $_POST['action'] ?? '';

if ($studentId <= 0 || $taskId <= 0 || !in_array($action, ['approve', 'revision'], true)) {
    echo json_encode(['ok' => false, 'error' => 'Invalid parameters']);
    exit;
}

$status = $action === 'approve' ? 2 : 3;

$update = $pdo->prepare('UPDATE student_task SET status = ?, last_updated = NOW() WHERE student_id = ? AND task_id = ?');
$update->execute([$status, $studentId, $taskId]);

$message = $action === 'approve' ? 'Task approved and student notified.' : 'Marked as needing revision.';

echo json_encode(['ok' => true, 'message' => $message]);
