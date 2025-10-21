<?php
include "include/connection.php"; // DB connection

$term = isset($_GET['term']) ? $_GET['term'] : '';

$suggestions = [];

// Search in Rooms Table
$query = $conn->prepare("SELECT room_title FROM rooms WHERE room_title LIKE ?");
$searchTerm = "%" . $term . "%";
$query->bind_param("s", $searchTerm);
$query->execute();
$result = $query->get_result();

while ($row = $result->fetch_assoc()) {
    $suggestions[] = $row['room_title'];
}

echo json_encode($suggestions);
?>
