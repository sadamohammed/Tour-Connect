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

// Initialize variables to store guide details
$id_type = $id_number = $gender = $country = $address = $phone = $name = $email = "";
$guide_name = $language_spoken = $experience = $price_per_day = $place_name = $availability = "";

// Fetch guide details from the database
$sql = "SELECT u.*, g.guide_name, g.language_spoken, g.experience, g.price_per_day, g.place_name, g.availability 
        FROM users u 
        JOIN guides g ON u.username = g.username 
        WHERE u.username = ?";
if ($stmt = $conn->prepare($sql)) {
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Assign fetched values to variables
        $id_type = $row['id_type'];
        $id_number = $row['id_number'];
        $gender = $row['gender'];
        $country = $row['country'];
        $address = $row['address'];
        $phone = $row['phone'];
        $email = $row['email'];
        $guide_name = $row['guide_name'];
        $language_spoken = $row['language_spoken'];
        $experience = $row['experience'];
        $price_per_day = $row['price_per_day'];
        $place_name = $row['place_name'];
        $availability = $row['availability'];
    }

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
    <title>View Guide Profile</title>
    <link rel="stylesheet" href="guide_dashboard.css">
    <style>
    .profile-box {
            max-width: 600px;
            margin: 30px auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #f9f9f9;
        }
        .profile-box h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .profile-box p {
            margin: 10px 0;
            font-size: 16px;
            color: #555;
        }
        .profile-box strong {
            color: #333;
        }
        .profile-box button {
            display: block;
            margin: 20px auto 0;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .profile-box button:hover {
            background-color: #45a049;
        }
    </style>

</head>
<body>
<div class="navbar">
    <ul>
        <li><a href="guide_dashboard.php">Dashboard</a></li>
        <li><a href="update_guide_profile.php">Update Profile</a></li>
        <li><a href="change_guide_password.php">Change Password</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>
<div class="profile-box">
<h2>Guide Profile</h2>
<div class="profile-details">
    <p><strong>Username:</strong> <?php echo htmlspecialchars($username); ?></p>
    <p><strong>Guide Name:</strong> <?php echo htmlspecialchars($guide_name); ?></p>
    <p><strong>ID Type:</strong> <?php echo htmlspecialchars($id_type); ?></p>
    <p><strong>ID Number:</strong> <?php echo htmlspecialchars($id_number); ?></p>
    <p><strong>Gender:</strong> <?php echo htmlspecialchars($gender); ?></p>
    <p><strong>Country:</strong> <?php echo htmlspecialchars($country); ?></p>
    <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($address)); ?></p>
    <p><strong>Phone:</strong> <?php echo htmlspecialchars($phone); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Languages Spoken:</strong> <?php echo htmlspecialchars($language_spoken); ?></p>
    <p><strong>Place:</strong> <?php echo htmlspecialchars($place_name); ?></p>
    <p><strong>Experience:</strong> <?php echo htmlspecialchars($experience); ?></p>
    <p><strong>Price per Day:</strong> <?php echo htmlspecialchars($price_per_day); ?></p>
    <p><strong>Availability:</strong> <?php echo htmlspecialchars($availability); ?></p>
</div>
<a href="guide_dashboard.php"><button type="button">Back</button></a>
</div>
</body>
</html>