<?php
// Enable strict error reporting and output buffering (useful for debugging, remove/modify for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);
ob_start();

session_start();
include("../include/connection.php"); // Ensure this path is correct

// Function to send consistent JSON responses
function jsonResponse($status, $message, $data = [], $http_code = 200) {
    // Prevent PHP from sending the standard HTML header for errors
    @header_remove(); 
    header('Content-Type: application/json');
    http_response_code($http_code);
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Check for valid ID in GET or POST
$room_id = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $room_id = (int)$_GET['id'];
} else if (isset($_POST['room_id']) && is_numeric($_POST['room_id'])) { // Assuming 'room_id' will be sent via POST for update
    $room_id = (int)$_POST['room_id'];
}

if ($room_id === null) {
    // If no ID is provided via GET or POST, it's an invalid initial request or update
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        jsonResponse('error', 'Room ID is missing or invalid for update.', [], 400);
    } else {
        // For initial page load, just die with a simple message
        die("Invalid request: Room ID missing.");
    }
}


// --- Handle AJAX POST request for updating the room ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // No need for isset($_POST['update']) anymore, we just check for POST method

    // Validate and sanitize inputs
    $required = ['room_name', 'room_price'];
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            jsonResponse('error', "Field '" . str_replace('_', ' ', $field) . "' is required.", [], 400); // User-friendly field name
        }
    }

    // Prepare data - use ternary operator for null coalescing
    $data_to_update = [
        'room_name' => mysqli_real_escape_string($con, $_POST['room_name'] ?? ''),
        'room_price' => mysqli_real_escape_string($con, $_POST['room_price'] ?? ''),
        'telephone' => mysqli_real_escape_string($con, $_POST['phone'] ?? ''), // Corrected: Your DB column is 'telephone'
        'room_adress' => mysqli_real_escape_string($con, $_POST['room_address'] ?? ''), // Corrected: Your DB column is 'room_adress'
        'room_description' => mysqli_real_escape_string($con, $_POST['description'] ?? ''), // Corrected: Your DB column is 'room_description'
        'room_catagories' => mysqli_real_escape_string($con, $_POST['catagories'] ?? ''), // Corrected: Your DB column is 'room_catagories'
        'room_aera' => mysqli_real_escape_string($con, $_POST['area'] ?? ''), // Corrected: Your DB column is 'room_aera'
        'min_bed' => (int)($_POST['bed'] ?? 0), // Corrected: Your DB column is 'min_bed'
        'min_bath' => (int)($_POST['bath'] ?? 0), // Corrected: Your DB column is 'min_bath'
        'room_status' => mysqli_real_escape_string($con, $_POST['room_status'] ?? '')
    ];
