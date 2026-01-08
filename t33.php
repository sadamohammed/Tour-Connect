<?php
// Start the session
session_start();

// Include the database connection file
include('includes/db.php');

// Get the place_id from the URL
if (isset($_GET['place_name'])) {
    $place_name = $_GET['place_name'];  // Sanitize input

    // Fetch tour guides for the specific place
    $sql = "SELECT guide_name, language_spoken, experience, price_per_day, email, phone 
            FROM guides 
            WHERE place_name = ?";

    if ($stmt = $conn->prepare($sql)) {
        $stmt->bind_param("s", $place_name);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        echo "SQL Error: " . $conn->error;
        exit();
    }
} else {
    echo "No place selected.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Tour Guides</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }
        .guide {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin: 10px;
            padding: 15px;
            width: 300px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .guide h3 {
            margin-top: 10px;
            font-size: 18px;
        }
        .guide p {
            font-size: 14px;
            color: #555;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">Available Tour Guides</h2>

    <div class="container">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="guide">
                    <h3><?php echo htmlspecialchars($row['guide_name']); ?></h3>
                    <p>Language: <?php echo htmlspecialchars($row['language_spoken']); ?></p>
                    <p>Experience: <?php echo htmlspecialchars($row['experience']); ?> years</p>
                    <p>Price per Day: ₹<?php echo htmlspecialchars($row['price_per_day']); ?></p>
                    <p>Email: <?php echo htmlspecialchars($row['email']); ?></p>
                    <p>Phone: <?php echo htmlspecialchars($row['phone']); ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No tour guides found for this place.</p>
        <?php endif; ?>
    </div>

    
</body>
</html>

<?php
// Close the database connection
$conn->close();
?>
