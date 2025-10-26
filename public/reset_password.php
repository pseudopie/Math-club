<?php
session_start();
require_once __DIR__ . '/../config/db.php';

$token = $_GET['token'] ?? '';
$email = null;
$error = '';
$success = '';
$validToken = false;

if ($token !== '') {
    $stmt = $pdo->prepare('SELECT email, created_at FROM password_reset WHERE token = ?');
    $stmt->execute([$token]);
    $row = $stmt->fetch();
    if ($row) {
        $created = strtotime($row['created_at']);
        if ((time() - $created) <= 24 * 60 * 60) {
            $validToken = true;
            $email = $row['email'];
        } else {
            $error = 'This reset link has expired. Please request a new one.';
        }
    } else {
        $error = 'The reset link is invalid.';
    }
} else {
    $error = 'Missing reset token.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $validToken && $email) {
    $password = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 6) {
        $error = 'Passwords must be at least 6 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'The passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE email = ?');
        $update->execute([$hash, $email]);
        $delete = $pdo->prepare('DELETE FROM password_reset WHERE token = ?');
        $delete->execute([$token]);
        $success = 'Your password has been reset. You can now log in.';
        $validToken = false;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reset password · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h2 class="fw-semibold text-center mb-3">Reset your password</h2>
                    <?php if ($error && !$success): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <?php if ($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
                    <?php if ($success): ?>
                        <div class="d-grid mt-3">
                            <a class="btn btn-primary" href="login.php">Return to login</a>
                        </div>
                    <?php elseif ($validToken): ?>
                        <form method="post" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label class="form-label" for="new_password">New password</label>
                                <input class="form-control" type="password" id="new_password" name="new_password" minlength="6" required>
                                <div class="invalid-feedback">Enter a password with at least 6 characters.</div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="confirm_password">Confirm password</label>
                                <input class="form-control" type="password" id="confirm_password" name="confirm_password" required>
                                <div class="invalid-feedback">Confirm your password.</div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Update password</button>
                            </div>
                        </form>
                    <?php endif; ?>
                    <p class="text-center mt-3"><a href="login.php">Back to login</a></p>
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
