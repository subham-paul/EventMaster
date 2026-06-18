<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// User Stats
$total_spent = $conn->query("SELECT SUM(amount) as total FROM bookings WHERE user_id=$user_id AND status='confirmed'")->fetch_assoc()['total'] ?? 0;
$active_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id=$user_id")->fetch_assoc()['count'] ?? 0;

$sql = "SELECT b.*, e.title, e.image, e.category
        FROM bookings b
        JOIN events e ON b.event_id = e.id
        WHERE b.user_id = $user_id
        ORDER BY b.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - EventMaster</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --primary: #6366f1; --bg-gray: #f8fafc; }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: var(--bg-gray); color: #1e293b; overflow-x: hidden; }

        /* Sidebar */
        .sidebar { position: fixed; left: 0; top: 0; width: var(--sidebar-width); height: 100vh; background: #1e293b; color: white; padding: 30px 20px; z-index: 100; transition: 0.3s; }
        .logo-area { display: flex; align-items: center; gap: 12px; margin-bottom: 50px; padding: 0 10px; }
        .logo-area h2 { font-size: 1.5rem; font-weight: 700; letter-spacing: -0.5px; }
        .nav-menu { list-style: none; }
        .nav-item { margin-bottom: 8px; }
        .nav-link { display: flex; align-items: center; gap: 15px; padding: 12px 15px; color: #94a3b8; text-decoration: none; border-radius: 12px; transition: 0.3s; font-weight: 500; }
        .nav-link:hover, .nav-link.active { background: rgba(99, 102, 241, 0.15); color: #6366f1; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }

        /* User Profile Header */
        .user-welcome { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .user-welcome h1 { font-size: 1.8rem; font-weight: 700; }
        .user-badge { background: #f0f0ff; color: var(--primary); padding: 8px 15px; border-radius: 12px; font-weight: 600; font-size: 0.9rem; }

        /* Stats Grid */
        .stats-row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; border: 1px solid #f1f5f9; }
        .stat-card h3 { font-size: 0.85rem; color: #64748b; text-transform: uppercase; margin-bottom: 8px; }
        .stat-card p { font-size: 1.6rem; font-weight: 700; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }

        /* Booking Cards */
        .booking-card {
            background: white;
            border-radius: 24px;
            padding: 25px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.04);
            border: 1px solid #f1f5f9;
            transition: 0.3s;
        }
        .booking-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
        .event-img { width: 100px; height: 100px; border-radius: 15px; object-fit: cover; margin-right: 25px; border: 2px solid #f1f5f9; }
        .event-info h4 { font-size: 1.2rem; margin-bottom: 8px; }
        .event-meta { display: flex; gap: 20px; color: #64748b; font-size: 0.9rem; }
        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; background: #ecfdf5; color: #10b981; text-transform: uppercase; }

        .btn-receipt { background: #f0f0ff; color: var(--primary); padding: 10px 20px; border-radius: 10px; text-decoration: none; font-weight: 600; font-size: 0.85rem; transition: 0.3s; }
        .btn-receipt:hover { background: var(--primary); color: white; }

        @media (max-width: 900px) { .sidebar { display: none; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-area">
            <i class="fas fa-magic" style="color: #6366f1; font-size: 1.8rem;"></i>
            <h2>EventMaster</h2>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="dashboard.php" class="nav-link active"><i class="fas fa-calendar-alt"></i> My Bookings</a>
            </li>
            <li class="nav-item">
                <a href="../services.php" class="nav-link"><i class="fas fa-search"></i> Browse Events</a>
            </li>
            <li class="nav-item">
                <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> Back to Home</a>
            </li>
            <li class="nav-item" style="margin-top: 50px;">
                <a href="../logout.php" class="nav-link" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="user-welcome">
            <div>
                <h1>Welcome Back, <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>! 👋</h1>
                <p style="color: #64748b; margin-top: 5px;">Manage your reservations and track your memories.</p>
            </div>
            <div class="user-badge"><i class="fas fa-user-check"></i> Standard Member</div>
        </div>

        <!-- Stats Overview -->
        <div class="stats-row">
            <div class="stat-card">
                <div>
                    <h3>Total Investment</h3>
                    <p>₹<?php echo number_format($total_spent, 2); ?></p>
                </div>
                <div class="stat-icon" style="background: #ecfdf5; color: #10b981;"><i class="fas fa-wallet"></i></div>
            </div>
            <div class="stat-card">
                <div>
                    <h3>Total Bookings</h3>
                    <p><?php echo $active_bookings; ?></p>
                </div>
                <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;"><i class="fas fa-bookmark"></i></div>
            </div>
        </div>

        <h3 style="margin-bottom: 25px; font-weight: 600;">Booking History</h3>

        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="booking-card">
                    <?php
                    $img = $row['image'];
                    if (strpos($img, 'assets/images/') === false && strpos($img, 'uploads/') === false) { $img = '../assets/images/' . $img; } else { $img = '../' . $img; }
                    ?>
                    <img src="<?php echo $img; ?>" class="event-img" onerror="this.src='https://via.placeholder.com/100'">

                    <div style="flex-grow: 1;">
                        <span style="font-size: 0.75rem; color: #6366f1; font-weight: 700; text-transform: uppercase;"><?php echo $row['category']; ?></span>
                        <h4><?php echo $row['title']; ?></h4>
                        <div class="event-meta">
                            <span><i class="far fa-calendar-check"></i> <?php echo date('d M, Y', strtotime($row['booking_date'])); ?></span>
                            <span><i class="fas fa-tag"></i> ₹<?php echo number_format($row['amount'], 2); ?></span>
                            <span class="status-pill"><?php echo $row['status']; ?></span>
                        </div>
                    </div>

                    <div>
                        <a href="receipt.php?id=<?php echo $row['id']; ?>" class="btn-receipt">
                            <i class="fas fa-file-invoice"></i> View Receipt
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="background: white; padding: 60px; text-align: center; border-radius: 24px; border: 1px solid #f1f5f9;">
                <i class="fas fa-calendar-plus" style="font-size: 3rem; color: #e2e8f0; margin-bottom: 20px;"></i>
                <h3 style="color: #64748b;">No bookings yet</h3>
                <a href="../services.php" class="btn-receipt" style="margin-top: 15px; display: inline-block;">Start Exploring</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>
