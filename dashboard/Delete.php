<?php
include "../include/connection.php"; // ✅ only DB needed here (no header.php!)
session_start();

$id = $_GET['id'] ?? null;

if ($id) {
    // Soft delete - update status
    $trash = "UPDATE `booking` SET status='0' WHERE id='$id'";
    $exe = mysqli_query($con, $trash);

    if ($exe) {
        // ✅ Redirect before any output
        header("Location: dashboard.php");
        exit;
    } else {
        // ✅ Error before output
        echo "Query Error: " . mysqli_error($con);
    }
}
?>
