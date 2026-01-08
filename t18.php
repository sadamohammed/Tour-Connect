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

// Get the state from the query parameter
$state = isset($_GET['state']) ? $_GET['state'] : null; // Set to null if not provided

// Check if the state is provided
if ($state === null) {
    echo "No state selected.";
    exit();
}

// Fetch the state ID based on the state name
$state_id_query = "SELECT id FROM states WHERE state_name = ?"; // Adjust column name if necessary
$state_stmt = $conn->prepare($state_id_query);
$state_stmt->bind_param('s', $state);
$state_stmt->execute();
$state_result = $state_stmt->get_result();

if ($state_result->num_rows > 0) {
    $state_row = $state_result->fetch_assoc();
    $state_id = $state_row['id']; // Get the state_id from the result
} else {
    echo "Invalid state provided.";
    exit();
}

// Fetch famous places for the selected state
$sql = "SELECT place_id, place_name, description, image FROM places WHERE state_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) { // Check if statement preparation was successful
    $stmt->bind_param('i', $state_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Output the error if SQL statement preparation fails
    echo "SQL Error: " . $conn->error;
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Famous Places in <?php echo htmlspecialchars($state); ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .place {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px;
            padding: 15px;
            width: 300px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .place img {
            max-width: 100%;
            height: auto;
            border-radius: 5px;
        }
        .place h3 {
            margin-top: 10px;
            font-size: 18px;
        }
        .place p {
            font-size: 14px;
            color: #555;
        }
        .place a {
            display: block;
            margin-top: 10px;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }
        .place a:hover {
            background-color: #45a049;
 	.submit-btn {
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .submit-btn:hover {
            background-color: #45a049;
        }
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Famous Places in <?php echo htmlspecialchars($state); ?></h2>

    <div class="container">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="place">
                    <img src="<?php echo htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['place_name']); ?>">
                    <h3><?php echo htmlspecialchars($row['place_name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?></p>
                    <!-- Link to check available tour guides for the specific place -->
                    <a href="tourguides.php?place_id=<?php echo $row['place_id']; ?>&state=<?php echo urlencode($state); ?>">
                        Check for Available Tour Guides
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No famous places found for <?php echo htmlspecialchars($state); ?>.</p>
        <?php endif; ?>
    </div>

    <a href="states.php">
        <button type="button" class="submit-btn">Back to States</button>
    </a>
</body>
</html>

<?php
// Close the database connection
$stmt->close();
$conn->close();
?>
