<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all guides from the database
$query = "SELECT * FROM guides";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin_dashboard.css">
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
    <title>Manage Guides</title>
</head>
<body>
    <div class="container">
        <h2>Manage Guides</h2>
        <a href="add_guide.php" class="add-button">Add New Guide</a>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>State</th>
                    <th>Place</th>
                    <th>Language</th>
                    <th>Experience</th>
                    <th>Price Per Day</th>
                    <th>Availability</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['guide_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['state_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['place_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['language_spoken']); ?></td>
                            <td><?php echo htmlspecialchars($row['experience']); ?></td>
                            <td><?php echo htmlspecialchars($row['price_per_day']); ?></td>
                            <td><?php echo htmlspecialchars($row['availability']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>               
                            <td><?php echo htmlspecialchars($row['phone']); ?></td>
                            <td class="action-links">
                            <a href="edit_guide.php?username=<?php echo urlencode($row['username']); ?>">Edit</a> |
                                <a href="delete_guide.php?id=<?php echo $row['guide_id']; ?>" onclick="return confirm('Are you sure you want to delete this guide?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5">No guides found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table><br>
        <a href="admin_dashboard.php" class="back-btn">Back to Dashboard</a>
    </div>
</body>
</html>
