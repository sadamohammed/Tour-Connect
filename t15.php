<?php
session_start();
include('includes/db.php');
// Check if the user is logged in and username is set
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
} else {
    error_log("User  is logged in: " . $_SESSION['username']);
}

// Access the username from the session
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guide Dashboard</title>
    <link rel="stylesheet" href="guide_dashboard.css"> <!-- Link to your CSS file -->
</head>
<body>
    <header>
        <h1 align="center">Welcome Guide <?php echo $username; ?>!</h1>
        <nav class="navbar">
            <ul>
                <li><a href="update_guide_profile.php">Guide Profile</a></li>
                <li><a href="update_guide_details.php">Guide Details</a></li>
                <li><a href="view_guide_profile.php">View Profile</a></li>
                <li><a href="guide_view_feedback.php">View Feedback </a></li>
                <li><a href="change_guide_password.php">Change Password</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>
