<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    header('Location: tutor_login.php');
    exit;
}

$tasks = $pdo->query('SELECT t.task_id, t.task_name, t.topic, t.difficulty_level, t.date_due, t.active, g.group_name
    FROM tasks t
    LEFT JOIN groups g ON t.group_id = g.group_id
    ORDER BY t.date_due DESC')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $taskId = (int) ($_POST['task_id'] ?? 0);
    $active = isset($_POST['active']) ? 1 : 0;
    $update = $pdo->prepare('UPDATE tasks SET active = ? WHERE task_id = ?');
    $update->execute([$active, $taskId]);
    header('Location: toggle_task.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toggle tasks · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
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
    <h2 class="fw-semibold mb-4">Activate or deactivate tasks</h2>
    <?php if (!$tasks): ?>
        <div class="alert alert-info">No tasks have been created yet.</div>
    <?php else: ?>
        <div class="table-responsive shadow-sm">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Task</th>
                        <th>Group</th>
                        <th>Topic</th>
                        <th>Difficulty</th>
                        <th>Due</th>
                        <th>Status</th>
                        <th class="text-center">Toggle</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= htmlspecialchars($task['task_name']) ?></td>
                        <td><?= htmlspecialchars($task['group_name'] ?? 'All groups') ?></td>
                        <td><?= htmlspecialchars($task['topic']) ?></td>
                        <td><span class="badge difficulty-badge difficulty-<?= strtolower($task['difficulty_level']) ?>"><?= htmlspecialchars($task['difficulty_level']) ?></span></td>
                        <td><?= htmlspecialchars(date('d M Y', strtotime($task['date_due']))) ?></td>
                        <td><?= $task['active'] ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-secondary">Inactive</span>' ?></td>
                        <td class="text-center">
                            <form method="post" class="d-inline">
                                <input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">
                                <div class="form-check form-switch d-flex justify-content-center">
                                    <input class="form-check-input" type="checkbox" name="active" onchange="this.form.submit()" <?= $task['active'] ? 'checked' : '' ?>>
                                </div>
                            </form>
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
</body>
</html>
