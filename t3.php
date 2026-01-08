<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the state name from the form
    $stateId=$_POST['state_id'];
    $stateName = $_POST['state_name'];

    // Insert the new state into the database
    $query = "INSERT INTO states (state_id,state_name) VALUES (?,?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('is', $stateId,$stateName);

    if ($stmt->execute()) {
        // Redirect to states page with a success message
        header("Location: state.php?message=State added successfully");
        exit();
    } else {
        echo "Error adding state: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin_dashboard.css">
    <link rel="stylesheet" href="dashboard_profile.css">
    <title>Add State</title>
</head>
<body><br>
    <form action="add_state.php" method="POST">
    <h2>Add New State</h2>
    <label for="state_id">State Id:</label>
    <input type="text" name="state_id" id="state_id" required><br>
        <label for="state_name">State Name:</label>
        <input type="text" name="state_name" id="state_name" required><br><br>
        <button type="submit">Add State</button>   <a  class="back-btn" href="state.php">Back to Manage States</a>
    </form>
</body>
</html>
