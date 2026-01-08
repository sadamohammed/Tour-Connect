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

// Get the logged-in user's username from the session
$username = $_SESSION['username'];

// Initialize variables to store user details
$id_type = $id_number = $name = $gender = $country = $address = $phone = $email = "";

// Fetch user details from the database
$sql = "SELECT * FROM users WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Assign fetched values to variables
        $id_type = $row['id_type'];
        $id_number = $row['id_number'];
        $name = $row['name'];
        $gender = $row['gender'];
        $country = $row['country'];
        $address = $row['address'];
        $phone = $row['phone'];
        $email = $row['email'];
    }

    $stmt->close();
} else {
    echo "Error preparing statement: " . $conn->error;
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and update the form inputs
    $id_type = $_POST['id_type'] ?? '';
    $id_number = $_POST['id_number'] ?? '';
    $name = $_POST['name'] ?? '';
    $gender = $_POST['gender'] ?? ''; // Use isset to check if 'gender' is set
    $country = $_POST['country'] ?? '';
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $email = $_POST['email'] ?? '';

    // Prepare an update statement
    $update_sql = "UPDATE users SET id_type=?, id_number=?, name=?, gender=?, country=?, address=?, phone=?, email=? WHERE username=?";
    if ($update_stmt = $conn->prepare($update_sql)) {
        $update_stmt->bind_param("sssssssss", $id_type, $id_number, $name, $gender, $country, $address, $phone, $email, $username);
        
        if ($update_stmt->execute()) {
            echo "Profile updated successfully!";
        } else {
            echo "Error updating profile: " . $conn->error;
        }

        $update_stmt->close();
    } else {
        echo "Error preparing update statement: " . $conn->error;
    }

    // Close the connection
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile</title>
    <link rel="stylesheet" href="guide_dashboard.css">
    <link rel="stylesheet" href="dashboard_profile.css">
</head>
<body>
<div class="navbar">
    <ul>
        <li><a href="guide_dashboard.php">Dashboard</a></li>
        <li><a href="view_guide_profile.php">View Guide</a></li>
        <li><a href="update_guide_details.php">Guide Details</a></li>
        <li><a href="change_guide_password.php">Change Password</a></li>

        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
<div class='form-container'><br>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="POST">
    <h2>Update Your Profile</h2>
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?php echo htmlspecialchars($username); ?>" disabled><br><br>

        <label for="id_type">ID Type:</label>
        <select name="id_type" id="id_type">
            <option value="Passport" <?php if($id_type == "Passport") echo "selected"; ?>>Passport</option>
            <option value="Driving License" <?php if($id_type == "Driving License") echo "selected"; ?>>Driving License</option>
            <option value="Aadhaar Card" <?php if($id_type == "Aadhaar Card") echo "selected"; ?>>Aadhaar Card</option>
            <option value="PAN Card" <?php if($id_type == "PAN Card") echo "selected"; ?>>PAN Card</option>
        </select><br><br>

        <label for="id_number">ID Number:</label>
        <input type="text" name="id_number" id="id_number" value="<?php echo htmlspecialchars($id_number); ?>"><br><br>

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>"><br><br>

        <label for="gender">Gender:</label>
        <input type="radio" name="gender" value="Male" <?php if($gender == "Male") echo "checked"; ?>> Male
        <input type="radio" name="gender" value="Female" <?php if($gender == "Female") echo "checked"; ?>> Female
        <input type="radio" name="gender" value="Others" <?php if($gender == "Others") echo "checked"; ?>> Others<br><br>

        <label for="country">Country:</label>
        <input type="text" name="country" id="country" value="<?php echo htmlspecialchars($country); ?>"><br><br>

        <label for="address">Address:</label>
        <textarea name="address" id="address" rows="2" cols="30"><?php echo htmlspecialchars($address); ?></textarea><br><br>

        <label for="phone">Phone:</label>
        <input type="text" name="phone" id="phone" value="<?php echo htmlspecialchars($phone); ?>"><br><br>

        <label for="email">Email:</label>
        <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>"><br><br>

        <input type="submit" value="Update" style="background-color: #4CAF50; color: white; border: none; border-radius: 5px; padding: 10px 20px; cursor: pointer;">
        <a href="guide_dashboard.php"><button type="button">Back</button></a>
    </form>
</div>
</body>
</html>