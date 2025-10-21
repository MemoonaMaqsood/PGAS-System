<?php
include "connection.php";

if (isset($_POST['send'])) {
     echo "<pre>Inside function.php and send detected</pre>";
    $name      = $_POST['name'];
    $room      = $_POST['room'];
    $cnic      = $_POST['cnic'];
    $email     = $_POST['email'];
    $check_in  = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $message   = $_POST['message'];
    $method    = $_POST['payment_method'];

    // Validate payment method
    if (!in_array($method, ['JazzCash', 'EasyPaisa'])) {
        die("❌ Invalid payment method selected.");
    }

    // Upload Screenshot
    $proof_filename = '';
    if (!empty($_FILES['payment_proof']['name'])) {
        $target_dir = "../uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $proof_filename = uniqid("pay_") . "_" . basename($_FILES["payment_proof"]["name"]);
        $target_file = $target_dir . $proof_filename;

        $ext = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (!in_array($ext, $allowed)) {
            die("❌ Only JPG, PNG, or GIF allowed.");
        }

        if (!move_uploaded_file($_FILES["payment_proof"]["tmp_name"], $target_file)) {
            die("❌ Upload failed.");
        }
    }

    // Build SQL query
$insert = "INSERT INTO booking 
    (name, room, cnic, email, check_in, check_out, message, time, date, payment_method, payment_status, payment_proof)
    VALUES 
    ('$name', '$room', '$cnic', '$email', '$check_in', '$check_out', '$message', CURTIME(), CURDATE(), '$method', 'Pending', '$proof_filename')";

// DEBUG: Log query to file for testing
file_put_contents("log.txt", "Running SQL:\n" . $insert . "\n\n", FILE_APPEND);

// Execute
$exe = mysqli_query($con, $insert);

// Show errors if any
if (!$exe) {
    file_put_contents("log.txt", "❌ Query Error: " . mysqli_error($con) . "\n\n", FILE_APPEND);
    die("❌ Query failed: " . mysqli_error($con));
} else {
    file_put_contents("log.txt", "✅ Insert Successful!\n\n", FILE_APPEND);
    echo "<script>alert('✅ Booking submitted successfully! Wait for Admin Approvel'); window.location.href='../index.php';</script>";
}

}
?>
