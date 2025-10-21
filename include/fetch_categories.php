<?php
// error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include "connection.php"; // Aapki database connection file

header('Content-Type: application/json'); // Response content type JSON set karein

$search_term = '';
if (isset($_GET['term'])) {
    // Get search term and sanitize it
    $search_term = trim($_GET['term']);
}

$data = []; // Array to store results

if (!empty($search_term)) {
    // Use Prepared Statements to prevent SQL Injection
    // Search `room_name` or any other relevant column in `add_room` table
    // Adjust table and column names as per your database schema
    $stmt = mysqli_prepare($con, "SELECT DISTINCT room_name FROM add_room WHERE room_name LIKE ? LIMIT 10"); // DISTINCT for unique room names, LIMIT for performance

    if ($stmt) {
        $param = "%" . $search_term . "%"; // Add wildcards for partial matching
        mysqli_stmt_bind_param($stmt, "s", $param); // 's' for string parameter
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        while ($row = mysqli_fetch_assoc($result)) {
            // Format the data for jQuery UI Autocomplete: { label: "text to display", value: "value to insert" }
            $data[] = ['label' => $row['room_name'], 'value' => $row['room_name']];
        }

        mysqli_stmt_close($stmt);
    } else {
        // Log error if statement preparation fails
        error_log("Error preparing statement in fetch_categories.php: " . mysqli_error($con));
    }
}

// Return the results as JSON
echo json_encode($data);

// Close database connection
mysqli_close($con);
?>