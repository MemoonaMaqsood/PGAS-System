<?php
session_start();
include("../include/connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            height: 100%;
            overflow: hidden; /* Prevent full page scroll */
        }

        .dashboard-container {
            display: flex;
            height: 100vh;
            width: 100%;
        }

        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            padding-top: 20px;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            overflow-y: auto;
        }

        .sidebar h5 {
            text-align: center;
            margin-bottom: 10px;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 10px 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
            border-radius: 5px;
        }

        .submenu {
            padding-left: 20px;
        }

        .content-area {
            margin-left: 250px;
            padding: 20px;
            background-color: #f8f9fa;
            height: 100vh;
            overflow-y: auto;
            width: calc(100% - 250px);
        }
    </style>
</head>
<body>

<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h5>Dashboard</h5>
        <hr>
        <a href="#" class="load-page" data-page="dashboard_home.php"><i class="bi bi-house"></i> Home</a>
        <a href="#"><i class="bi bi-building"></i> Room</a>
        <div class="submenu">
            <a href="#" class="load-page" data-page="add_room.php"><i class="bi bi-plus-circle"></i> Add Room</a>
            <a href="#" class="load-page" data-page="all_room.php"><i class="bi bi-box-arrow-in-down"></i> All Room</a>
            
        </div>
        <a href="#" class="load-page" data-page="data.php"><i class="bi bi-table"></i> Booking Records</a>
        <a href="#" class="load-page" data-page="registered_users.php"><i class="bi bi-person-plus"></i> Registration</a>
    </div>

    <!-- Main Content -->
    <div class="content-area" id="main-content">
        <h3>Welcome to Admin Dashboard</h3>
        <p>Select an item from the sidebar to manage rooms and bookings.</p>
    </div>
</div>

<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).on("click", ".load-page", function (e) {
    e.preventDefault();
    const page = $(this).data("page");
    $("#main-content").html("<p class='text-muted'>Loading...</p>");

    $.ajax({
        url: page + (page.includes("?") ? "&" : "?") + "ajax=1",
        method: "GET",
        success: function (data) {
            $("#main-content").html(data);
        },
        error: function () {
            $("#main-content").html("<p class='text-danger'>Error loading page.</p>");
        }
    });
});

// Load dashboard_home.php on initial page load
$(document).ready(function () {
    const defaultPage = "dashboard_home.php";
    $("#main-content").html("<p class='text-muted'>Loading...</p>");
    
    $.ajax({
        url: defaultPage + "?ajax=1",
        method: "GET",
        success: function (data) {
            $("#main-content").html(data);
        },
        error: function () {
            $("#main-content").html("<p class='text-danger'>Error loading page.</p>");
        }
    });
});
</script>


</body>
</html>
