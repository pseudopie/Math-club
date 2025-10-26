<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    header('Location: tutor_login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT st.student_id, st.task_id, st.status, u.first_name, u.last_name, g.group_name, t.task_name, t.date_due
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
    <title>Tutor Dashboard · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="tutor_dashboard.php">Math Mentor Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item me-lg-3 text-light">Welcome, <?= htmlspecialchars($_SESSION['tutor_name']) ?></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
    <h2 class="fw-semibold mb-4">Submissions requiring attention</h2>
    <?php if (!$submissions): ?>
        <div class="alert alert-success shadow-sm">All caught up! No pending submissions right now.</div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Group</th>
                        <th>Task</th>
                        <th>Due</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><?= htmlspecialchars($submission['first_name'] . ' ' . $submission['last_name']) ?></td>
                        <td><?= htmlspecialchars($submission['group_name'] ?? 'Unassigned') ?></td>
                        <td><?= htmlspecialchars($submission['task_name']) ?></td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($submission['date_due']))) ?></td>
                        <td><span class="badge bg-warning text-dark"><?= $statusLabels[$submission['status']] ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="row g-3 mt-4">
        <div class="col-md-3">
            <a class="btn btn-primary w-100" href="create_task.php">Create new task</a>
        </div>
        <div class="col-md-3">
            <a class="btn btn-warning w-100" href="review_submissions.php">Review submissions</a>
        </div>
        <div class="col-md-3">
            <a class="btn btn-info w-100" href="reports.php">Performance reports</a>
        </div>
        <div class="col-md-3">
            <a class="btn btn-secondary w-100" href="toggle_task.php">Toggle tasks</a>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
