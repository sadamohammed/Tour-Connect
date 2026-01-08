<?php
// Start the session to access session variables
session_start();

// Include the database connection file
include('includes/db.php');

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}else {
    error_log("User  is logged in: " . $_SESSION['username']);
}

// Retrieve the logged-in user's username from the session
$username = $_SESSION['username'];

// Prepare the SQL query to fetch user details
$sql = "SELECT * FROM users WHERE username = ?";
if ($stmt = $conn->prepare($sql)) {
    // Bind the username to the query
    $stmt->bind_param("s", $username);

    // Execute the query
    $stmt->execute();

    // Get the result
    $result = $stmt->get_result();

    // Fetch the user's details
    if ($row = $result->fetch_assoc()) {
        $id_type = $row['id_type'];
        $id_number = $row['id_number'];
        $name = $row['name'];
        $gender = $row['gender'];
        $country = $row['country'];
        $address = $row['address'];
        $phone = $row['phone'];
        $email = $row['email'];
    } else {
        echo "Error fetching user details.";
    }

    // Close the statement
    $stmt->close();
} else {
    echo "Error preparing statement: " . $conn->error;
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Profile</title>
    <link rel="stylesheet" href="dashboard.css">
    <style>
        .form-container {
            background-color: #ffffff;
            border-radius: 8px;
            padding: 20px;
            margin: 50px auto;
            max-width: 600px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            text-align: left;
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
            color: #333;
        }
        td {
            color: #555;
        }
        </style>
</head>
<body>

<div class="navbar">
    <ul>
        <li><a href="user_dashboard.php">Dashboard</a></li>
        <li><a href="update_user_profile.php">Update Profile</a></li>
        <li><a href="delete_user_profile.php">Delete Profile</a></li>
<li><a href="change_user_password.php">Change Password</a></li>

        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="form-container">
    <h2>Your Profile</h2>
    <table>
        <tr>
            <th>Username:</th>
            <td><?php echo htmlspecialchars($username); ?></td>
        </tr>
        <tr>
            <th>ID Type:</th>
            <td><?php echo htmlspecialchars($id_type); ?></td>
        </tr>
        <tr>
            <th>ID Number:</th>
            <td><?php echo htmlspecialchars($id_number); ?></td>
        </tr>
        <tr>
            <th>Name:</th>
            <td><?php echo htmlspecialchars($name); ?></td>
        </tr>
        <tr>
            <th>Gender:</th>
            <td><?php echo htmlspecialchars($gender); ?></td>
        </tr>
        <tr>
            <th>Country:</th>
            <td><?php echo htmlspecialchars($country); ?></td>
        </tr>
        <tr>
            <th>Address:</th>
            <td><?php echo htmlspecialchars($address); ?></td>
        </tr>
        <tr>
            <th>Phone:</th>
            <td><?php echo htmlspecialchars($phone); ?></td>
        </tr>
        <tr>
            <th>Email:</th>
            <td><?php echo htmlspecialchars($email); ?></td>
        </tr>
    </table>
</div>

</body>
</html>