// Handle file upload
    $image_updated = false;
    $new_image_name = null; // Initialize to null

    // Check if a new file has been uploaded and there are no errors
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $target_dir = "../room images/"; // IMPORTANT: Make sure this path is correct relative to edit_room.php

        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            if (!mkdir($target_dir, 0777, true)) { // Use true for recursive creation
                jsonResponse('error', 'Failed to create upload directory. Check server permissions.', [], 500);
            }
        }
        
        $file_ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (!in_array($file_ext, $allowed_types)) {
            jsonResponse('error', 'Only JPG, JPEG, PNG & GIF files are allowed for image upload.', [], 400);
        }

        // Generate a unique file name to prevent conflicts
        $new_image_name = uniqid('room_') . '.' . $file_ext;
        $target_file = $target_dir . $new_image_name;
        
        // Attempt to move the uploaded file
        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            // New image successfully uploaded. Now update the database.
            $data_to_update['image'] = $new_image_name; // This sets the 'image' field for update
            $image_updated = true;

            // Optional: Delete the old image from the server
            // Fetch the existing image path from the database BEFORE the update
            $old_image_name = '';
            $current_image_query = mysqli_query($con, "SELECT image FROM add_room WHERE id = $room_id");
            if ($current_image_query && mysqli_num_rows($current_image_query) > 0) {
                $old_image_row = mysqli_fetch_assoc($current_image_query);
                $old_image_name = $old_image_row['image']; // Get the old image name
            }

            if (!empty($old_image_name) && $old_image_name !== $new_image_name) { // Ensure it's not the same file or empty
                $old_image_path = $target_dir . $old_image_name;
                // Double-check if the old file exists and is a file before attempting to delete
                if (file_exists($old_image_path) && is_file($old_image_path)) {
                    if (unlink($old_image_path)) {
                        // Successfully deleted old image
                    } else {
                        // Log or handle error if old image couldn't be deleted (but don't fail the main update)
                        error_log("Failed to delete old image: " . $old_image_path);
                    }
                }
            }
        } else {
            // Failed to move the uploaded file (e.g., permissions, disk space)
            jsonResponse('error', 'Failed to save uploaded image. Check server permissions or disk space.', [], 500);
        }
    } 
    // ELSE: If no new image was uploaded (i.e., user didn't select a file or there was an upload error),
    // we don't modify $data_to_update['image'], so the existing image path in the DB remains.
    // This is correct behavior if the image field is optional for updates.
    // Build SQL update statement
    $updates = [];
    foreach ($data_to_update as $field => $value) {
        $updates[] = "`$field` = '$value'"; // Use backticks for column names to avoid issues with reserved words
    }

    if (empty($updates)) {
        jsonResponse('error', 'No data provided for update.', [], 400);
    }

    $sql = "UPDATE `add_room` SET " . implode(", ", $updates) . " WHERE `id` = $room_id";
    
    if (mysqli_query($con, $sql)) {
        if (mysqli_affected_rows($con) > 0 || $image_updated) { // Check if rows were affected or image was updated
            jsonResponse('success', 'Room updated successfully!', ['id' => $room_id]);
        } else {
            jsonResponse('success', 'No changes detected or update not needed.', ['id' => $room_id]);
        }
    } else {
        jsonResponse('error', 'Database error: ' . mysqli_error($con), [], 500);
    }
}

// --- Handle GET request (display form with room data) ---
// This part will only execute if it's not a POST request (i.e., when the page is first loaded)
$result = mysqli_query($con, "SELECT * FROM add_room WHERE id = $room_id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Room with ID $room_id not found."); // Simple message for direct access
}

// Clear output buffer before HTML to prevent issues
ob_end_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding: 20px; }
        .wizard-container {
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }
        .current-image {
            max-width: 200px;
            height: auto;
            margin-top: 10px;
            border: 1px solid #ddd;
            padding: 5px;
        }
        .required-field::after {
            content: " *";
            color: red;
        }
    </style>
