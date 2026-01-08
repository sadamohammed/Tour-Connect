<?php
// Start the session
session_start();

// Include the database connection file
include('includes/db.php');

// Check if the admin is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}else {
    error_log("User  is logged in: " . $_SESSION['username']);
}


// Fetch all users from the database
$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin_dashboard.css">
    <title>Manage Users</title>
    <style>
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent white */
    }
    
    th {
        background-color: rgba(76, 175, 80, 0.9); /* Slightly transparent green */
        color: white;
        padding: 10px;
    }

    td {
        text-align: center;
        padding: 10px;
        background-color: rgba(255, 255, 255, 0.6); /* Semi-transparent white for table rows */
    }
    
    table, th, td {
            border: 1px solid black;
            padding: 10px;
    }
</style>
</head>
<body>
<div class="form-container">
<h2>Manage Users</h2>

<table>
    <thead>
        <tr>
            <th>Username</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>User Type</th>
            <th>Gender</th>
            <th>Country</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['username']); ?></td>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['user_type']); ?></td>
                <td><?php echo htmlspecialchars($row['gender']); ?></td>
                <td><?php echo htmlspecialchars($row['country']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td>
                    <a href="delete_user.php?username=<?php echo $row['username']; ?>" class="action-btn" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<a href="admin_dashboard.php"><button type="button" class="back-btn" >Back to Dashboard</button></a>
</body>
</html>