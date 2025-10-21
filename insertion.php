<?php
include "include/connection.php";
session_start(); // START session

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $cpass    = $_POST['Confirm_pass'];

    // (1) Confirm password check
    if ($password !== $cpass) {
        echo "Passwords do not match.";
        exit;
    }

    // (2) Optional: Check if user already exists
    $check = mysqli_query($con, "SELECT * FROM registration WHERE email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "Email already registered.";
        exit;
    }

    // (3) Insert into database
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO registration (username, email, password) VALUES ('$username', '$email', '$hashedPassword')";
    $run = mysqli_query($con, $query);

    if ($run) {
        // (4) Get last inserted user ID
        $user_id = mysqli_insert_id($con);

        // ✅ SET session after successful registration
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;

        // (5) Redirect to homepage
        header("Location: index.php");
        exit;
    } else {
        echo "Registration failed. Try again.";
    }
}
?>
