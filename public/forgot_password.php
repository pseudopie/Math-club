<?php
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail_config.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id, first_name, last_name FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $insert = $pdo->prepare('INSERT INTO password_reset (email, token) VALUES (?, ?)');
            $insert->execute([$email, $token]);

            $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
            $base = $protocol . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
            $resetLink = rtrim($base, '/\\') . '/reset_password.php?token=' . urlencode($token);

            try {
                $mail = getMailer();
                $mail->addAddress($email, $user['first_name'] . ' ' . $user['last_name']);
                $mail->Subject = 'Password reset instructions';
                $mail->Body = '<p>Hello ' . htmlspecialchars($user['first_name']) . ',</p>' .
                              '<p>Click the link below to set a new password for your Math Mentor Hub account:</p>' .
                              '<p><a href="' . $resetLink . '">' . $resetLink . '</a></p>' .
                              '<p>If you did not request a reset, you can ignore this email.</p>';
                $mail->AltBody = 'Reset your password: ' . $resetLink;
                $mail->send();
                $message = 'If that email is registered, a reset link has been sent.';
            } catch (Exception $exception) {
                error_log('Mail error: ' . $exception->getMessage());
                $error = 'Unable to send the email. Contact the tutor to reset your password.';
            }
        } else {
            $message = 'If that email is registered, a reset link has been sent.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password · Math Mentor Hub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h2 class="fw-semibold text-center mb-3">Forgot your password?</h2>
                    <p class="text-muted text-center">Enter the email you registered with and we will send instructions.</p>
                    <?php if ($message): ?><div class="alert alert-success"><?= htmlspecialchars($message) ?></div><?php endif; ?>
                    <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                    <form method="post" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label class="form-label" for="email">Email address</label>
                            <input class="form-control" type="email" id="email" name="email" required>
                            <div class="invalid-feedback">Enter the email you used when registering.</div>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Send reset link</button>
                        </div>
                    </form>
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
