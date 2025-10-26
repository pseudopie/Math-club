<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$studentId = (int) $_SESSION['student_id'];
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName  = trim($_POST['last_name'] ?? '');
    $groupId   = $_POST['group_id'] ?? '';

    if ($firstName === '' || $lastName === '') {
        $errors[] = 'First and last name cannot be empty.';
    }

    if (!$errors) {
        $update = $pdo->prepare('UPDATE users SET first_name = ?, last_name = ?, group_id = ? WHERE id = ?');
        $update->execute([$firstName, $lastName, $groupId ?: null, $studentId]);
        $_SESSION['student_name'] = $firstName . ' ' . $lastName;
        $success = 'Profile updated successfully.';
    }
}

$userStmt = $pdo->prepare('SELECT first_name, last_name, email, group_id, avatar FROM users WHERE id = ?');
$userStmt->execute([$studentId]);
$user = $userStmt->fetch();

$groupStmt = $pdo->query('SELECT group_id, group_name FROM groups ORDER BY group_name');
$groups = $groupStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit profile · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-semibold" href="student_dashboard.php">Math Mentor Hub</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="student_dashboard.php">Dashboard</a></li>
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
                    <h2 class="fw-semibold mb-3">Update your details</h2>
                    <?php if ($errors): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
                    <form method="post" class="needs-validation" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="first_name">First name</label>
                                <input class="form-control" type="text" id="first_name" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                                <div class="invalid-feedback">Provide your first name.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="last_name">Last name</label>
                                <input class="form-control" type="text" id="last_name" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                                <div class="invalid-feedback">Provide your last name.</div>
                            </div>
                        </div>
                        <div class="mt-3">
                            <label class="form-label">Email (read only)</label>
                            <input class="form-control" type="email" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                        </div>
                        <div class="mt-3">
                            <label class="form-label" for="group_id">Maths group</label>
                            <select class="form-select" id="group_id" name="group_id">
                                <option value="">Choose group…</option>
                                <?php foreach ($groups as $group): ?>
                                    <option value="<?= $group['group_id'] ?>" <?= ($user['group_id'] == $group['group_id']) ? 'selected' : '' ?>><?= htmlspecialchars($group['group_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Save changes</button>
                        </div>
                    </form>
                    <hr class="my-4">
                    <h3 class="h5">Profile picture</h3>
                    <?php if (!empty($user['avatar'])): ?>
                        <p class="text-muted">Current avatar:</p>
                        <img class="rounded-circle mb-3" src="assets/uploads/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" width="90" height="90" style="object-fit: cover;">
                    <?php endif; ?>
                    <?php if (isset($_SESSION['error'])): ?><div class="alert alert-danger"><?= htmlspecialchars($_SESSION['error']) ?></div><?php unset($_SESSION['error']); ?><?php endif; ?>
                    <?php if (isset($_SESSION['success_upload'])): ?><div class="alert alert-success"><?= htmlspecialchars($_SESSION['success_upload']) ?></div><?php unset($_SESSION['success_upload']); ?><?php endif; ?>
                    <form method="post" action="upload_avatar.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label" for="avatar">Upload PNG/JPG (max 2 MB)</label>
                            <input class="form-control" type="file" id="avatar" name="avatar" accept="image/png,image/jpeg" required>
                        </div>
                        <button type="submit" class="btn btn-outline-secondary">Upload avatar</button>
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
