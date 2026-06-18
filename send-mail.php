<?php
require 'vendor/autoload.php';
$env = parse_ini_file(__DIR__ . '/.env');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $env['GMAIL_USERNAME'];
    $mail->Password   = $env['GMAIL_APP_PASSWORD']; // Use App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Sender & recipient
    $mail->setFrom('subhampaul456@gmail.com', 'Subham Paul');
    $mail->addAddress('SubhamPaul@example.com');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Test Mail from PHPMailer';
    $mail->Body    = '<h3>Hello, this is a test email!</h3>';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Mailer Error: {$mail->ErrorInfo}";
}