<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$studentId = (int) $_SESSION['student_id'];

// Update overdue statuses
$updateOverdue = $pdo->prepare('UPDATE student_task st JOIN tasks t ON st.task_id = t.task_id SET st.status = 4 WHERE st.student_id = ? AND st.status IN (0,1,3) AND t.date_due < CURDATE()');
$updateOverdue->execute([$studentId]);

$avatarStmt = $pdo->prepare('SELECT avatar FROM users WHERE id = ?');
$avatarStmt->execute([$studentId]);
$avatarRow = $avatarStmt->fetch();
$avatarPath = ($avatarRow && $avatarRow['avatar']) ? 'assets/uploads/' . $avatarRow['avatar'] : null;

$taskStmt = $pdo->prepare('SELECT st.task_id, st.status, st.last_updated, t.task_name, t.topic, t.difficulty_level, t.date_set, t.date_due
    FROM student_task st
    JOIN tasks t ON st.task_id = t.task_id
    WHERE st.student_id = ? AND t.active = 1
    ORDER BY t.date_due ASC');
$taskStmt->execute([$studentId]);
$tasks = $taskStmt->fetchAll();

$statusLabels = [
    0 => 'Not Done',
    1 => 'Pending Review',
    2 => 'Approved',
    3 => 'Needs Revision',
    4 => 'Overdue',
];

$statusClasses = [
    0 => 'bg-secondary',
    1 => 'bg-warning text-dark',
    2 => 'bg-success',
    3 => 'bg-danger',
    4 => 'bg-danger',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="#">Math Mentor Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item me-lg-3 text-light fw-semibold d-none d-lg-block">Hi, <?= htmlspecialchars($_SESSION['student_name']) ?></li>
        <li class="nav-item"><a class="nav-link" href="update_profile.php">Profile</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
    <div class="row align-items-center mb-4">
        <div class="col-auto">
            <?php if ($avatarPath): ?>
                <img class="rounded-circle shadow-sm dashboard-avatar" src="<?= htmlspecialchars($avatarPath) ?>" alt="Avatar">
            <?php else: ?>
                <div class="placeholder-avatar"><?= substr($_SESSION['student_name'], 0, 1) ?></div>
            <?php endif; ?>
        </div>
        <div class="col">
            <h2 class="fw-semibold mb-0">Welcome back, <?= htmlspecialchars($_SESSION['student_name']) ?>!</h2>
            <p class="text-muted mb-0">Here are the latest tasks assigned to you.</p>
        </div>
    </div>

    <?php if (!$tasks): ?>
        <div class="alert alert-info shadow-sm">No tasks have been assigned yet. Check again soon!</div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>Task</th>
                        <th>Topic</th>
                        <th>Difficulty</th>
                        <th>Set</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr id="task-row-<?= $task['task_id'] ?>">
                        <td><?= htmlspecialchars($task['task_name']) ?></td>
                        <td><?= htmlspecialchars($task['topic']) ?></td>
                        <td><span class="badge difficulty-badge difficulty-<?= strtolower($task['difficulty_level']) ?>"><?= htmlspecialchars($task['difficulty_level']) ?></span></td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($task['date_set']))) ?></td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($task['date_due']))) ?></td>
                        <td><span class="badge <?= $statusClasses[$task['status']] ?>" id="status-badge-<?= $task['task_id'] ?>"><?= $statusLabels[$task['status']] ?></span></td>
                        <td class="text-center">
                            <?php if ((int)$task['status'] === 0): ?>
                                <button class="btn btn-sm btn-success mark-complete" data-task-id="<?= $task['task_id'] ?>">Mark complete</button>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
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
<script src="assets/js/main.js"></script>
<script>
$('.mark-complete').on('click', function () {
    const taskId = $(this).data('task-id');
    const button = $(this);
    Swal.fire({
        title: 'Submit this task?',
        text: 'We will let Mr Sharma know you have finished the task.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes, submit',
        cancelButtonText: 'Cancel'
    }).then(result => {
        if (!result.isConfirmed) {
            return;
        }
        $.ajax({
            url: 'mark_complete.php',
            method: 'POST',
            dataType: 'json',
            data: {task_id: taskId},
            success(response) {
                if (response.ok) {
                    $('#status-badge-' + taskId).text('Pending Review').removeClass().addClass('badge bg-warning text-dark');
                    button.replaceWith('<span class="text-muted">—</span>');
                    Swal.fire('Submitted!', 'Your task has been sent for review.', 'success');
                } else {
                    Swal.fire('Error', response.error ?? 'Unable to update the task.', 'error');
                }
            },
            error() {
                Swal.fire('Error', 'Could not contact the server. Try again later.', 'error');
            }
        });
    });
});
</script>
</body>
</html>
