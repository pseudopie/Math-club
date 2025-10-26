<?php
session_start();
require_once __DIR__ . '/../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    $file = $_FILES['avatar'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['error'] = 'Upload failed. Please try again.';
        header('Location: update_profile.php');
        exit;
    }

    $allowed = ['image/png' => 'png', 'image/jpeg' => 'jpg'];
    $type = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$type])) {
        $_SESSION['error'] = 'Only PNG and JPG images are allowed.';
        header('Location: update_profile.php');
        exit;
    }

    if ($file['size'] > 2 * 1024 * 1024) {
        $_SESSION['error'] = 'File must be smaller than 2 MB.';
        header('Location: update_profile.php');
        exit;
    }

    $extension = $allowed[$type];
    $newName = uniqid('avatar_', true) . '.' . $extension;
    $destination = __DIR__ . '/assets/uploads/' . $newName;
    if (!is_dir(__DIR__ . '/assets/uploads')) {
        mkdir(__DIR__ . '/assets/uploads', 0775, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        $_SESSION['error'] = 'Unable to move uploaded file.';
        header('Location: update_profile.php');
        exit;
    }

    $update = $pdo->prepare('UPDATE users SET avatar = ? WHERE id = ?');
    $update->execute([$newName, $_SESSION['student_id']]);
    $_SESSION['success_upload'] = 'Avatar updated successfully!';
} else {
    $_SESSION['error'] = 'Please choose a file to upload.';
}

header('Location: update_profile.php');
exit;
