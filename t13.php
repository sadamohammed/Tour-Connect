<?php
// Start the session
session_start();

// Include the database connection file
include('includes/db.php');

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in user's username from the session
$username = $_SESSION['username'];

// Check if the delete action has been confirmed
if (isset($_POST['confirm_delete'])) {
    // Prepare a statement to clear the profile-related data (e.g., set it to NULL or empty)
    $delete_sql = "UPDATE users SET id_type = NULL, id_number = NULL, name = '', gender = NULL, country = '', address = '', phone = '', email = '' WHERE username = ?";
    if ($stmt = $conn->prepare($delete_sql)) {
        $stmt->bind_param("s", $username);
        
        if ($stmt->execute()) {
            echo "Profile data deleted successfully!";
            // You can redirect or display a message here
            header("Location: user_dashboard.php");
            exit();
        } else {
            echo "Error deleting profile data: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Error preparing delete statement: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Profile Data</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <h2>Delete Your Profile Data</h2>
    <p>Are you sure you want to delete your profile data? This action cannot be undone.</p>
    <div class="form-container">
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
        <input type="submit" name="confirm_delete" style="background-color: #4CAF50; color: white; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer;">
        <a href="user_dashboard.php"><button type="button" style="background-color: #4CAF50; color: white; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer;">Back</button></a>
    </form>
</div>
</body>
</html>
