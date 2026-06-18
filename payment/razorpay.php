<?php
session_start();
require_once '../config/env_loader.php'; // Ensure env is loaded
include '../config/db.php';

if (!isset($_SESSION['pending_booking'])) {
    header("Location: ../index.php");
    exit();
}

$booking = $_SESSION['pending_booking'];
// Use global $_ENV to get the key from .env file
$api_key = $_ENV['RAZORPAY_KEY_ID'] ?? "rzp_test_Rt2rbLMCwihrZf";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Checkout - EventMaster</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .checkout-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f8fafc;
        }

        .checkout-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            text-align: center;
            max-width: 450px;
            width: 90%;
            position: relative;
        }

        .order-summary {
            background: #f1f5f9;
            padding: 20px;
            border-radius: 12px;
            margin: 25px 0;
            text-align: left;
        }

        .price-big {
            font-size: 2.2rem;
            font-weight: 700;
            color: #6366f1;
            display: block;
            margin: 10px 0;
        }

        #processing-overlay {
            display: none;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            z-index: 100;
            border-radius: 20px;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .spinner-ring {
            width: 60px;
            height: 60px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #6366f1;
            border-radius: 50%;
            animation: spin 0.8s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        .loader-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .loader-desc {
            font-size: 0.9rem;
            color: #64748b;
            margin-bottom: 20px;
        }

        .safe-badge {
            background: #fff5f5;
            color: #ef4444;
            padding: 6px 15px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 700;
            border: 1px solid #fee2e2;
        }
    </style>
</head>

<body>

    <div class="checkout-container">
        <div class="checkout-card">

            <!-- The Overlay Loader -->
            <div id="processing-overlay">
                <div class="spinner-ring"></div>
                <div class="loader-title">Processing Order...</div>
                <div class="loader-desc">Please hold on while we finalize <br> your secure transaction.</div>
                <div class="safe-badge">⚠️ DO NOT CLOSE THIS WINDOW</div>
            </div>

            <i class="fas fa-shield-alt" style="font-size: 3rem; color: #10b981; margin-bottom: 20px;"></i>
            <h2 style="color: #1e293b;">Final Step</h2>
            <p style="color: #64748b;">Secure reservation for <strong><?php echo $booking['event_title']; ?></strong></p>

            <div class="order-summary">
                <p style="font-size: 0.9rem; color: #64748b;">Booking Date: <strong><?php echo date('d M, Y', strtotime($booking['booking_date'])); ?></strong></p>
                <hr style="margin: 15px 0; border: none; border-top: 1px solid #e2e8f0;">
                <small style="color: #94a3b8; font-weight: 600; text-transform: uppercase;">Total Payable</small>
                <span class="price-big">₹<?php echo number_format($booking['amount'], 2); ?></span>
            </div>

            <button id="pay-btn" class="btn-primary" style="width: 100%; padding: 18px; border-radius: 12px; font-weight: 700; background: #6366f1;">
                <i class="fas fa-lock"></i> Confirm & Pay Now
            </button>

            <form action="success.php" method="POST" name="razorpayform">
                <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
            </form>

            <p style="margin-top: 25px; font-size: 0.8rem; color: #94a3b8; line-height: 1.5;">
                All major credit/debit cards, UPI, and Netbanking supported.<br>
                Secure 256-bit SSL encrypted payment.
            </p>
        </div>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "<?php echo $api_key; ?>",
            "amount": "<?php echo $booking['amount'] * 100; ?>",
            "currency": "INR",
            "name": "EventMaster",
            "description": "Secure Booking Payment",
            "handler": function(response) {
                document.getElementById('processing-overlay').style.display = 'flex';
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                setTimeout(() => {
                    document.forms.razorpayform.submit();
                }, 2000);
            },
            "prefill": {
                "name": "<?php echo $_SESSION['user_name']; ?>",
                "email": "user@example.com"
            },
            "theme": {
                "color": "#6366f1"
            },
            "modal": {
                "ondismiss": function() {
                    window.location.href = "cancel.php";
                }
            }
        };
        var rzp1 = new Razorpay(options);
        document.getElementById('pay-btn').onclick = function(e) {
            rzp1.open();
            e.preventDefault();
        }
    </script>
</body>

</html>