<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

// Stats Summary
$total_revenue = $conn->query("SELECT SUM(amount) as total FROM bookings WHERE status='confirmed'")->fetch_assoc()['total'] ?? 0;
$total_bookings = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'] ?? 0;
$total_services = $conn->query("SELECT COUNT(*) as count FROM events")->fetch_assoc()['count'] ?? 0;
$total_users = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'] ?? 0;

// Fetch all bookings
$bookings_sql = "SELECT b.*, u.full_name, u.email, e.title
        FROM bookings b
        JOIN users u ON b.user_id = u.id
        JOIN events e ON b.event_id = e.id
        ORDER BY b.created_at DESC";
$bookings_result = $conn->query($bookings_sql);

// Fetch all services
$services_sql = "SELECT * FROM events ORDER BY created_at DESC";
$services_result = $conn->query($services_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Admin - EventMaster</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 260px; --top-nav-height: 70px; --primary: #6366f1; --bg-gray: #f8fafc; }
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
        .nav-link i { font-size: 1.1rem; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 25px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; border: 1px solid #f1f5f9; }
        .stat-info h3 { font-size: 0.85rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .stat-info p { font-size: 1.6rem; font-weight: 700; color: #0f172a; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; }
        .icon-blue { background: #eff6ff; color: #3b82f6; }
        .icon-green { background: #ecfdf5; color: #10b981; }
        .icon-purple { background: #f5f3ff; color: #8b5cf6; }
        .icon-orange { background: #fff7ed; color: #f59e0b; }

        /* Tables & Content */
        .content-card { background: white; border-radius: 24px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); padding: 30px; border: 1px solid #f1f5f9; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .tab-group { display: flex; gap: 10px; background: #f1f5f9; padding: 5px; border-radius: 12px; }
        .tab-btn { padding: 8px 20px; border: none; border-radius: 8px; background: none; font-weight: 600; color: #64748b; cursor: pointer; transition: 0.2s; }
        .tab-btn.active { background: white; color: var(--primary); box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid #f1f5f9; color: #64748b; font-size: 0.85rem; text-transform: uppercase; font-weight: 600; }
        td { padding: 18px 15px; border-bottom: 1px solid #f8fafc; font-size: 0.95rem; }
        .user-meta { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 35px; height: 35px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: #64748b; }

        /* Action Buttons */
        .btn-action { padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; transition: 0.2s; display: inline-flex; align-items: center; gap: 6px; }
        .edit { color: var(--primary); background: #f0f0ff; }
        .edit:hover { background: var(--primary); color: white; }
        .delete { color: #ef4444; background: #fef2f2; margin-left: 8px; }
        .delete:hover { background: #ef4444; color: white; }

        .status-pill { padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 700; background: #ecfdf5; color: #10b981; }
        .service-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 10px; }

        @keyframes slideIn { from { opacity: 0; transform: translateX(20px); } to { opacity: 1; transform: translateX(0); } }
        .tab-content { display: none; }
        .tab-content.active { display: block; animation: slideIn 0.4s ease-out; }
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
                <a href="dashboard.php" class="nav-link active"><i class="fas fa-th-large"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a href="add-service.php" class="nav-link"><i class="fas fa-plus-circle"></i> Add Service</a>
            </li>
            <li class="nav-item">
                <a href="../index.php" class="nav-link"><i class="fas fa-home"></i> View Website</a>
            </li>
            <li class="nav-item" style="margin-top: 50px;">
                <a href="../logout.php" class="nav-link" style="color: #ef4444;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div style="margin-bottom: 35px; display: flex; justify-content: space-between; align-items: center;">
            <div>
                <h1 style="font-size: 1.8rem; font-weight: 700;">Admin Overview</h1>
                <p style="color: #64748b; margin-top: 5px;">Welcome back, Admin! Here's what's happening today.</p>
            </div>
            <div class="user-meta">
                <div style="text-align: right;">
                    <p style="font-weight: 600; font-size: 0.95rem;">System Admin</p>
                    <small style="color: #64748b;">Super User</small>
                </div>
                <div class="user-avatar">AD</div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Revenue</h3>
                    <p>₹<?php echo number_format($total_revenue, 2); ?></p>
                </div>
                <div class="stat-icon icon-green"><i class="fas fa-indian-rupee-sign"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>All Bookings</h3>
                    <p><?php echo $total_bookings; ?></p>
                </div>
                <div class="stat-icon icon-blue"><i class="fas fa-calendar-check"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Active Services</h3>
                    <p><?php echo $total_services; ?></p>
                </div>
                <div class="stat-icon icon-purple"><i class="fas fa-briefcase"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h3>Total Users</h3>
                    <p><?php echo $total_users; ?></p>
                </div>
                <div class="stat-icon icon-orange"><i class="fas fa-users"></i></div>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-card">
            <div class="card-header">
                <div class="tab-group">
                    <button class="tab-btn active" onclick="switchTab(event, 'bookings')">Bookings History</button>
                    <button class="tab-btn" onclick="switchTab(event, 'services')">Service Management</button>
                </div>
                <a href="add-service.php" class="btn-primary" style="padding: 10px 20px; font-size: 0.85rem; border-radius: 10px;">+ New Service</a>
            </div>

            <!-- Bookings Tab -->
            <div id="bookings" class="tab-content active">
                <table>
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Event Details</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $bookings_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="user-meta">
                                        <div class="user-avatar"><?php echo substr($row['full_name'], 0, 1); ?></div>
                                        <div>
                                            <p style="font-weight: 600;"><?php echo $row['full_name']; ?></p>
                                            <small style="color: #64748b;"><?php echo $row['email']; ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><p style="font-weight: 500;"><?php echo $row['title']; ?></p></td>
                                <td><?php echo date('d M, Y', strtotime($row['booking_date'])); ?></td>
                                <td><strong style="color: #0f172a;">₹<?php echo number_format($row['amount'], 2); ?></strong></td>
                                <td><span class="status-pill">Confirmed</span></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

            <!-- Services Tab -->
            <div id="services" class="tab-content">
                <table>
                    <thead>
                        <tr>
                            <th>Preview</th>
                            <th>Service Title</th>
                            <th>Category</th>
                            <th>Pricing</th>
                            <th style="text-align: right;">Management</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $services_result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php
                                    $img = $row['image'];
                                    if (strpos($img, 'assets/images/') === false && strpos($img, 'uploads/') === false) { $img = '../assets/images/' . $img; } else { $img = '../' . $img; }
                                    ?>
                                    <img src="<?php echo $img; ?>" class="service-thumb" onerror="this.src='https://via.placeholder.com/50'">
                                </td>
                                <td><strong><?php echo $row['title']; ?></strong></td>
                                <td><span style="background: #f1f5f9; padding: 4px 10px; border-radius: 6px; font-size: 0.8rem;"><?php echo $row['category']; ?></span></td>
                                <td><strong style="color: #0f172a;">₹<?php echo number_format($row['price'], 2); ?></strong></td>
                                <td style="text-align: right;">
                                    <a href="edit-service.php?id=<?php echo $row['id']; ?>" class="btn-action edit"><i class="fas fa-pen"></i> Edit</a>
                                    <a href="delete-service.php?id=<?php echo $row['id']; ?>" class="btn-action delete" onclick="return confirm('Delete this service?')"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function switchTab(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>
</body>
</html>
