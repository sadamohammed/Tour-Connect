<?php 
session_start();
include('includes/db.php');

$error = ''; // Initialize an error variable

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $type = $_POST['type'] ?? '';

    // Prepare and execute the SQL statement
    $sql = "SELECT * FROM users WHERE username = ? AND user_type = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Error preparing statement: " . $conn->error);
    }

    $stmt->bind_param("ss", $username, $type);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            // Store user details in session variables
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_type'] = $row['user_type'];

            // Redirect based on user type
            if ($row['user_type'] == 'user') {
                header("Location: user_dashboard.php");
            } elseif ($row['user_type'] == 'admin') {
                header("Location: admin_dashboard.php");
            } elseif ($row['user_type'] == 'guide') {
                header("Location: guide_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "Invalid username or type";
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
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="login.php" method="post">
        <h1>Login</h1>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <label for="type">Login As:</label>
        <select id="type" name="type" required>
            <option value="user">User</option>
            <option value="guide">Guide</option>
            <option value="admin">Admin</option>
        </select>
        <!-- Display error message -->
        <?php if ($error): ?>
        <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>
        <input type="submit" value="Login">
        <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
    </form>
</body>
</html>
