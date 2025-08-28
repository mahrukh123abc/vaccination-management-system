<?php
session_start();
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'user') {
    header("Location: manage.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Dashboard</title>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['email']; ?>!</h1>
  <p>This is the User Dashboard.</p>
  <a href="logout.php">Logout</a>
</body>
</html>
