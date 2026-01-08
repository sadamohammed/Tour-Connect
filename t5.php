<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all states for the dropdown
$query = "SELECT * FROM states";
$states = $conn->query($query);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the state ID and place name from the form
    $stateId = intval($_POST['state_id']);
    $placeName = trim($_POST['place_name']);
    $description = trim($_POST['description']);
    $image = trim($_POST['image']); // Consider changing this to handle file uploads

    // Validate inputs
    if (empty($placeName) || empty($description) || empty($image)) {
        $error = "All fields are required.";
    } else {
        // Check if the place already exists
        $checkQuery = "SELECT * FROM places WHERE place_name = ? AND state_id = ?";
        $checkStmt = $conn->prepare($checkQuery);
        $checkStmt->bind_param('si', $placeName, $stateId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows > 0) {
            $error = "Error: The place '$placeName' already exists in the selected state.";
        } else {
            // Insert the new place into the database
            $query = "INSERT INTO places (place_name, state_id, description, image) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param('siss', $placeName, $stateId, $description, $image);

            if ($stmt->execute()) {
                header("Location: place.php?message=Place added successfully");
                exit();
            } else {
                $error = "Error adding place: " . $conn->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Place</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        form {
            margin: 20px;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 8px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
        .error {
            color: red;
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
    <h2>Add New Place</h2>
    <?php if (isset($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form action="add_place.php" method="POST">
        <label for="state_id">Select State:</label>
        <select name="state_id" id="state_id" required>
            <?php while ($state = $states-> fetch_assoc()): ?>
                <option value="<?php echo $state['state_id']; ?>"><?php echo htmlspecialchars($state['state_name']); ?></option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label for="place_name">Place Name:</label>
        <input type="text" name="place_name" id="place_name" required>
        <br><br>

        <label for="description">Description:</label>
        <input type="text" name="description" id="description" required>
        <br><br>

        <label for="image">Image:</label>
        <input type="text" name="image" id="image" required>
        <br><br>

        <button type="submit">Add Place</button>
    </form>
    <a href="place.php" class="back-btn">Back to Places</a>
</body>
</html>