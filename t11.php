<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if a place name is provided
if (isset($_GET['place_name'])) {
    $placeName = $_GET['place_name']; // Get the place name from the URL

    // Execute DELETE query to remove the place
    $query = "DELETE FROM places WHERE place_name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $placeName);

    if ($stmt->execute()) {
        // Redirect to places page with a success message
        header("Location: place.php?message=Place deleted successfully");
        exit();
    } else {
        echo "Error deleting place: " . $conn->error;
    }
} else {
    echo "Place name not provided.";
}
?>
