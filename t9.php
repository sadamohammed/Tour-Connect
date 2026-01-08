<?php
session_start();
include('includes/db.php');

// Check if the user is logged in as admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $guideId = intval($_GET['id']);

    // First, delete any feedback associated with this guide
    $deleteFeedbackQuery = "DELETE FROM feedback WHERE guide_id = ?";
    $feedbackStmt = $conn->prepare($deleteFeedbackQuery);
    $feedbackStmt->bind_param('i', $guideId);
    $feedbackStmt->execute();

    // Now delete the guide
    $query = "DELETE FROM guides WHERE guide_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $guideId);

    if ($stmt->execute()) {
        header("Location: guide.php?message=Guide deleted successfully");
        exit();
    } else {
        echo "Error deleting guide: " . $conn->error;
    }
} else {
    echo "Guide ID not provided.";
}
?>