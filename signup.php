<?php
session_start();
include 'config/db.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'admin') redirect('admin/dashboard.php');
    else redirect('user/dashboard.php');
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['signup'])) {
    // $name = $conn->real_escape_string($_POST['full_name']);
    $rawName = trim($_POST['full_name']);

    // Split name
    $nameParts = explode(' ', $rawName);

    // Capitalize first name
    $nameParts[0] = ucfirst(strtolower($nameParts[0]));

    // Rebuild full name
    $formattedName = implode(' ', $nameParts);

    // Escape for DB
    $name = $conn->real_escape_string($formattedName);
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $check = $conn->query("SELECT id FROM users WHERE email = '$email'");
    if ($check->num_rows > 0) {
        $error = "Email already exists!";
    } else {
        $sql = "INSERT INTO users (full_name, email, password, role) VALUES ('$name', '$email', '$password', 'user')";
        if ($conn->query($sql)) {
            $success = "Registration successful! Please login.";
        } else {
            $error = "Something went wrong!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - EventMaster</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-indigo: #6366f1;
            --dark-indigo: #4f46e5;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #f1f5f9;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .auth-wrapper {
            display: flex;
            width: 900px;
            height: 600px;
            background: #fff;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
        }

        .auth-info {
            flex: 1.2;
            background: linear-gradient(135deg, var(--primary-indigo), var(--dark-indigo));
            color: #fff;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: left;
            position: relative;
        }

        .auth-info h2 {
            font-size: 2.8rem;
            line-height: 1.2;
            margin-bottom: 20px;
            font-weight: 700;
        }

        .auth-info p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .auth-form-container {
            flex: 1;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-form-container h1 {
            font-size: 2rem;
            margin-bottom: 10px;
            color: #1e293b;
        }

        .auth-form-container p {
            color: #64748b;
            margin-bottom: 40px;
            font-size: 0.9rem;
        }

        .floating-group {
            position: relative;
            margin-bottom: 25px;
        }

        .floating-input {
            width: 100%;
            padding: 12px 0;
            font-size: 1rem;
            border: none;
            border-bottom: 2px solid #e2e8f0;
            outline: none;
            transition: 0.3s;
            background: transparent;
        }

        .floating-label {
            position: absolute;
            top: 12px;
            left: 0;
            color: #94a3b8;
            pointer-events: none;
            transition: 0.3s;
        }

        .floating-input:focus~.floating-label,
        .floating-input:not(:placeholder-shown)~.floating-label {
            top: -12px;
            font-size: 0.8rem;
            color: var(--primary-indigo);
            font-weight: 600;
        }

        .floating-input:focus {
            border-bottom-color: var(--primary-indigo);
        }

        .btn-auth {
            width: 100%;
            padding: 15px;
            background: var(--primary-indigo);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.4);
            margin-top: 10px;
        }

        .btn-auth:hover {
            background: var(--dark-indigo);
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.4);
        }

        .error-msg {
            background: #fef2f2;
            color: #ef4444;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border-left: 4px solid #ef4444;
        }

        .success-msg {
            background: #ecfdf5;
            color: #10b981;
            padding: 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            border-left: 4px solid #10b981;
        }

        .switch-auth {
            margin-top: 30px;
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
        }

        .switch-auth a {
            color: var(--primary-indigo);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 900px) {
            .auth-info {
                display: none;
            }

            .auth-wrapper {
                width: 450px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">
        <div class="auth-info">
            <h2>Your Unforgettable Journey Starts Here.</h2>
            <p>Experience the most intuitive event planning platform ever built. Simple, powerful, and built for you.</p>
            <div style="margin-top: auto; font-size: 0.8rem; opacity: 0.7;">© 2023 EventMaster Management</div>
        </div>
        <div class="auth-form-container">
            <h1>Sign Up</h1>
            <p>Create your account and start your free trial.</p>

            <?php if ($error): ?><div class="error-msg"><?php echo $error; ?></div><?php endif; ?>
            <?php if ($success): ?><div class="success-msg"><?php echo $success; ?></div><?php endif; ?>

            <form autocomplete="off" id="regForm" action="" method="POST">
                <div class="floating-group">
                    <input type="text" name="full_name" class="floating-input" placeholder=" " required id="name">
                    <label class="floating-label">Full Name</label>
                </div>
                <div class="floating-group">
                    <input type="email" name="email" class="floating-input" placeholder=" " required id="email">
                    <label class="floating-label">Email Address</label>
                </div>
                <div class="floating-group">
                    <input type="password" name="password" class="floating-input" placeholder=" " required id="password">
                    <label class="floating-label">Password</label>
                </div>
                <button type="submit" name="signup" class="btn-auth">Sign Up</button>
            </form>

            <div class="switch-auth">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('regForm').onsubmit = function() {
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const pass = document.getElementById('password').value;
            if (name.length < 3) {
                alert('Name must be at least 3 characters');
                return false;
            }
            if (!email.includes('@')) {
                alert('Please enter a valid email');
                return false;
            }
            if (pass.length < 6) {
                alert('Password must be at least 6 characters');
                return false;
            }
        };
    </script>
</body>

</html>