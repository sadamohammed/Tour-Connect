<?php
include('includes/db.php'); // Connect to the database

if (isset($_GET['state_id'])) {
    $state_id = intval($_GET['state_id']); // Sanitize the input

    // Prepare and execute a query to fetch places associated with the selected state
    $query = "SELECT place_name FROM places WHERE state_id = ?";
    if ($stmt = $conn->prepare($query)) {
        $stmt->bind_param("i", $state_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Generate the options for each place
        $placesOptions = "";
        while ($row = $result->fetch_assoc()) {
            $placesOptions .= "<option value='" . htmlspecialchars($row['place_name']) . "'>" . htmlspecialchars($row['place_name']) . "</option>";
        }
        echo $placesOptions; // Output all the options for the dropdown
        $stmt->close();
    } else {
        echo "<option value=''>Error loading places</option>"; // Error if query fails
    }
} else {
    echo "<option value=''>Invalid State</option>"; // Error if no state_id is provided
}

$conn->close();
?>
