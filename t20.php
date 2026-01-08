<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all feedback with joined state and guide information
$query = "
    SELECT feedback.*, 
           users.username, 
           states.state_name, 
           places.place_name, 
           guides.guide_name 
    FROM feedback
    JOIN users ON feedback.username = users.username
    JOIN states ON feedback.state_id = states.state_id
    JOIN places ON feedback.place_name = places.place_name
    JOIN guides ON feedback.guide_id = guides.guide_id
";
$result = $conn->query($query);

if (!$result) {
    die("Database query failed: " . $conn->error);
}

// Handle success message
$message = '';
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Feedback</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white */
        }

        th {
            background-color: rgba(76, 175, 80, 0.9); /* Slightly transparent green */
            color: white;
            padding: 10px;
        }

        td {
            text-align: center;
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.6); /* Semi-transparent white for table rows */
        }

        table, th, td {
            border: 1px solid black;
        }

        /* Style for the Add New State button */
        .add-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        .add-button:hover {
            background-color: #45a049;
        }
        .back-btn {
    margin-top: 20px;
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
    </style>
</head>
<body>
    <h2>Manage Feedback</h2>

    <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>User Name</th>
                <th>State Name</th>
                <th>Place Name</th>
                <th>Guide Name</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Feedback Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['username']); ?></td>
                    <td><?php echo htmlspecialchars($row['state_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['place_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['guide_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['rating']); ?></td>
                    <td><?php echo htmlspecialchars($row['comment']); ?></td>
                    <td><?php echo htmlspecialchars($row['feedback_date']); ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>

<?php
$conn->close();
?>
