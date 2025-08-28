<?php
@include 'config.php';

session_start();

if (isset($_POST['btn'])) {
    // Fetching form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Query to fetch user details including role
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $run = mysqli_query($con, $query);

    if ($run) {
        $totalrows = mysqli_num_rows($run);

        if ($totalrows == 1) {
            $row = mysqli_fetch_assoc($run);
            $role = $row['role']; // Fetching the role column from the database

            $_SESSION['email'] = $email;
            $_SESSION['role'] = $role;

            if ($role == 'admin') {
                header('Location: dashboard.php'); // Admin Dashboard
            } elseif ($role == 'parent') {
                header('Location: parent_dashboard.php'); // Parent Dashboard
            } elseif ($role == 'hospital') {
                header('Location: hospital_dashboard.php'); // Hospital Dashboard
            } else {
                echo "<script>alert('Invalid role assigned. Contact Admin.');</script>";
            }
        } else {
            echo "<script>alert('Username and password are incorrect');</script>";
        }
    } else {
        echo "<script>alert('Database error. Try again later.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - Vaccination Management System</title>
    <link rel="stylesheet" href="style.css"> <!-- Tumhara main CSS file -->
    <style>
        body {
            background-color: #111;
            color: #fff;
            font-family: 'Segoe UI', sans-serif;
        }
        header {
            background-color: #1a1a1a;
            padding: 30px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #ff3c3c;
        }

        header h2 {
            color: #ff3c3c;
            font-size: 30px;
            display: flex;
            align-items: center;
        }

        header nav a {
            color: #fff;
            margin: 0 20px;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
        }

        .logo {
            position: relative;
            width: 50px;
            height: 100px;
            background-color: #b30000;
            border-radius: 10px;
            margin-right: 15px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .logo::before {
            content: '';
            position: absolute;
            top: -5px;
            left: 12px;
            width: 25px;
            height: 10px;
            background-color: #ff3c3c;
            border-radius: 5px;
        }

        .logo .needle {
            position: absolute;
            top: -25px;
            width: 2px;
            height: 25px;
            background-color: #ff3c3c;
        }

        .logo .syringe-bar {
            position: absolute;
            top: 50%;
            width: 20px;
            height: 10px;
            background-color: #ff3c3c;
            border-radius: 5px;
            transform: translateY(-50%);
        }

        .heartbeat {
            position: absolute;
            bottom: -15px;
            width: 100%;
            height: 3px;
            background: transparent;
            border: 2px solid #ff3c3c;
            animation: heartbeat 1.5s infinite linear;
        }

        .heartbeat::before {
            content: "";
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #ff3c3c;
            border-radius: 50%;
            top: -5px;
            animation: heartbeat-anim 1.5s infinite linear;
        }

        @keyframes heartbeat {
            0%, 100% {
                transform: scaleX(1);
            }
            50% {
                transform: scaleX(1.2);
            }
        }

        @keyframes heartbeat-anim {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }

        .login-container {
            max-width: 400px;
            margin: 80px auto;
            background: #1c1c1c;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 10px #d90429;
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #d90429;
        }
        .login-container input,
        .login-container select,
        .login-container button {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: none;
            border-radius: 8px;
            font-size: 16px;
        }
        .login-container input,
        .login-container select {
            background-color: #2c2c2c;
            color: #fff;
        }
        .login-container button {
            background-color: #d90429;
            color: #fff;
            cursor: pointer;
        }
        .login-container button:hover {
            background-color: #ff2e43;
        }
        footer {
            background-color: #111;
            padding: 40px 30px;
            color: #ccc;
            border-top: 2px solid #ff3c3c;
        }

        footer h3 {
            color: #ff3c3c;
            margin-bottom: 10px;
        }

        footer a {
            color: #ccc;
            text-decoration: none;
            font-size: 14px;
        }

        footer p {
            font-size: 14px;
        }

        .footer-columns {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .footer-column {
            flex: 1;
            min-width: 180px;
            margin-bottom: 20px;
        }

        .footer-bottom {
            text-align: center;
            margin-top: 30px;
            font-size: 13px;
            color: #777;
        }

        .footer-bottom small {
            font-size: 16px;
            color:rgb(110, 11, 11);
        }

        .mission-line {
            color: #ccc;
            font-size: 14px;
            margin-top: 5px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header>
        <div style="display: flex; align-items: center; justify-content: center;">
            <div class="logo">
                <div class="needle"></div>
                <div class="syringe-bar"></div>
                <div class="heartbeat"></div>
            </div>
            <h2>Vaccination Management</h2>
        </div>
        
        <nav>
            <a href="#">Dashboard</a>
            <a href="#">My Children</a>
            <a href="#">Vaccination Dates</a>
            <a href="#">My Profile</a>
            <a href="#">Logout</a>
        </nav>
    </header>
    
    <!-- 🔐 Login Form -->
    <div class="login-container">
        <h2>User Login</h2>
        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="btn">Login</button>
        </form>
    </div>

    <footer>
        <div class="footer-columns">
            <div class="footer-column">
                <h3>About Us</h3>
                <p>We provide a secure and easy vaccination tracking system for parents to ensure timely immunization for their children.</p>
            </div>
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul style="list-style: none; padding-left: 0;">
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">My Children</a></li>
                    <li><a href="#">Vaccination Dates</a></li>
                    <li><a href="#">Help</a></li>
                </ul>
            </div>
            <div class="footer-column">
                <h3>Contact</h3>
                <p>📍 Block A, Main Road, Karachi</p>
                <p>📞 +92 300 1234567</p>
                <p>✉️ info@vaccination.pk</p>
            </div>
        </div>
        <div class="footer-bottom">
            <small>&copy; 2025 Vaccination Management. All Rights Reserved.</small>
        </div>
    </footer>
</body>
</html>
