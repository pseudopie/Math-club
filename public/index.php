<?php
session_start();

if (isset($_SESSION['student_id'])) {
    header('Location: student_dashboard.php');
    exit;
}
if (isset($_SESSION['tutor_id'])) {
    header('Location: tutor_dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Math Mentor Hub</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body class="bg-gradient">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body p-5 text-center">
                    <h1 class="fw-bold mb-3">Math Mentor Hub</h1>
                    <p class="text-muted mb-4">Organise enrichment tasks, keep track of student progress and share clear updates with parents.</p>
                    <div class="d-grid gap-3">
                        <a href="register.php" class="btn btn-primary btn-lg">Student Registration</a>
                        <a href="login.php" class="btn btn-success btn-lg">Student Login</a>
                        <a href="tutor_login.php" class="btn btn-outline-secondary btn-lg">Tutor Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
