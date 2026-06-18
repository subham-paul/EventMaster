<?php
session_start();
include '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM events WHERE id = $id";
$result = $conn->query($sql);
$event = $result->fetch_assoc();

if (!$event) {
    header("Location: dashboard.php");
    exit();
}

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_service'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = $_POST['price'];

    $db_image_path = $event['image'];

    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "../assets/images/";
        if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);

        $file_name = time() . '_' . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            if (!empty($event['image']) && file_exists("../" . $event['image'])) {
                unlink("../" . $event['image']);
            }
            $db_image_path = "assets/images/" . $file_name;
        }
    }

    $update_sql = "UPDATE events SET title='$title', category='$category', description='$description', price='$price', image='$db_image_path' WHERE id=$id";

    if ($conn->query($update_sql)) {
        $message = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Service updated successfully!</div>";
        $res = $conn->query($sql);
        $event = $res->fetch_assoc();
    } else {
        $message = "<div class='alert alert-error'><i class='fas fa-exclamation-circle'></i> Error: " . $conn->error . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Service - EventMaster Admin</title>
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
        .nav-link i { font-size: 1.1rem; }

        /* Main Content */
        .main-content { margin-left: var(--sidebar-width); padding: 30px 40px; }
        .content-card { background: white; border-radius: 24px; box-shadow: 0 4px 25px rgba(0,0,0,0.04); padding: 40px; border: 1px solid #f1f5f9; max-width: 800px; margin: 0 auto; }

        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 600; color: #475569; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 12px; font-size: 1rem; transition: 0.3s; background: #fdfdfd; }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1); }

        .preview-box { width: 100%; height: 250px; border: 2px dashed #e2e8f0; border-radius: 15px; margin-top: 15px; display: flex; align-items: center; justify-content: center; overflow: hidden; background-color: #f8fafc; }
        .preview-box img { width: 100%; height: 100%; object-fit: cover; }

        .alert { padding: 15px; border-radius: 12px; margin-bottom: 25px; font-weight: 500; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #ecfdf5; color: #10b981; border: 1px solid #d1fae5; }
        .alert-error { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }

        .btn-submit { background: var(--primary); color: white; border: none; padding: 15px 30px; border-radius: 12px; font-weight: 700; width: 100%; cursor: pointer; transition: 0.3s; margin-top: 20px; }
        .btn-submit:hover { background: #4f46e5; transform: translateY(-2px); box-shadow: 0 10px 20px rgba(99, 102, 241, 0.2); }
        .btn-delete-alt { color: #ef4444; text-decoration: none; font-weight: 600; font-size: 0.9rem; transition: 0.2s; }
        .btn-delete-alt:hover { color: #dc2626; }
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
                <a href="dashboard.php" class="nav-link"><i class="fas fa-th-large"></i> Dashboard</a>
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
        <div style="margin-bottom: 35px; display: flex; justify-content: space-between; align-items: flex-end;">
            <div>
                <h1 style="font-size: 1.8rem; font-weight: 700;">Edit Service</h1>
                <p style="color: #64748b;">Update the details of "<?php echo htmlspecialchars($event['title']); ?>".</p>
            </div>
            <a href="delete-service.php?id=<?php echo $event['id']; ?>" class="btn-delete-alt" onclick="return confirm('Permanently delete this service?')">
                <i class="fas fa-trash-alt"></i> Delete Service
            </a>
        </div>

        <div class="content-card">
            <?php echo $message; ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Service Title</label>
                    <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($event['title']); ?>" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category" class="form-control" required>
                            <?php
                            $categories = ['Marriage', 'Corporate', 'Photography', 'Catering', 'Party', 'Entertainment'];
                            foreach($categories as $cat) {
                                $selected = ($event['category'] == $cat) ? 'selected' : '';
                                echo "<option value='$cat' $selected>$cat</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Price (₹)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $event['price']; ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($event['description']); ?></textarea>
                </div>

                <div class="form-group">
                    <label>Service Image (Leave blank to keep current)</label>
                    <input type="file" name="image" id="imageInput" class="form-control" accept="image/*">
                    <div class="preview-box" id="imagePreview">
                        <?php
                        $img = $event['image'];
                        if (strpos($img, 'assets/images/') === false && strpos($img, 'uploads/') === false) { $img = '../assets/images/' . $img; } else { $img = '../' . $img; }
                        ?>
                        <img src="<?php echo $img; ?>" alt="Current Image" onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                    </div>
                </div>

                <button type="submit" name="update_service" class="btn-submit">
                    <i class="fas fa-save" style="margin-right: 10px;"></i> Save Changes
                </button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {
            const preview = document.getElementById('imagePreview');
            const file = event.target.files[0];

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="New Image Preview">`;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
