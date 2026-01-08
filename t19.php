<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if a state ID is provided
if (isset($_GET['id'])) {
    $stateId = intval($_GET['id']); // Get the state ID from the URL

    // Start transaction to handle multiple queries safely
    $conn->begin_transaction();

    try {
        // First, delete any related rows in the `guides` table
        $deleteGuidesQuery = "DELETE FROM guides WHERE state_id = ?";
        $stmt = $conn->prepare($deleteGuidesQuery);
        $stmt->bind_param('i', $stateId);
        $stmt->execute();

        // Next, delete any related rows in the `places` table
        $deletePlacesQuery = "DELETE FROM places WHERE state_id = ?";
        $stmt = $conn->prepare($deletePlacesQuery);
        $stmt->bind_param('i', $stateId);
        $stmt->execute();

        // Then, delete the state itself
        $deleteStateQuery = "DELETE FROM states WHERE state_id = ?";
        $stmt = $conn->prepare($deleteStateQuery);
        $stmt->bind_param('i', $stateId);
        $stmt->execute();

        // Commit the transaction
        $conn->commit();

        // Redirect to states page with a success message
        header("Location: state.php?message=State deleted successfully");
        exit();
    } catch (Exception $e) {
        // Roll back the transaction if there was an error
        $conn->rollback();
        echo "Error deleting state: " . $e->getMessage();
    }
} else {
    echo "State ID not provided.";
}
?>
