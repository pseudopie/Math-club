<?php

use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

require_once __DIR__ . '/../vendor/autoload.php';

/**
 * Returns a configured PHPMailer instance for sending transactional email.
 * Update the SMTP settings below to match your provider.
 */
function getMailer(): PHPMailer
{
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = getenv('SMTP_HOST') ?: 'smtp.example.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = getenv('SMTP_USERNAME') ?: 'your_email@example.com';
    $mail->Password   = getenv('SMTP_PASSWORD') ?: 'your_email_password';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = (int) (getenv('SMTP_PORT') ?: 587);

    $mail->setFrom(getenv('SMTP_FROM_ADDRESS') ?: 'your_email@example.com', getenv('SMTP_FROM_NAME') ?: 'Math Mentor Hub');
    $mail->isHTML(true);

    return $mail;
}
