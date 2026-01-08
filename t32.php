<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all places from the database
$query = "SELECT places.*, states.state_name FROM places JOIN states ON places.state_id = states.state_id";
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
    <title>Manage Places</title>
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
    <h2>Manage Places</h2>
    <?php if ($message): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <a href="add_place.php" class="add-button">Add New Place</a>
    <a href="admin_dashboard.php"><button type="button" class="back-btn">Back to Dashboard</button></a>
    <table>
        <thead>
            <tr>
                <th>State</th>
                <th>Place Name</th>
                <th>Description</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['state_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['place_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                    <td>
                        <?php
                        $imagePath = '' . htmlspecialchars($row['image']);
                        if (!empty($row['image']) && file_exists($imagePath)) {
                            echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($row['place_name']) . '" width="100">';
                        } 
                        ?>
                    </td>
                    <td>
                        <a href="edit_place.php?place_name=<?php echo urlencode($row['place_name']); ?>">Edit</a>
                        <a href="delete_place.php?place_name=<?php echo urlencode($row['place_name']); ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
