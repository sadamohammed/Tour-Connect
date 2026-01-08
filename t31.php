<?php
session_start();
include('includes/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $type = $_POST['type'] ?? '';
    $name = $_POST['name'] ?? '';

    // Check if passwords match
    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Check if username or email already exists
    $check_user = $conn->prepare("SELECT username FROM users WHERE username=? OR email=?");

    if (!$check_user) {
        die("Error preparing statement: " . $conn->error);
    }

    $check_user->bind_param("ss", $username, $email);
    $check_user->execute();
    $check_user->store_result();

    if ($check_user->num_rows > 0) {
        die("Username or email already exists.");
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert the new user into the database
    $stmt = $conn->prepare("INSERT INTO users (username, password, name, email, user_type) VALUES (?, ?, ?, ?, ?)");

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    // Bind the five parameters to the placeholders in the SQL statement
    $stmt->bind_param("sssss", $username, $hashed_password, $name, $email, $type);

    if ($stmt->execute()) {
        $_SESSION['username'] = $stmt->insert_id;
        $_SESSION['user_type'] = $type;

        // If the user is a guide, collect additional guide information
        if ($type === 'guide') {
            // Get additional guide information from the POST request
            $guide_name = $_POST['guide_name'] ?? '';
            $language_spoken = $_POST['language_spoken'] ?? '';
            $experience = $_POST['experience'] ?? '';
            $price_per_day = $_POST['price_per_day'] ?? '';
            $place_name = $_POST['place_name'] ?? '';
            $availability = $_POST['availability'] ?? '';

            // Insert the new guide into the guides table
            $insert_guide_sql = "INSERT INTO guides (username, guide_name, language_spoken, experience, price_per_day, place_name, availability) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $guide_stmt = $conn->prepare($insert_guide_sql);

            if (!$guide_stmt) {
                die("Error preparing statement for guides table: " . $conn->error);
            }

            // Bind the parameters for the guides table
            $guide_stmt->bind_param("issssss", $_SESSION['username'], $guide_name, $language_spoken, $experience, $price_per_day, $place_name, $availability);

            if (!$guide_stmt->execute()) {
                echo "Error inserting into guides table: " . $guide_stmt->error;
            }

            $guide_stmt->close();
        }

        // Redirect to login page
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <form action="" method="POST">
 <h1>Sign Up</h1>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>
<label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required><br>

        <label for="type">Account Type:</label>
        <select id="type" name="type" required>
            <option value="User">User</option>
            <option value="Guide">Guide</option> 
        </select><br>
        </div>
    
        <input type="submit" value="Sign Up"><br>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
    
    
</body>
</html>