</head>
<body>
    <div class="wizard-container">
        <h4 class="mb-4">Edit Room</h4>
        <form id="editRoomForm" method="post" enctype="multipart/form-data">
            <input type="hidden" name="room_id" value="<?= htmlspecialchars($row['id']) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label required-field" for="room_name">Room Name</label>
                    <input name="room_name" id="room_name" type="text" class="form-control" 
                           value="<?= htmlspecialchars($row['room_name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label required-field" for="room_price">Room Price</label>
                    <input name="room_price" id="room_price" type="text" class="form-control" 
                           value="<?= htmlspecialchars($row['room_price']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">Telephone</label>
                    <input name="phone" id="phone" class="form-control" 
                           value="<?= htmlspecialchars($row['telephone'] ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="room_address">Room Address</label>
                    <input name="room_address" id="room_address" type="text" class="form-control" 
                           value="<?= htmlspecialchars($row['room_adress'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label" for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" rows="3"><?= 
                        htmlspecialchars($row['room_description'] ?? '') ?></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="catagories">Categories</label>
                    <select name="catagories" id="catagories" class="form-select">
                        <?php foreach (["Normal Room", "Executive Room", "Furnished Room", "Modern Room", "Shared Room", "Standard Room"] as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" 
                                <?= ($row['room_catagories'] ?? '') == $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="area">Area</label>
                    <select name="area" id="area" class="form-select">
                        <?php foreach (["1st floor", "2nd floor", "3rd floor", "Ground floor", "Basement"] as $area): // Added more options for area ?>
                            <option value="<?= htmlspecialchars($area) ?>" 
                                <?= ($row['room_aera'] ?? '') == $area ? 'selected' : '' ?>>
                                <?= htmlspecialchars($area) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="bed">Min Bed</label>
                    <input name="bed" id="bed" type="number" min="0" class="form-control" 
                           value="<?= (int)($row['min_bed'] ?? 0) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="bath">Min Bath</label>
                    <input name="bath" id="bath" type="number" min="0" class="form-control" 
                           value="<?= (int)($row['min_bath'] ?? 0) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="room_status">Room Status</label>
                    <select name="room_status" id="room_status" class="form-select">
                        <?php foreach (["Available Room", "Reserved Room", "Under Maintenance"] as $status): // Added more options for status ?>
                            <option value="<?= htmlspecialchars($status) ?>" 
                                <?= ($row['room_status'] ?? '') == $status ? 'selected' : '' ?>>
                                <?= htmlspecialchars($status) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="image">Upload New Image</label>
                    <input class="form-control" type="file" name="image" id="image" accept="image/*">
                    <?php if (!empty($row['image'])): ?>
                        <div class="mt-2">
                            <small>Current Image: <?= htmlspecialchars($row['image']) ?></small>
                            <img src="../uploads/<?= htmlspecialchars($row['image']) ?>" 
                                 class="current-image img-thumbnail" alt="Current Room Image">
                        </div>
                    <?php else: ?>
                        <div class="mt-2">
                            <small>No current image available.</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-primary px-4">Update Room</button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
    $(document).ready(function () {
        $('#editRoomForm').on('submit', function (e) {
            e.preventDefault();

            // Client-side validation
            let isValid = true;
            $(this).find('[required]').each(function () {
                if (!$(this).val().trim()) {
                    alert(`Please fill in ${$(this).prev('label').text().replace('*', '').trim()}`);
                    $(this).focus();
                    isValid = false;
                    return false; // Break out of each loop
                }
            });
            if (!isValid) return; // Stop submission if validation fails

            const btn = $(this).find('button[type="submit"]');
            btn.prop('disabled', true).html(
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...'
            );

            // Get room ID from the hidden input field
            const roomId = $('input[name="room_id"]').val();
            if (!roomId) {
                alert('Error: Room ID not found for update.');
                btn.prop('disabled', false).text('Update Room');
                return;
            }

            $.ajax({
                url: 'edit_room.php?id=' + roomId, // Correctly pass ID from hidden input
                type: "POST",
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json'
            })
            .done(function (res) {
                if (res.status === 'success') {
                    alert(res.message);
                    // Assuming .load-page exists and works from your screenshot context
                    if ($(".load-page[data-page='all_room.php']").length) {
                         $(".load-page[data-page='all_room.php']").click(); // Load room list
                    } else {
                        // Fallback if .load-page isn't available (e.g., direct page access)
                        console.log("No .load-page element found. Room updated successfully.");
                        // You might want to redirect or refresh here if this is a standalone page
                        // window.location.reload(); 
                    }
                } else {
                    alert("Error: " + res.message);
                }
            })
            .fail(function (xhr) {
                let errorMsg = 'An unexpected error occurred.';
                try {
                    // Attempt to parse JSON response for error messages
                    const res = JSON.parse(xhr.responseText);
                    errorMsg = res.message || errorMsg;
                } catch (e) {
                    // If not JSON, check for session expiration or raw HTML
                    if (xhr.responseText.includes('login') || xhr.responseText.includes('Session expired')) {
                        alert('Session expired. Please login again.');
                        window.location.href = 'page-login.php';
                        return;
                    }
                    console.error('Raw Server Response (Non-JSON):', xhr.responseText);
                    // For non-JSON, you might want to show a generic error or the raw response if debugging
                    errorMsg = 'Server response was not JSON. Check console for details. (Status: ' + xhr.status + ')';
                }
                alert(errorMsg);
            })
            .always(function () {
                btn.prop('disabled', false).text('Update Room');
            });
        });
    });
    </script>
</body>
</html>