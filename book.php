<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    redirect('login.php');
}

if (!isset($_GET['id'])) redirect('index.php');

$event_id = intval($_GET['id']);
$sql = "SELECT * FROM events WHERE id = $event_id";
$result = $conn->query($sql);
$event = $result->fetch_assoc();

if (!$event) redirect('index.php');

$booking_error = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book'])) {
    $booking_date = $_POST['booking_date'];
    $user_id = $_SESSION['user_id'];
    $amount = $event['price'];

    // Check availability
    $check_sql = "SELECT id FROM bookings WHERE event_id = $event_id AND booking_date = '$booking_date' AND status != 'cancelled'";
    $check_res = $conn->query($check_sql);

    if ($check_res->num_rows > 0) {
        $booking_error = "Oops! This event is already fully booked for the selected date. Please try another date.";
    } else {
        $_SESSION['pending_booking'] = [
            'event_id' => $event_id,
            'booking_date' => $booking_date,
            'amount' => $amount,
            'event_title' => $event['title']
        ];
        redirect('payment/razorpay.php');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserve Your Event - <?php echo $event['title']; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .booking-page {
            background: #f4f7f6;
            min-height: calc(100vh - 80px);
            padding: 40px 0;
        }
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .booking-wrapper {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 30px;
        }
        .event-details-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .event-banner {
            width: 100%;
            height: 400px;
            object-fit: cover;
        }
        .event-info {
            padding: 30px;
        }
        .category-badge {
            display: inline-block;
            padding: 5px 15px;
            background: var(--secondary-color);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }
        .event-info h1 {
            font-size: 2.2rem;
            color: var(--dark-color);
            margin-bottom: 20px;
        }
        .event-info p {
            line-height: 1.8;
            color: #666;
            margin-bottom: 30px;
        }
        .booking-sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
        }
        .booking-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-top: 5px solid var(--primary-color);
        }
        .price-tag {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: block;
        }
        .form-label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: var(--dark-color);
        }
        .date-input {
            width: 100%;
            padding: 12px;
            border: 2px solid #eee;
            border-radius: 8px;
            margin-bottom: 20px;
            font-family: inherit;
            transition: 0.3s;
        }
        .date-input:focus {
            border-color: var(--primary-color);
            outline: none;
        }
        .booking-benefits {
            margin-top: 30px;
            list-style: none;
            padding: 0;
        }
        .booking-benefits li {
            margin-bottom: 12px;
            font-size: 0.9rem;
            color: #555;
            display: flex;
            align-items: center;
        }
        .booking-benefits i {
            color: #2ecc71;
            margin-right: 10px;
        }
        @media (max-width: 900px) {
            .booking-wrapper {
                grid-template-columns: 1fr;
            }
            .booking-sidebar {
                position: static;
            }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">EventMaster</a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="services.php">Services</a>
            <a href="user/dashboard.php">My Account</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </nav>

    <div class="booking-page">
        <div class="container">
            <div class="booking-wrapper">
                <!-- Main Content -->
                <div class="event-details-card">
                    <?php
                    $image_src = $event['image'];
                    if (!empty($image_src)) {
                        if (strpos($image_src, 'assets/images/') === false && strpos($image_src, 'uploads/') === false) {
                            $image_src = 'assets/images/' . $image_src;
                        }
                    }
                    ?>
                    <img src="<?php echo $image_src; ?>" alt="<?php echo $event['title']; ?>" class="event-banner" onerror="this.src='https://via.placeholder.com/800x400?text=Event+Details'">

                    <div class="event-info">
                        <span class="category-badge"><?php echo $event['category']; ?></span>
                        <h1><?php echo $event['title']; ?></h1>
                        <p><?php echo nl2br($event['description']); ?></p>

                        <div class="extra-details" style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                                <h4 style="margin:0 0 5px 0;"><i class="fas fa-clock"></i> Duration</h4>
                                <p style="margin:0; font-size:0.9rem;">Full Day Event</p>
                            </div>
                            <div style="background: #f9f9f9; padding: 15px; border-radius: 10px;">
                                <h4 style="margin:0 0 5px 0;"><i class="fas fa-shield-alt"></i> Guarantee</h4>
                                <p style="margin:0; font-size:0.9rem;">100% Satisfaction</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Booking Sidebar -->
                <div class="booking-sidebar">
                    <div class="booking-card">
                        <span class="price-tag">₹<?php echo number_format($event['price'], 2); ?></span>

                        <?php if($booking_error): ?>
                            <div style="background: #ffe5e5; color: #d63031; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem;">
                                <i class="fas fa-exclamation-circle"></i> <?php echo $booking_error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="" method="POST">
                            <div class="form-group">
                                <label class="form-label">Pick a Date</label>
                                <input type="date" name="booking_date" class="date-input" required min="<?php echo date('Y-m-d'); ?>">
                            </div>

                            <button type="submit" name="book" class="btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem; border: none; cursor: pointer;">
                                Confirm Reservation
                            </button>
                        </form>

                        <ul class="booking-benefits">
                            <li><i class="fas fa-check-circle"></i> Instant Confirmation</li>
                            <li><i class="fas fa-check-circle"></i> Secure Online Payment</li>
                            <li><i class="fas fa-check-circle"></i> Professional Staff</li>
                            <li><i class="fas fa-check-circle"></i> Customizable Options</li>
                        </ul>

                        <p style="text-align: center; font-size: 0.8rem; color: #888; margin-top: 20px;">
                            Payments secured by Razorpay
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2023 EventMaster. All rights reserved.</p>
    </footer>

</body>
</html>
