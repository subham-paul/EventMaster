<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Automatically determine the base URL path
$base_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]";
$root_dir = "/eventMaster/"; // Adjust this if your project folder name is different
$full_base = $base_url . $root_dir;

// Get current page for active highlighting
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <a href="<?php echo $full_base; ?>index.php" class="navbar-brand">EventMaster</a>
    <div class="nav-links">
        <a href="<?php echo $full_base; ?>index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a>
        <a href="<?php echo $full_base; ?>about.php" class="<?php echo ($current_page == 'about.php') ? 'active' : ''; ?>">About Us</a>
        <a href="<?php echo $full_base; ?>services.php" class="<?php echo ($current_page == 'services.php') ? 'active' : ''; ?>">Services</a>
        <a href="<?php echo $full_base; ?>contact.php" class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a>

        <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-dropdown">
                <a class="user-name-btn">
                    <i class="fas fa-user-circle"></i> <?php echo explode(' ', $_SESSION['user_name'])[0]; ?>
                </a>
                <div class="dropdown-content">
                    <?php if($_SESSION['role'] == 'admin'): ?>
                        <a href="<?php echo $full_base; ?>admin/dashboard.php"><i class="fas fa-chart-line"></i> Admin Panel</a>
                        <a href="<?php echo $full_base; ?>admin/add-service.php"><i class="fas fa-plus"></i> Add Service</a>
                    <?php else: ?>
                        <a href="<?php echo $full_base; ?>user/dashboard.php"><i class="fas fa-calendar-check"></i> My Bookings</a>
                    <?php endif; ?>
                    <a href="<?php echo $full_base; ?>logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="<?php echo $full_base; ?>login.php" class="<?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a>
            <a href="<?php echo $full_base; ?>signup.php" class="btn-primary <?php echo ($current_page == 'signup.php') ? 'active' : ''; ?>" style="padding: 8px 20px; color: white !important;">Sign Up</a>
        <?php endif; ?>
    </div>
</nav>
