<?php
session_start();
include('includes/db.php'); 

// Database connection
$host = "localhost";
$dbname = "tourconnect";
$username = "root";
$password = "";
$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    die("User not logged in. Please log in to submit feedback.");
}

$username = $_SESSION['username'];
$successMessage = ""; // Initialize success message

// Fetch all states
$statesQuery = "SELECT state_id, state_name FROM states";
$statesResult = $conn->query($statesQuery);

// Handle AJAX requests to fetch places and guides
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'fetchPlaces') {
        $state_id = $_POST['state_id'];
        $placesQuery = "SELECT place_name FROM places WHERE state_id = ?";
        $stmt = $conn->prepare($placesQuery);
        $stmt->bind_param("i", $state_id);
        $stmt->execute();
        $placesResult = $stmt->get_result();
        $places = [];
        while ($row = $placesResult->fetch_assoc()) {
            $places[] = $row;
        }
        echo json_encode($places);
        exit;
    }
    if ($_POST['action'] === 'fetchGuides') {
        $place_name = $_POST['place_name']; // Expecting place_name from the AJAX request
        $guidesQuery = "SELECT guide_id, guide_name FROM guides WHERE place_name = ?";
        $stmt = $conn->prepare($guidesQuery);
        $stmt->bind_param("s", $place_name); // Bind the place_name as a string
        $stmt->execute();
        $guidesResult = $stmt->get_result();
        
        $guides = [];
        while ($row = $guidesResult->fetch_assoc()) {
            $guides[] = $row;
        }
        
        echo json_encode($guides);
        exit;
    }

}

// Handle feedback form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitFeedback'])) {
    $state_id = $_POST['state'];
    $place_name = $_POST['place'];
    $guide_id = $_POST['guide'];
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];
 
    
    // Prepare and execute the statement
    $stmt = $conn->prepare("INSERT INTO feedback (username, state_id, place_name, guide_id, rating, comment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisiss", $username, $state_id, $place_name, $guide_id, $rating, $comment);

    if ($stmt->execute()) {
        echo "Feedback submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Styling for the feedback form container */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .feedback-form {
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .message {
            font-size: 14px;
            color: green;
            text-align: center;
            margin-bottom: 10px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-top: 15px;
            margin-bottom: 5px;
        }
        select, textarea, input[type="text"], button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        /* Rating stars */
        .rate {
            float: left;
            height: 46px;
            padding: 0 10px;
        }
        .rate:not(:checked) > input {
            position: absolute;
            top: -9999px;
        }
        .rate:not(:checked) > label {
            float: right;
            width: 1em;
            overflow: hidden;
            white-space: nowrap;
            cursor: pointer;
            font-size: 30px;
            color: #ccc;
        }
        .rate:not(:checked) > label:before {
            content: '★ ';
        }
        .rate > input:checked ~ label {
            color: #ffc700;
        }
        .rate:not(:checked) > label:hover,
        .rate:not(:checked) > label:hover ~ label {
            color: #deb217;
        }
        button {
            background-color: #28a745;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            border: none;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="feedback-form">
    <h2>Submit Feedback</h2>

    <!-- Display success message if set -->
    <?php if ($successMessage): ?>
        <div class="message"><?= $successMessage ?></div>
    <?php endif; ?>

    <form id="feedbackForm" method="POST" action="feedback.php">
        <label for="state">Select State:</label>
        <select id="state" name="state" required>
            <option value="">-- Select a State --</option>
            <?php while ($state = $statesResult->fetch_assoc()): ?>
                <option value="<?= $state['state_id'] ?>"><?= $state['state_name'] ?></option>
            <?php endwhile; ?>
        </select>

        <label for="place">Select Famous Place:</label>
        <select id="place" name="place" required>
            <option value="">-- Select a Place --</option>
        </select>

        <label for="guide">Select Guide:</label>
        <select id="guide" name="guide" required>
            <option value="">-- Select a Guide --</option>
        </select>

        <label for="rating">Rating:</label>
        <div class="rate">
            <input type="radio" id="star5" name="rating" value="5" required />
            <label for="star5" title="5 stars">5 stars</label>
            <input type="radio" id="star4" name="rating" value="4" />
            <label for="star4" title="4 stars">4 stars</label>
            <input type="radio" id="star3" name="rating" value="3" />
            <label for="star3" title="3 stars">3 stars</label>
            <input type="radio" id="star2" name="rating" value="2" />
            <label for="star2" title="2 stars">2 stars</label>
            <input type="radio" id="star1" name="rating" value="1" />
            <label for="star1" title="1 star">1 star</label>
        </div>
        <div style="clear: both;"></div>

        <label for="comment">Comment:</label>
        <textarea id="comment" name="comment" rows="4" placeholder="Enter your comment" required></textarea>

        <button type="submit" name="submitFeedback">Submit Feedback</button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Fetch places based on selected state
$('#state').change(function() {
    var state_id = $(this).val();
    $('#place').html('<option value="">-- Select a Place --</option>');
    $('#guide').html('<option value="">-- Select a Guide --</option>');
    if (state_id) {
        $.post('feedback.php', { action: 'fetchPlaces', state_id: state_id }, function(data) {
            var places = JSON.parse(data);
            $.each(places, function(index, place) {
                $('#place').append('<option value="' + place.place_name+ '">' + place.place_name + '</option>');
            });
        });
    }
});

// Fetch guides based on selected place
$('#place').change(function() {
    var place_name = $(this).find('option:selected').text(); // Get the selected place name
    $('#guide').html('<option value="">-- Select a Guide --</option>');
    if (place_name) {
        $.post('feedback.php', { action: 'fetchGuides', place_name: place_name }, function(data) {
            console.log("Guides Response: ", data); // Log the response
            var guides = JSON.parse(data);
            if (guides.length > 0) {
                $.each(guides, function(index, guide) {
                    $('#guide').append('<option value="' + guide.guide_id + '">' + guide.guide_name + '</option>');
                });
            } else {
                $('#guide').append('<option value="">No guides available</option>');
            }
        });
    }
});
</script>

</body>
</html>