<?php
include 'include/connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);

    $query = "SELECT * FROM `registration` WHERE username='$username' AND password='$password'";
    $exe = mysqli_query($con, $query);

    if (!$exe) {
        echo "Query failed: " . mysqli_error($con);
        exit();
    }

    $data = mysqli_fetch_assoc($exe);

    if ($data) {
        // Login successful
       $_SESSION['user_id'] = $data['id'];  // MAKE SURE it’s 'user_id' not 'myid'

        $_SESSION['username'] = $data['username']; // optional

        header('Location: all_room.php');
        exit();
    } else {
        // Invalid credentials
        echo "<script>alert('Invalid username or password'); window.location.href='page-login.php';</script>";
        exit();
    }
} else {
    echo "Invalid request method.";
    exit();
}




if (isset($_SESSION['redirect_room_id'])) {
    $roomId = $_SESSION['redirect_room_id'];
    unset($_SESSION['redirect_room_id']); // Clear it after use
    header("Location: page.php?id=" . $roomId);
    exit();
} else {
    header("Location: all_rooms.php"); // Default redirect
    exit();
}


