<?php
session_start();
include('includes/db.php');

// Check if the user is logged in as admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if a username is provided for deletion
if (isset($_GET['username'])) {
    $usernameToDelete = $_GET['username'];

    // Confirm deletion on form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Disable foreign key checks
        mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

        // Execute the DELETE query
        $query = "DELETE FROM users WHERE username = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $usernameToDelete);

        if (mysqli_stmt_execute($stmt)) {
            // Re-enable foreign key checks
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

            // Redirect with a success message
            header("Location: users.php?message=User deleted successfully");
            exit();
        } else {
            echo "Error deleting user: " . mysqli_error($conn);

            // Re-enable foreign key checks if an error occurs
            mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");
        }
    }
} else {
    echo "No username specified for deletion.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="dashboard_profile.css">
    <title>Delete User</title>
</head>
<body><br><br>
<form method="POST" action="">
    <h2>Delete User</h2>
    <p>Are you sure you want to delete the profile for <?php echo htmlspecialchars($usernameToDelete); ?>?<br> This action cannot be undone.</p>
        <button type="submit">Confirm Delete</button>
        <a href="users.php" class="back-btn">Cancel</a>
    </form>
</body>
</html>
