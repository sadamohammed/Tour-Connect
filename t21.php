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
    $place_name = $_GET['place_name']; // Get the place name from the URL

    // Fetch place data
    $query = "SELECT * FROM places WHERE place_name = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $place_name);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the place data was retrieved
    if ($row = $result->fetch_assoc()) {
        // Set variables for each form field
        $currentPlaceName = $row['place_name'];
        $currentStateId = $row['state_id'];
        $currentDescription = $row['description'];
        $currentImage = $row['image'];
    } else {
        echo "Place not found.";
        exit();
    }

    // Fetch all states for the dropdown
    $query = "SELECT * FROM states";
    $states = $conn->query($query);

    // Handle form submission
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $stateId = intval($_POST['state_id']);
        $newPlaceName = trim($_POST['place_name']);
        $description = trim($_POST['description']);

        if (!empty($_FILES['image']['name'])) {
            $image = basename($_FILES["image"]["name"]);
            $targetFilePath = "images/" . $image;

            // Check if the file was moved successfully
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $image = $image;
            } else {
                echo "Error uploading file.";
                $image = $currentImage; // Retain the current image if upload fails
            }
        } else {
            $image = $currentImage; // Keep existing image if no new one is uploaded
        }

        // Update place in the database
        $updateQuery = "UPDATE places SET place_name = ?, state_id = ?, description = ?, image = ? WHERE place_name = ?";
        $updateStmt = $conn->prepare($updateQuery);
        $updateStmt->bind_param('sisss', $newPlaceName, $stateId, $description, $image, $place_name);

        if ($updateStmt->execute()) {
            header("Location: place.php?message=Place updated successfully");
            exit();
        } else {
            echo "Error updating place: " . $conn->error;
        }
    }
} else {
    echo "Place name not provided.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Place</title>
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
        .back-btn {
            background-color: #007bff;
        }
        .back-btn:hover {
            background-color: #0056b3;
        }
        img {
            max-width: 100px;
            height: auto;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h2>Edit Place</h2>
    <form action="edit_place.php?place_name=<?php echo urlencode($place_name); ?>" method="POST" enctype="multipart/form-data">
        <label for="state_id">Select State:</label>
        <select name="state_id" id="state_id" required>
            <?php while ($state = $states->fetch_assoc()): ?>
                <option value="<?php echo $state['state_id']; ?>" <?php if ($state['state_id'] == $currentStateId) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($state['state_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label for="place_name">Place Name:</label>
        <input type="text" name="place_name" id="place_name" value="<?php echo htmlspecialchars($currentPlaceName); ?>" required>
        <br><br>

        <label for="description">Description:</label>
        <input type="text" name="description" id="description" value="<?php echo htmlspecialchars($currentDescription); ?>" required>
        <br><br>


        <button type="submit">Update Place</button>
        <a href="place.php"><button type="button" class="back-btn">Back to Manage Places</button></a>
    </form>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
