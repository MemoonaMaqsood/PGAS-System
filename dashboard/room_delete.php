<?php
session_start();
include("../include/connection.php");



// Get Room ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid request: Missing room ID.";
    exit;
}

$id = $_GET['id'];

// Soft delete (set status = 0)
$delete_query = "UPDATE add_room SET status='0' WHERE id='$id'";
$result = mysqli_query($con, $delete_query);

// Check if request came from dashboard.php (AJAX loader)
$is_ajax = isset($_GET['ajax']) && $_GET['ajax'] === '1';

if ($result) {
    if ($is_ajax) {
        // Just return success message without redirect
        echo "success";
    } else {
        // Redirect if not from AJAX/dashboard loader
        echo "<script>alert('Room deleted successfully.'); window.history.back();</script>";
    }
} else {
    echo "Error: " . mysqli_error($con);
}
?>
