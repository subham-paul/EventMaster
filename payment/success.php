<?php
session_start();
require_once '../config/env_loader.php';
require_once '../vendor/autoload.php';
include '../config/db.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$booking_details_for_email = null;
$error = "";

if (isset($_POST['razorpay_payment_id']) && isset($_SESSION['pending_booking'])) {
    $payment_id = $_POST['razorpay_payment_id'];
    $pending_booking = $_SESSION['pending_booking'];
    $user_id = $_SESSION['user_id'];
    $event_id = $pending_booking['event_id'];
    $booking_date = $pending_booking['booking_date'];
    $amount = $pending_booking['amount'];

    $user_sql = "SELECT full_name, email FROM users WHERE id = $user_id";
    $user_res = $conn->query($user_sql);
    $user_data = $user_res->fetch_assoc();
    $user_full_name = $user_data['full_name'];
    $user_email = $user_data['email'];

    $event_sql = "SELECT category FROM events WHERE id = $event_id";
    $event_res = $conn->query($event_sql);
    $event_data = $event_res->fetch_assoc();
    $service_category = $event_data['category'];

    $sql = "INSERT INTO bookings (user_id, event_id, booking_date, status, payment_id, amount)
            VALUES ($user_id, $event_id, '$booking_date', 'confirmed', '$payment_id', $amount)";

    if ($conn->query($sql)) {
        $booking_details_for_email = [
            'user_name' => $user_full_name,
            'user_email' => $user_email,
            'event_name' => $pending_booking['event_title'],
            'service_category' => $service_category,
            'booking_date' => $booking_date,
            'payment_date' => date('Y-m-d H:i:s'),
            'payment_status' => 'Confirmed',
            'amount' => $amount,
            'payment_id' => $payment_id
        ];
        unset($_SESSION['pending_booking']);

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = $_ENV['SMTP_HOST'];
            $mail->SMTPAuth   = true;
            $mail->Username   = $_ENV['SMTP_USER'];
            $mail->Password   = $_ENV['SMTP_PASS'];
            $mail->SMTPSecure = ($_ENV['SMTP_SECURE'] == 'tls') ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port       = $_ENV['SMTP_PORT'];

            $mail->setFrom('no-reply@eventmaster.com', 'EventMaster');
            $mail->addAddress($booking_details_for_email['user_email']);

            $mail->isHTML(true);
            $mail->Subject = 'Booking Confirmed: ' . $booking_details_for_email['event_name'];
            $mail->Body    = '
            <div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden;">
                <div style="background: #6366f1; color: white; padding: 30px; text-align: center;">
                    <h1 style="margin: 0;">EventMaster</h1>
                    <p style="margin: 5px 0 0;">Your event is confirmed!</p>
                </div>
                <div style="padding: 30px;">
                    <p>Dear <strong>' . $booking_details_for_email['user_name'] . '</strong>,</p>
                    <p>Great news! Your booking for <strong>' . $booking_details_for_email['event_name'] . '</strong> has been successfully confirmed.</p>
                    <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
                        <tr style="background: #f8fafc;"><td style="padding: 10px; border: 1px solid #e2e8f0;"><strong>Category</strong></td><td style="padding: 10px; border: 1px solid #e2e8f0;">' . $booking_details_for_email['service_category'] . '</td></tr>
                        <tr><td style="padding: 10px; border: 1px solid #e2e8f0;"><strong>Event Date</strong></td><td style="padding: 10px; border: 1px solid #e2e8f0;">' . date('d M, Y', strtotime($booking_details_for_email['booking_date'])) . '</td></tr>
                        <tr style="background: #f8fafc;"><td style="padding: 10px; border: 1px solid #e2e8f0;"><strong>Amount Paid</strong></td><td style="padding: 10px; border: 1px solid #e2e8f0;">₹' . number_format($booking_details_for_email['amount'], 2) . '</td></tr>
                    </table>
                    <p style="text-align: center; margin-top: 30px;">
                        <a href="http://localhost/eventMaster/user/dashboard.php" style="background: #6366f1; color: white; padding: 12px 25px; text-decoration: none; border-radius: 8px; font-weight: bold;">View My Bookings</a>
                    </p>
                </div>
            </div>';

            $mail->send();
        } catch (Exception $e) {
            $error = "Payment stored, but email failed: " . $mail->ErrorInfo;
        }
    } else {
        $error = "Database Error: " . $conn->error;
    }
} else {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Successful - EventMaster</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .status-container { display: flex; justify-content: center; align-items: center; min-height: 80vh; background: #f4f7f6; }
        .status-card { background: white; padding: 50px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; max-width: 500px; width: 90%; }
        .icon-box { width: 80px; height: 80px; background: #2ecc71; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 25px; }
        .details-table { width: 100%; margin: 25px 0; text-align: left; border-collapse: collapse; }
        .details-table td { padding: 10px; border-bottom: 1px solid #eee; }
    </style>
</head>
<body>
    <div class="status-container">
        <div class="status-card">
            <div class="icon-box"><i class="fas fa-check"></i></div>
            <h1 style="color: #27ae60; margin-bottom: 10px;">Payment Successful!</h1>
            <p>Your event has been successfully reserved.</p>

            <?php if ($error): ?>
                <div style="background: #fff5f5; color: #c53030; padding: 10px; border-radius: 8px; margin-top: 10px; font-size: 0.8rem;">
                    <i class="fas fa-info-circle"></i> <?php echo $error; ?>
                </div>
            <?php else: ?>
                <p style="color: #10b981; font-weight: 600;"><i class="fas fa-envelope"></i> Confirmation email sent!</p>
            <?php endif; ?>

            <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center;">
                <a href="../user/dashboard.php" class="btn-primary" style="background: #6366f1;">My Dashboard</a>
                <a href="../index.php" style="text-decoration: none; color: #666; padding: 12px;">Home</a>
            </div>
        </div>
    </div>
</body>
</html>
