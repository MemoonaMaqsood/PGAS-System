<?php
session_start();
header('Content-Type: application/json');

// Store clicked room ID in session
if (isset($_POST['room_id'])) {
    $_SESSION['redirect_to_room'] = $_POST['room_id'];
}

if (isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'logged_in']);
} else {
    echo json_encode(['status' => 'not_logged_in']);
}
