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

// Fetch all the states from the states table
$sql = "SELECT state_name FROM states";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>States in India</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .image-container {
            width: 100%;
            height: 100vh; /* Full viewport height */
            position: relative;
        }
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent background */
            padding: 20px;
            border-radius: 10px;
        }
        .state-select {
            width: 300px;
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #4CAF50;
            cursor: pointer;
        }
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
    </style>
    <script>
        function redirectToPlaces() {
            const stateSelect = document.getElementById('stateSelect');
            const selectedState = stateSelect.value;
            if (selectedState) {
                window.location.href = "places.php?state=" + encodeURIComponent(selectedState);
            }
        }
    </script>
</head>
<body>
    <div class="image-container">
        <!-- Replace 'images/state.jpg' with your actual image path -->
        <img src="images/photo1.jpg" alt="State Image Background">

        <div class="container">
            <h2>Select a State in India</h2>
            <select id="stateSelect" class="state-select" onchange="redirectToPlaces()">
                <option value="">-- Select a State --</option>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <option value="<?php echo htmlspecialchars($row['state_name']); ?>">
                            <?php echo htmlspecialchars($row['state_name']); ?>
                        </option>
                    <?php endwhile; ?>
                <?php else: ?>
                    <option value="">No states available</option>
                <?php endif; ?>
            </select>
            <br>
            <a href="user_dashboard.php">
                <button type="button" class="submit-btn">Back to Dashboard</button>
            </a>
        </div>
    </div>
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
