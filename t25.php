<?php
session_start();
include('includes/db.php');

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    echo "User is not logged in.";
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch guide ID based on the username
$guide_id = null;
$sql = "SELECT guide_id FROM guides WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $guide_id = $row['guide_id'];
        } else {
            echo "No guide found for username: " . htmlspecialchars($username);
            exit();
        }
    } else {
        echo "Error executing query: " . htmlspecialchars($stmt->error);
        exit();
    }
    $stmt->close();
}

// Fetch feedback for the guide
$feedbacks = [];
if ($guide_id !== null) {
    $sql = "SELECT * FROM feedback WHERE guide_id = ?";
    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("i", $guide_id);
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            while ($feedback = $result->fetch_assoc()) {
                $feedbacks[] = $feedback; // Store each feedback in an array
            }
        } else {
            echo "Error executing query: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    } else {
        echo "Error preparing statement: " . htmlspecialchars($conn->error);
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="guide_dashboard.css">
        <title>View Feedback</title>
    <style>
        .feedback-box {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            margin: 15px 0;
            background-color: #f9f9f9;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .feedback-box p {
            margin: 5px 0;
        }

        .feedback-header {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .feedback-rating {
            color: #ffcc00;
        }

        @media (max-width: 600px) {
            .feedback-box {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="feedback-box">
        <?php if (!empty($feedbacks)): ?>
            <?php foreach ($feedbacks as $feedback): ?>
                    <p><strong>Feedback:</strong> <?php echo htmlspecialchars($feedback['comment']); ?></p>
                    <p><strong>Rating:</strong> <span class="feedback-rating"><?php echo str_repeat("★", $feedback['rating']); ?></span></p>
                    <p><strong>Submitted by:</strong> <?php echo htmlspecialchars($feedback['username']); ?></p>
                    <p><strong>Date:</strong> <?php echo htmlspecialchars($feedback['feedback_date']); ?></p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No feedback available for this guide.</p>
        <?php endif; ?>
    </div>
</body>
</html>
