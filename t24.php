<?php
include('includes/db.php');

if (isset($_POST['state_id'])) {
    // Sanitize and validate state_id
    $state_id = filter_var($_POST['state_id'], FILTER_VALIDATE_INT);

    if ($state_id) {
        // Prepare and execute the query
        $query = "SELECT place_name FROM places WHERE state_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $state_id);
        
        if ($stmt->execute()) {
            $result = $stmt->get_result();
            echo '<option value="">Select Place</option>';
            while ($row = $result->fetch_assoc()) {
                echo '<option value="' . htmlspecialchars($row['place_name']) . '">' . htmlspecialchars($row['place_name']) . '</option>';
            }
        } else {
            echo '<option value="">Error loading places</option>';
        }
        
        $stmt->close();
    } else {
        echo '<option value="">Invalid state ID</option>';
    }
} else {
    echo '<option value="">State ID not set</option>';
}

$conn->close();
?>
