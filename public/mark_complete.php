<?php
session_start();
header('Content-Type: application/json');
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['ok' => false, 'error' => 'Not authenticated.']);
    exit;
}

$studentId = (int) $_SESSION['student_id'];
$taskId = isset($_POST['task_id']) ? (int) $_POST['task_id'] : 0;

if ($taskId <= 0) {
    echo json_encode(['ok' => false, 'error' => 'Invalid task.']);
    exit;
}

$stmt = $pdo->prepare('SELECT status FROM student_task WHERE student_id = ? AND task_id = ?');
$stmt->execute([$studentId, $taskId]);
$row = $stmt->fetch();

if (!$row) {
    echo json_encode(['ok' => false, 'error' => 'Task not found.']);
    exit;
}

if ((int) $row['status'] !== 0) {
    echo json_encode(['ok' => false, 'error' => 'Task already submitted.']);
    exit;
}

$update = $pdo->prepare('UPDATE student_task SET status = 1, last_updated = NOW() WHERE student_id = ? AND task_id = ?');
$update->execute([$studentId, $taskId]);

echo json_encode(['ok' => true]);
