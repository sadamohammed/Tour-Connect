<?php
session_start();
include('includes/db.php');

// Ensure the user is logged in as an admin
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch states for the state dropdown
$states_query = "SELECT state_id, state_name FROM states";
$states_result = $conn->query($states_query);

// Fetch users who are guides for the username dropdown
$guides_query = "SELECT  username FROM users WHERE user_type = 'guide'";
$guides_result = $conn->query($guides_query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get form data
    $state_id = $_POST['state_id'] ?? '';
    $place_name = $_POST['place_name'] ?? '';
    $guide_name = $_POST['guide_name'] ?? '';
    $language_spoken = $_POST['language_spoken'] ?? '';
    $experience = $_POST['experience'] ?? 0;
    $price_per_day = $_POST['price_per_day'] ?? 0;
    $availability = $_POST['availability'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $username = $_POST['username'] ?? '';

    // Check for required fields
    if ($state_id && $place_name &&$guide_name&& $language_spoken && $experience && $price_per_day && $availability && $email && $phone && $username) {
        $query = "INSERT INTO guides ( state_id, place_name,guide_name, language_spoken, experience, price_per_day, availability, email, phone, username) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('issssdssss',  $state_id, $place_name, $guide_name,$language_spoken, $experience, $price_per_day, $availability, $email, $phone, $username);

        if ($stmt->execute()) {
            header("Location: guide.php?message=Guide added successfully");
            exit();
        } else {
            echo "Error adding guide: " . $conn->error;
        }
    } else {
        echo "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <title>Add Guide</title>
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
    <h2>Add New Guide</h2>
    <form action="" method="POST">

        <label for="state_id">State:</label>
        <select name="state_id" id="state_id" required>
            <option value="">Select State</option>
            <?php while ($state = $states_result->fetch_assoc()): ?>
                <option value="<?php echo $state['state_id']; ?>"><?php echo htmlspecialchars($state['state_name']); ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <label for="place_name">Place Name:</label>
        <select name="place_name" id="place_name" required>
            <option value="">Select Place</option>
            <!-- Options will be populated based on selected state -->
        </select><br><br>

        
        <label for="guide_name">Guide Name:</label>
        <input type="text" name="guide_name" id="guide_name" required><br><br>

        <label for="language_spoken">Language Spoken:</label>
        <input type="text" name="language_spoken" id="language_spoken" required><br><br>

        <label for="experience">Experience (Years):</label>
        <input type="number" name="experience" id="experience" required><br><br>

        <label for="price_per_day">Price per Day:</label>
        <input type="number" step="0.01" name="price_per_day" id="price_per_day" required><br><br>

        <label for="availability">Availability:</label>
        <input type="text" name="availability" id="availability" required><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" required><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" id="phone" required><br><br>

        <label for="username">Username:</label>
        <select name="username" id="username" required>
            <option value="">Select Guide</option>
            <?php while ($guide = $guides_result->fetch_assoc()): ?>
                <option value="<?php echo $guide['username']; ?>"><?php echo htmlspecialchars($guide['username']); ?></option>
            <?php endwhile; ?>
        </select><br><br>

        <button type="submit">Add Guide</button>
    </form>

    <script>
    $(document).ready(function() {
        $('#state_id').change(function() {
            var stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: 'fetch_places.php',      // Check the file path
                    type: 'POST',
                    data: { state_id: stateId },
                    success: function(data) {
                        $('#place_name').html(data);
                    },
                    error: function() {
                        alert('Failed to load places. Please try again.');
                    }
                });
            } else {
                $('#place_name').html('<option value="">Select Place</option>');
            }
        });
    });
</script>

</body>
</html>
