<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    redirect('../login.php');
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // First, get image path to delete the file
    $sql = "SELECT image FROM events WHERE id = $id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $event = $result->fetch_assoc();
        $image_path = $event['image'];

        // Check if there are bookings for this event
        $check_bookings = $conn->query("SELECT id FROM bookings WHERE event_id = $id");
        if ($check_bookings->num_rows > 0) {
            echo "<script>alert('Cannot delete service: Active bookings exist for this event.'); window.location.href='dashboard.php';</script>";
            exit;
        }

        // Delete from database
        $delete_sql = "DELETE FROM events WHERE id = $id";
        if ($conn->query($delete_sql)) {
            // Delete actual image file if it's in uploads
            if (strpos($image_path, 'uploads/') !== false && file_exists("../" . $image_path)) {
                unlink("../" . $image_path);
            }
            echo "<script>alert('Service deleted successfully!'); window.location.href='dashboard.php';</script>";
        } else {
            echo "Error deleting record: " . $conn->error;
        }
    } else {
        redirect('dashboard.php');
    }
} else {
    redirect('dashboard.php');
}
?>
