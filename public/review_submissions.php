<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    header('Location: tutor_login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT st.student_id, st.task_id, st.status, u.first_name, u.last_name, g.group_name, t.task_name, t.topic, t.difficulty_level, t.date_due
    FROM student_task st
    JOIN users u ON st.student_id = u.id
    LEFT JOIN groups g ON u.group_id = g.group_id
    JOIN tasks t ON st.task_id = t.task_id
    WHERE st.status IN (1,3)
    ORDER BY t.date_due ASC');
$stmt->execute();
$submissions = $stmt->fetchAll();

$statusLabels = [
    1 => 'Pending Review',
    3 => 'Needs Revision'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review submissions · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand" href="tutor_dashboard.php">Math Mentor Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="tutor_dashboard.php">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
    <h2 class="fw-semibold mb-4">Review submissions</h2>
    <?php if (!$submissions): ?>
        <div class="alert alert-info">No submissions awaiting review.</div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle" id="submission-table">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Group</th>
                        <th>Task</th>
                        <th>Topic</th>
                        <th>Difficulty</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr id="row-<?= $submission['student_id'] ?>-<?= $submission['task_id'] ?>">
                        <td><?= htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']) ?></td>
                        <td><?= htmlspecialchars($submission['group_name'] ?? 'Unassigned') ?></td>
                        <td><?= htmlspecialchars($submission['task_name']) ?></td>
                        <td><?= htmlspecialchars($submission['topic']) ?></td>
                        <td><span class="badge difficulty-badge difficulty-<?= strtolower($submission['difficulty_level']) ?>"><?= htmlspecialchars($submission['difficulty_level']) ?></span></td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($submission['date_due']))) ?></td>
                        <td><span class="badge bg-secondary" id="status-<?= $submission['student_id'] ?>-<?= $submission['task_id'] ?>"><?= $statusLabels[$submission['status']] ?></span></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-success" data-action="approve" data-student="<?= $submission['student_id'] ?>" data-task="<?= $submission['task_id'] ?>">Approve</button>
                                <button class="btn btn-danger" data-action="revision" data-student="<?= $submission['student_id'] ?>" data-task="<?= $submission['task_id'] ?>">Needs revision</button>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
$('#submission-table button').on('click', function () {
    const button = $(this);
    const studentId = button.data('student');
    const taskId = button.data('task');
    const action = button.data('action');

    $.ajax({
        url: 'update_status.php',
        method: 'POST',
        dataType: 'json',
        data: {
            student_id: studentId,
            task_id: taskId,
            action: action
        },
        success(response) {
            if (!response.ok) {
                Swal.fire('Error', response.error ?? 'Unable to update status.', 'error');
                return;
            }
            $('#row-' + studentId + '-' + taskId).fadeOut(300, function () {
                $(this).remove();
            });
            Swal.fire('Updated', response.message, 'success');
        },
        error() {
            Swal.fire('Error', 'Could not reach the server.', 'error');
        }
    });
});
</script>
</body>
</html>
