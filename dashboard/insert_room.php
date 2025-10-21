<?php
session_start();
include("../include/connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $room_name     = mysqli_real_escape_string($con, $_POST['room_name'] ?? '');
    $room_price    = mysqli_real_escape_string($con, $_POST['room_price'] ?? '');
    $phone         = mysqli_real_escape_string($con, $_POST['phone'] ?? '');
    $room_address  = mysqli_real_escape_string($con, $_POST['room_address'] ?? '');
    $description   = mysqli_real_escape_string($con, $_POST['description'] ?? '');
    $categories    = mysqli_real_escape_string($con, $_POST['catagories'] ?? '');
    $area          = mysqli_real_escape_string($con, $_POST['area'] ?? '');
    $bed           = mysqli_real_escape_string($con, $_POST['bed'] ?? '');
    $bath          = mysqli_real_escape_string($con, $_POST['bath'] ?? '');
    $room_status   = mysqli_real_escape_string($con, $_POST['room_status'] ?? '');

    // Handle checkbox (as single or array)
    if (!empty($_POST['facilities'])) {
        if (is_array($_POST['facilities'])) {
            $facilities = implode(', ', array_map(function($val) use ($con) {
                return mysqli_real_escape_string($con, $val);
            }, $_POST['facilities']));
        } else {
            $facilities = mysqli_real_escape_string($con, $_POST['facilities']);
        }
    } else {
        $facilities = '';
    }

    // Image upload
    $image = $_FILES['image']['name'] ?? '';
    $temp_image = $_FILES['image']['tmp_name'] ?? '';
    $target_dir = "../uploads/";

    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    $image_path = $target_dir . basename($image);

    if (!empty($image) && move_uploaded_file($temp_image, $image_path)) {
        $sql = "INSERT INTO add_room (
                    room_name, room_price, telephone, room_adress, room_description,
                    room_catagories, room_aera, min_bed, min_bath, facilities, image, room_status
                ) VALUES (
                    '$room_name', '$room_price', '$phone', '$room_address', '$description',
                    '$categories', '$area', '$bed', '$bath', '$facilities', '$image', '$room_status'
                )";

        if (mysqli_query($con, $sql)) {
            echo "<script>
    alert('Room added successfully!');
    if (window.parent && window.parent.$) {
        window.parent.$('#main-content').load('dashboard_home.php?ajax=1');
    } else {
        window.location.href = 'dashboard.php';
    }
</script>";
exit;

        } else {
            echo "<script>
                alert('Database error: " . mysqli_real_escape_string($con, mysqli_error($con)) . "');
                window.history.back();
            </script>";
            exit;
        }
    } else {
        echo "<script>
            alert('Image upload failed.');
            window.history.back();
        </script>";
        exit;
    }
} else {
    echo "<script>
        alert('Invalid request.');
        window.history.back();
    </script>";
    exit;
}
?>
