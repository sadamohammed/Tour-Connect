<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['username'])) {
    echo "User is not logged in."; // Debugging line
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// Fetch guide details from the database
$sql = "SELECT * FROM guides WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            $guide_name = $row['guide_name'];
            $state_id = $row['state_id'];
            $place_name = $row['place_name'];
            $language_spoken = $row['language_spoken'];
            $experience = $row['experience'];
            $price_per_day = $row['price_per_day'];
            $availability = $row['availability'];
        } else {
            echo "No guide found for username: " . htmlspecialchars($username); // Debugging line
        }
    } else {
        echo "Error executing query: " . htmlspecialchars($stmt->error); // Debugging line
    }
    $stmt->close();
} else {
    echo "Error preparing statement: " . htmlspecialchars($conn->error); // Debugging line
}

// Fetch states for dropdown
$states_sql = "SELECT * FROM states"; // Adjust according to your actual table name
$states_result = $conn->query($states_sql);

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $guide_name = $_POST['guide_name'];
    $state_id = $_POST['state_id'];
    $place_name = $_POST['place_name'];
    $language_spoken = $_POST['language_spoken'];
    $experience = $_POST['experience'];
    $price_per_day = $_POST['price_per_day'];
    $availability = isset($_POST['availability']) ? 1 : 0; // Checkbox handling

    // Update guides table
    $update_guide_sql = "UPDATE guides SET guide_name=?, state_id=?, place_name=?, language_spoken=?, experience=?, price_per_day=?, availability=? WHERE username=?";
    if ($update_guide_stmt = $conn->prepare($update_guide_sql)) {
        $update_guide_stmt->bind_param("sissdids", $guide_name, $state_id, $place_name, $language_spoken, $experience, $price_per_day, $availability, $username);
        if ($update_guide_stmt->execute()) {
            echo "Guide profile updated successfully!";
        } else {
            echo "Error updating guide profile: " . $update_guide_stmt->error; // More detail on SQL error
        }
        $update_guide_stmt->close();
    } else {
        echo "Error preparing update statement: " . $conn->error; // Debugging line for SQL error
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Guide Profile</title>
    <link rel="stylesheet" href="guide_dashboard.css">
    <link rel="stylesheet" href="dashboard_profile.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> <!-- Ensure jQuery is loaded -->
<script>
$(document).ready(function() {
    $('#state_id').change(function() {
        var stateId = $(this).val();
        
        if (stateId) {
            $.ajax({
                url: 'get_places.php',
                type: 'GET',
                data: { state_id: stateId },
                success: function(data) {
                    $('#place_name').html('<option value="">Select Place</option>' + data); // Populate with new options
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching places: ", error); // Log AJAX errors for debugging
                }
            });
        } else {
            $('#place_name').html('<option value="">Select Place</option>'); // Reset dropdown if no state selected
        }
    });
});
</script>


</head>
<body>
<div class="navbar">
    <ul>
        <li><a href="guide_dashboard.php">Dashboard</a></li>
        <li><a href="view_guide_profile.php">View Guide</a></li>
        <li><a href="update_guide_profile.php">Guide Profile</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
<div class='form-container'>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <h2>Update Your Guide Profile</h2>
        <label for="guide_name">Guide Name:</label>
        <input type="text" name="guide_name" id="guide_name" value="<?php echo htmlspecialchars($guide_name); ?>"><br><br>
        
        <label for="state_id">State:</label>
        <select name="state_id" id="state_id">
                <option value="">Select State</option>
                <?php while ($state = $states_result->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($state['state_id']) ?>" <?= $state_id == $state['state_id'] ? "selected" : ""; ?>>
                        <?= htmlspecialchars($state['state_name']) ?>
                    </option>
                <?php endwhile; ?>
            </select><br><br>

            <label for="place_name">Place:</label>
            <select name="place_name" id="place_name">
                <option value="">Select Place</option>
                <?php if (!empty($place_name)): ?>
                    <option value="<?= htmlspecialchars($place_name) ?>" selected><?= htmlspecialchars($place_name) ?></option>
                <?php endif; ?>
            </select><br><br>

        <label for="language_spoken">Language Spoken:</label>
        <input type="text" name="language_spoken" id="language_spoken" value="<?php echo htmlspecialchars($language_spoken); ?>"><br><br>

        <label for="experience">Experience (in years):</label>
        <input type="number" name="experience" id="experience" value="<?php echo htmlspecialchars($experience); ?>"><br><br>

        <label for="price_per_day">Price per Day:</label>
        <input type="text" name="price_per_day" id="price_per_day" value="<?php echo htmlspecialchars($price_per_day); ?>"><br><br>

        <label for="availability">Available:</label>
        <input type="checkbox" name="availability" id="availability" <?php echo ($availability ? 'checked' : ''); ?>><br><br>

        <input type="submit" value="Update" style="background-color: #4CAF50; color: white; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer;">
        <a href="guide_dashboard.php"><button type="button">Back</button></a>
    </form>
</div>
</body>
</html>
