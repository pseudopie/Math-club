<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['tutor_id'])) {
    header('Location: tutor_login.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $groupId = $_POST['group_id'] ?? '';
    $topic = trim($_POST['topic'] ?? '');
    $difficulty = $_POST['difficulty'] ?? '';
    $taskName = trim($_POST['task_name'] ?? '');
    $taskDesc = trim($_POST['task_desc'] ?? '');
    $dateSet = $_POST['date_set'] ?? '';
    $dateDue = $_POST['date_due'] ?? '';

    if ($groupId === '' || $topic === '' || $difficulty === '' || $taskName === '' || $dateSet === '' || $dateDue === '') {
        $errors[] = 'Please complete all required fields.';
    }

    if ($dateSet && $dateDue && strtotime($dateDue) < strtotime($dateSet)) {
        $errors[] = 'Due date cannot be before the set date.';
    }

    if (!$errors) {
        $insertTask = $pdo->prepare('INSERT INTO tasks (group_id, topic, difficulty_level, task_name, task_desc, date_set, date_due, active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)');
        $insertTask->execute([$groupId, $topic, $difficulty, $taskName, $taskDesc, $dateSet, $dateDue]);
        $taskId = (int) $pdo->lastInsertId();

        $students = $pdo->prepare('SELECT id FROM users WHERE group_id = ?');
        $students->execute([$groupId]);
        $insertAssignment = $pdo->prepare('INSERT INTO student_task (student_id, task_id, status) VALUES (?, ?, 0)');
        foreach ($students as $student) {
            $insertAssignment->execute([$student['id'], $taskId]);
        }

        $success = 'Task created and assigned successfully!';
    }
}

$groups = $pdo->query('SELECT group_id, group_name FROM groups ORDER BY group_name')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create task · Math Mentor Hub</title>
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
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h2 class="fw-semibold mb-3">Create a new task</h2>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?>
                        <script>Swal.fire('Success', '<?= $success ?>', 'success');</script>
                    <?php endif; ?>
                    <form method="post" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="group_id">Assign to group</label>
                            <select class="form-select" id="group_id" name="group_id" required>
                                <option value="">Choose a group…</option>
                                <?php foreach ($groups as $group): ?>
                                    <option value="<?= $group['group_id'] ?>" <?= (($_POST['group_id'] ?? '') == $group['group_id']) ? 'selected' : '' ?>><?= htmlspecialchars($group['group_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Select the target group.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="topic">Topic</label>
                            <input class="form-control" type="text" id="topic" name="topic" value="<?= htmlspecialchars($_POST['topic'] ?? '') ?>" required>
                            <div class="invalid-feedback">Enter the topic.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="difficulty">Difficulty</label>
                            <select class="form-select" id="difficulty" name="difficulty" required>
                                <option value="">Choose difficulty…</option>
                                <?php foreach (['Easy','Medium','Hard'] as $level): ?>
                                    <option value="<?= $level ?>" <?= (($_POST['difficulty'] ?? '') === $level) ? 'selected' : '' ?>><?= $level ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Pick the difficulty level.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="task_name">Task name</label>
                            <input class="form-control" type="text" id="task_name" name="task_name" value="<?= htmlspecialchars($_POST['task_name'] ?? '') ?>" required>
                            <div class="invalid-feedback">Provide the task name.</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="task_desc">Description</label>
                            <textarea class="form-control" id="task_desc" name="task_desc" rows="4" required><?= htmlspecialchars($_POST['task_desc'] ?? '') ?></textarea>
                            <div class="invalid-feedback">Describe the task.</div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="date_set">Date set</label>
                                <input class="form-control" type="date" id="date_set" name="date_set" value="<?= htmlspecialchars($_POST['date_set'] ?? date('Y-m-d')) ?>" required>
                                <div class="invalid-feedback">Select the set date.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="date_due">Due date</label>
                                <input class="form-control" type="date" id="date_due" name="date_due" value="<?= htmlspecialchars($_POST['date_due'] ?? date('Y-m-d')) ?>" required>
                                <div class="invalid-feedback">Select the due date.</div>
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Create task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  'use strict';
  const forms = document.querySelectorAll('.needs-validation');
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    }, false);
  });
})();
</script>
</body>
</html>
