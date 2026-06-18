<?php
session_start();
require_once '../vendor/autoload.php';
include '../config/db.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// Fix potential path issue for subfolders
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: ../login.php");
    exit();
}

$booking_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Fetch booking details with image
$sql = "SELECT b.*, e.title as event_name, e.image, u.full_name, u.email
        FROM bookings b
        JOIN events e ON b.event_id = e.id
        JOIN users u ON b.user_id = u.id
        WHERE b.id = $booking_id AND b.user_id = $user_id";

$result = $conn->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    die("Booking not found.");
}

// PDF Generation Logic
if (isset($_GET['action']) && $_GET['action'] == 'download') {
    // Buffering to avoid output before PDF generation
    ob_start();
    ?>
    <html>
    <head>
        <style>
            body { font-family: sans-serif; color: #333; }
            .invoice-box { padding: 30px; border: 1px solid #eee; font-size: 16px; line-height: 24px; }
            .header { border-bottom: 3px solid #6366f1; padding-bottom: 20px; margin-bottom: 30px; }
            .title { color: #6366f1; font-size: 28px; font-weight: bold; }
            .company-info { text-align: right; font-size: 12px; color: #666; }
            table { width: 100%; border-collapse: collapse; margin-top: 30px; }
            th { background: #f8fafc; color: #6366f1; padding: 12px; text-align: left; border-bottom: 2px solid #e2e8f0; font-size: 13px; text-transform: uppercase; }
            td { padding: 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
            .total-row { background: #6366f1; color: white; }
            .footer { margin-top: 50px; text-align: center; font-size: 11px; color: #aaa; border-top: 1px solid #eee; padding-top: 20px; }
        </style>
    </head>
    <body>
        <div class="invoice-box">
            <table style="width:100%; border:none;">
                <tr>
                    <td style="border:none;">
                        <div class="title">EventMaster</div>
                        <p style="margin:0; font-size:12px;">Official Booking Receipt</p>
                    </td>
                    <td style="border:none; text-align:right;">
                        <div class="company-info">
                            123 Park Street, Kolkata<br>
                            West Bengal, 700016<br>
                            contact@eventmaster.com
                        </div>
                    </td>
                </tr>
            </table>
            <table style="width:100%; margin-top: 40px; border:none;">
                <tr>
                    <td style="border:none;">
                        <strong style="color:#6366f1;">Billed To:</strong><br>
                        <?php echo $data['full_name']; ?><br>
                        <?php echo $data['email']; ?>
                    </td>
                    <td style="border:none; text-align:right;">
                        <strong>Receipt ID:</strong> <?php echo str_replace('pay_', 'EM-', substr($data['payment_id'], 0, 10)); ?><br>
                        <strong>Booking Date:</strong> <?php echo date('d M, Y', strtotime($data['booking_date'])); ?><br>
                        <strong>Status:</strong> <span style="color:#166534; font-weight:bold;"><?php echo strtoupper($data['status']); ?></span>
                    </td>
                </tr>
            </table>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong><?php echo $data['event_name']; ?></strong><br><small>Date: <?php echo date('l, F j, Y', strtotime($data['booking_date'])); ?></small></td>
                        <td style="text-align: right;">₹<?php echo number_format($data['amount'], 2); ?></td>
                    </tr>
                    <tr class="total-row">
                        <td><strong>TOTAL PAID</strong></td>
                        <td style="text-align: right;"><strong>₹<?php echo number_format($data['amount'], 2); ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <div class="footer">
                Thank you for choosing EventMaster!<br>
                © 2023 EventMaster Management.
            </div>
        </div>
    </body>
    </html>
    <?php
    $html = ob_get_clean();

    $options = new Options();
    $options->set('isHtml5ParserEnabled', true);
    $options->set('isRemoteEnabled', true);

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    // Clear buffer to ensure only PDF content is sent
    ob_end_clean();

    $dompdf->stream("Invoice-" . $data['payment_id'] . ".pdf", array("Attachment" => 1));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Receipt - EventMaster</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .receipt-viewer { background: #f8fafc; min-height: 100vh; padding: 50px 0; }
        .invoice-card { background: white; max-width: 800px; margin: auto; padding: 60px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.05); }
        .invoice-header { display: flex; justify-content: space-between; border-bottom: 3px solid #6366f1; padding-bottom: 30px; margin-bottom: 40px; }
        .invoice-header h1 { color: #6366f1; font-size: 2.5rem; margin: 0; }
        .details-row { display: flex; justify-content: space-between; margin-bottom: 50px; }
        .bill-to h3 { color: #6366f1; margin-bottom: 10px; font-size: 1rem; text-transform: uppercase; }
        .invoice-meta p { margin: 5px 0; font-size: 0.95rem; text-align: right; }
        .item-table { width: 100%; border-collapse: collapse; margin: 40px 0; }
        .item-table th { text-align: left; padding: 15px; background: #f1f5f9; color: #6366f1; text-transform: uppercase; font-size: 0.8rem; }
        .item-table td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; }
        .total-stripe { background: #6366f1; color: white; padding: 20px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; font-size: 1.2rem; font-weight: 700; }
        .actions-bar { max-width: 800px; margin: 0 auto 30px; display: flex; justify-content: space-between; align-items: center; }
        .event-thumbnail { width: 120px; height: 120px; object-fit: cover; border-radius: 12px; border: 2px solid #6366f1; }
    </style>
</head>
<body>

    <div class="receipt-viewer">
        <div class="actions-bar">
            <a href="dashboard.php" style="color: #64748b; text-decoration: none;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
            <a href="receipt.php?id=<?php echo $booking_id; ?>&action=download" class="btn-primary" style="background: #6366f1; padding: 10px 25px;">
                <i class="fas fa-file-pdf"></i> Download Official PDF
            </a>
        </div>

        <div class="invoice-card">
            <div class="invoice-header">
                <div>
                    <h1>EventMaster</h1>
                    <p style="color: #64748b; margin-top: 5px;">Transforming your visions into reality.</p>
                </div>
                <div style="text-align: right; color: #64748b; font-size: 0.9rem;">
                    <p>123 Park Street, Kolkata</p>
                    <p>West Bengal, 700016</p>
                    <p>info@eventmaster.com</p>
                </div>
            </div>

            <div class="details-row">
                <div class="bill-to">
                    <h3>Billed To:</h3>
                    <p style="font-size: 1.2rem; font-weight: 600; margin-bottom: 5px;"><?php echo $data['full_name']; ?></p>
                    <p style="color: #64748b;"><?php echo $data['email']; ?></p>
                </div>
                <div class="invoice-meta">
                    <p><strong>Booking ID:</strong> <?php echo str_replace('pay_', 'EM-', substr($data['payment_id'], 0, 10)); ?></p>
                    <p><strong>Date:</strong> <?php echo date('d M, Y', strtotime($data['booking_date'])); ?></p>
                    <p><strong>Status:</strong> <span style="color: #10b981; font-weight: 700;"><?php echo strtoupper($data['status']); ?></span></p>
                </div>
            </div>

            <table class="item-table">
                <thead>
                    <tr>
                        <th colspan="2">Service Description</th>
                        <th style="text-align: right;">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="width: 140px;">
                            <?php
                            $img = $data['image'];
                            if (strpos($img, 'assets/images/') === false && strpos($img, 'uploads/') === false) {
                                $img = '../assets/images/' . $img;
                            } else {
                                $img = '../' . $img;
                            }
                            ?>
                            <img src="<?php echo $img; ?>" class="event-thumbnail" onerror="this.src='https://via.placeholder.com/120?text=Event'">
                        </td>
                        <td>
                            <div style="font-weight: 600; font-size: 1.1rem;"><?php echo $data['event_name']; ?></div>
                            <div style="color: #64748b; font-size: 0.85rem; margin-top: 5px;">Reserved for <?php echo date('l, F j, Y', strtotime($data['booking_date'])); ?></div>
                            <div style="margin-top: 10px; color: #6366f1; font-size: 0.8rem; font-weight: 600;">Transaction: <?php echo $data['payment_id']; ?></div>
                        </td>
                        <td style="text-align: right; font-weight: 600;">₹<?php echo number_format($data['amount'], 2); ?></td>
                    </tr>
                </tbody>
            </table>

            <div class="total-stripe">
                <span>TOTAL AMOUNT PAID</span>
                <span>₹<?php echo number_format($data['amount'], 2); ?></span>
            </div>

            <div style="margin-top: 50px; text-align: center; color: #94a3b8; font-size: 0.8rem;">
                <p>This is a digital receipt. No signature is required.</p>
                <p style="margin-top: 10px;">&copy; 2023 EventMaster Management. All Rights Reserved.</p>
            </div>
        </div>
    </div>

</body>
</html>
