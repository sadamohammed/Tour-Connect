<?php
session_start();
include('includes/db.php');
// Check if user is logged in as admin
if ($_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
   
}
else {
    error_log("User  is logged in: " . $_SESSION['username']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin_dashboard.css"> <!-- Include your CSS file -->
</head>
<body>
    <header>
       <h1 align="center">Welcome, Admin <?php echo $_SESSION['username']; ?>!</h1>
        <nav class="navbar">
            <ul>
                <li><a href="users.php">Users</a></li>
                <li><a href="state.php">States</a></li>
                <li><a href="place.php">Places</a></li>
                <li><a href="guide.php">Guides</a></li>
                <li><a href="feedbac.php">Feedback</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>
