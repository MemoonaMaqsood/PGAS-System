<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();
session_start();
include("../include/connection.php");

function jsonResponse($status, $message, $data = [], $http_code = 200) {
    ob_clean();
    @header_remove();
    header('Content-Type: application/json');
    http_response_code($http_code);
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}

$booking_id = $_GET['id'] ?? $_POST['id'] ?? null;
$booking_id = is_numeric($booking_id) ? (int)$booking_id : null;

if (!$booking_id) {
    ($_SERVER['REQUEST_METHOD'] === 'POST')
        ? jsonResponse('error', 'Invalid booking ID.', [], 400)
        : die("Invalid booking ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = ['name', 'room', 'cnic', 'email', 'check_in', 'check_out'];
    foreach ($fields as $field) {
        if (empty($_POST[$field])) {
            jsonResponse('error', ucfirst($field) . ' is required.', [], 400);
        }
    }

    $data_to_update = [
        'name' => mysqli_real_escape_string($con, $_POST['name']),
        'room' => mysqli_real_escape_string($con, $_POST['room']),
        'cnic' => mysqli_real_escape_string($con, $_POST['cnic']),
        'email' => mysqli_real_escape_string($con, $_POST['email']),
        'Check_in' => mysqli_real_escape_string($con, $_POST['check_in']),
        'Check_out' => mysqli_real_escape_string($con, $_POST['check_out']),
        'message' => mysqli_real_escape_string($con, $_POST['message'] ?? ''),
        'payment_status' => mysqli_real_escape_string($con, $_POST['payment_status'] ?? 'Pending')
    ];

    if (!empty($_FILES['payment_proof']['name'])) {
        $upload_dir = "../uploads/";
        $file_name = time() . '_' . basename($_FILES['payment_proof']['name']);
        $target_path = $upload_dir . $file_name;

        if (move_uploaded_file($_FILES['payment_proof']['tmp_name'], $target_path)) {
            $data_to_update['payment_proof'] = $file_name;
        } else {
            jsonResponse('error', 'Failed to upload image.', [], 500);
        }
    }

    $update_parts = [];
    foreach ($data_to_update as $key => $value) {
        $update_parts[] = "`$key` = '$value'";
    }

    $sql = "UPDATE booking SET " . implode(", ", $update_parts) . " WHERE id = $booking_id";
    if (mysqli_query($con, $sql)) {
        jsonResponse('success', 'Booking updated successfully!', ['id' => $booking_id]);
    } else {
        jsonResponse('error', 'Database error: ' . mysqli_error($con), [], 500);
    }
}

$result = mysqli_query($con, "SELECT * FROM booking WHERE id = $booking_id");
$row = mysqli_fetch_assoc($result);
if (!$row) die("Booking not found.");
ob_end_clean();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding: 20px; }
        .container {
            background: #fff; padding: 25px;
            border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 600px; margin: auto;
        }
        .required::after { content: "*"; color: red; margin-left: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h4>Edit Booking (ID: <?= htmlspecialchars($booking_id) ?>)</h4>
        <form id="editBookingForm" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $row['id'] ?>">

            <div class="mb-3">
                <label class="form-label required">Name</label>
                <input type="text" class="form-control" name="name" required value="<?= $row['name'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label required">Room</label>
                <input type="text" class="form-control" name="room" required value="<?= $row['room'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label required">CNIC</label>
                <input type="text" class="form-control" name="cnic" required value="<?= $row['cnic'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label required">Email</label>
                <input type="email" class="form-control" name="email" required value="<?= $row['email'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label required">Check-in</label>
                <input type="date" class="form-control" name="check_in" required value="<?= $row['check_in'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label required">Check-out</label>
                <input type="date" class="form-control" name="check_out" required value="<?= $row['check_out'] ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Message</label>
                <textarea name="message" class="form-control"><?= $row['message'] ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Status</label>
                <select name="payment_status" class="form-select">
                    <option value="Pending" <?= $row['payment_status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="Confirmed" <?= $row['payment_status'] == 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Payment Proof</label><br>
                <?php if (!empty($row['payment_proof'])): ?>
                    <a href="../uploads/<?= $row['payment_proof'] ?>" target="_blank">
                        <img src="../uploads/<?= $row['payment_proof'] ?>" width="100">
                    </a><br>
                <?php endif; ?>
                <input type="file" class="form-control mt-2" name="payment_proof">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-primary">Update Booking</button>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(function () {
        $('#editBookingForm').on('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(this);
            const bookingId = $('input[name="id"]').val();
            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).text('Updating...');

            $.ajax({
                url: 'dataedit.php?id=' + bookingId,
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json'
            })
            .done(res => {
                alert(res.message);
                if (res.status === 'success') {
                    $(".load-page[data-page='data.php']").click();
                }
            })
            .fail(xhr => {
                alert('Error: ' + (xhr.responseJSON?.message || 'Unknown Error'));
            })
            .always(() => {
                btn.prop('disabled', false).text('Update Booking');
            });
        });
    });
    </script>
</body>
</html>
