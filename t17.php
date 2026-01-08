<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if a username is provided in the URL
if (!isset($_GET['username'])) {
    header("Location: guide.php");
    exit();
}

$username = $_GET['username'];

// Fetch guide details based on the username
$query = "SELECT * FROM guides WHERE username = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$guide = $result->fetch_assoc();

if (!$guide) {
    echo "Guide not found!";
    exit();
}

// Process form submission for updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $guide_name = $_POST['guide_name'];
    $state_id = $_POST['state_id'];
    $place_name = $_POST['place_name'];
    $language_spoken = $_POST['language_spoken'];
    $experience = $_POST['experience'];
    $price_per_day = $_POST['price_per_day'];
    $availability = $_POST['availability'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    // Update guide details in the database
    $update_query = "UPDATE guides SET guide_name = ?, state_id = ?, place_name = ?, language_spoken = ?, experience = ?, price_per_day = ?, availability = ?, email = ?, phone = ? WHERE username = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("sisssdssss", $guide_name, $state_id, $place_name, $language_spoken, $experience, $price_per_day, $availability, $email, $phone, $username);

    if ($update_stmt->execute()) {
        header("Location: guide.php?message=Guide updated successfully");
        exit();
    } else {
        echo "Error updating guide: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Guide</title>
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
    <h2>Edit Guide - <?php echo htmlspecialchars($guide['guide_name']); ?></h2>
    <form action="" method="POST">
        <label for="guide_name">Guide Name:</label>
        <input type="text" name="guide_name" id="guide_name" value="<?php echo htmlspecialchars($guide['guide_name']); ?>" required><br><br>

        <label for="state_id">State:</label>
        <select name="state_id" id="state_id" required>
            <!-- Populate state options dynamically -->
            <?php
            $states_query = "SELECT state_id, state_name FROM states";
            $states_result = $conn->query($states_query);
            while ($state = $states_result->fetch_assoc()):
                $selected = ($guide['state_id'] == $state['state_id']) ? 'selected' : '';
                echo "<option value='{$state['state_id']}' $selected>{$state['state_name']}</option>";
            endwhile;
            ?>
        </select><br><br>

        <label for="place_name">Place Name:</label>
        <input type="text" name="place_name" id="place_name" value="<?php echo htmlspecialchars($guide['place_name']); ?>" required><br><br>

        <label for="language_spoken">Language Spoken:</label>
        <input type="text" name="language_spoken" id="language_spoken" value="<?php echo htmlspecialchars($guide['language_spoken']); ?>" required><br><br>

        <label for="experience">Experience (Years):</label>
        <input type="number" name="experience" id="experience" value="<?php echo htmlspecialchars($guide['experience']); ?>" required><br><br>

        <label for="price_per_day">Price per Day:</label>
        <input type="number" step="0.01" name="price_per_day" id="price_per_day" value="<?php echo htmlspecialchars($guide['price_per_day']); ?>" required><br><br>

        <label for="availability">Availability:</label>
        <input type="text" name="availability" id="availability" value="<?php echo htmlspecialchars($guide['availability']); ?>" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($guide['email']); ?>" required><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($guide['phone']); ?>" required><br><br>

        <button type="submit">Update Guide</button>
    </form>
</body>
</html>
