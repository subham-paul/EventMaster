<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Failed - EventMaster</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .status-container { display: flex; justify-content: center; align-items: center; min-height: 80vh; background: #f4f7f6; }
        .status-card { background: white; padding: 50px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: center; max-width: 500px; width: 90%; }
        .icon-box { width: 80px; height: 80px; background: #e74c3c; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 25px; }
    </style>
</head>
<body>
    <div class="status-container">
        <div class="status-card">
            <div class="icon-box"><i class="fas fa-times"></i></div>
            <h1 style="color: #c0392b; margin-bottom: 10px;">Booking Failed</h1>
            <p>We're sorry, but your transaction could not be completed at this time.</p>

            <div style="background: #fff5f5; border: 1px dashed #feb2b2; padding: 20px; border-radius: 10px; margin: 25px 0; text-align: left;">
                <p style="margin: 0; font-size: 0.9rem; color: #742a2a;">
                    <strong>Common reasons:</strong><br>
                    • Transaction was cancelled by user.<br>
                    • Insufficient funds in the account.<br>
                    • Bank network issue.
                </p>
            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px; justify-content: center;">
                <a href="../index.php" class="btn-primary">Try Again</a>
                <a href="../contact.php" style="text-decoration: none; color: #666; padding: 12px;">Contact Support</a>
            </div>
        </div>
    </div>
</body>
</html>
