<?php

session_start();

// Check if the user is logged in and username is set
if ( !isset($_SESSION['username'])) {
    error_log("User  is not logged in. Redirecting to login.php.");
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
    <title>User Dashboard</title>
    <link rel="stylesheet" href="dashboard.css"> <!-- Link to your CSS file -->
</head>
<body>
    <header>
        <h1 align="center">Welcome, <?php echo $username; ?>!</h1>
        <nav class="navbar">
            <ul>
                <li><a href="update_user_profile.php">Update Profile</a></li>
                <li><a href="view_user_profile.php">View Profile</a></li>
                <li><a href="delete_user_profile.php">Delete Profile</a></li>
                <li><a href="states.php">States</a></li>
                <li><a href="feedback.php">Leave Feedback</a></li>
                <li><a href="change_user_password.php">Change Password</a></li>

                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>
