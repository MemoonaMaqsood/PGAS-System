<?php
include("../include/connection.php");

// Fetch stats
$users_query = mysqli_query($con, "SELECT COUNT(*) AS total_users FROM registration");
$rooms_query = mysqli_query($con, "SELECT COUNT(*) AS total_rooms FROM add_room");
$available_query = mysqli_query($con, "SELECT COUNT(*) AS available_rooms FROM add_room WHERE room_status='Available'");
$reserved_query = mysqli_query($con, "SELECT COUNT(*) AS reserved_rooms FROM add_room WHERE room_status='Reserved'");
$bookings_query = mysqli_query($con, "SELECT COUNT(*) AS total_bookings FROM booking"); // if booking table exists

// Fetch data
$users = mysqli_fetch_assoc($users_query)['total_users'];
$rooms = mysqli_fetch_assoc($rooms_query)['total_rooms'];
$available = mysqli_fetch_assoc($available_query)['available_rooms'];
$reserved = mysqli_fetch_assoc($reserved_query)['reserved_rooms'];
$bookings = mysqli_fetch_assoc($bookings_query)['total_bookings'];
?>

<div class="container mt-4">
    <h4 class="mb-4">Dashboard Overview</h4>
    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <div class="card border-primary shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary">
                        <a href="#" class="load-page" data-page="registered_users.php">
                         <i class="bi bi-people"> Registered Users</i>
                                     </a>
                                          </h5>
                    <p class="card-text fs-4"><?= $users ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-success shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary">
  <a href="#" class="load-page" data-page="total_room.php">
    <i class="bi bi-door-closed"></i> Total Rooms
  </a>
</h5>

                    <p class="card-text fs-4"><?= $rooms ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-info shadow-sm">
                <div class="card-body">
                   <!-- Inside dashboard_home.php -->
                         <h5 class="card-title text-dark">
  <a href="#" class="load-page" data-page="available_rooms.php">
    <i class="bi bi-door-open"></i> Available Rooms
  </a>
</h5>


                    <p class="card-text fs-4"><?= $available ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-warning shadow-sm">
                <div class="card-body">
                     <h5 class="card-title text-warning">
                <a href="#" class="load-page" data-page="reserved_rooms.php" style="text-decoration:none; color:black;">
                    <i class="bi bi-journal-check"></i> Reserved Rooms
                </a>
            </h5>
                    <p class="card-text fs-4"><?= $reserved ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="card border-dark shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-primary">
    <a href="#" class="load-page" data-page="total_bookings.php">
        <i class="bi bi-calendar-week"></i> Total Bookings
    </a>
</h5>

                    <p class="card-text fs-4"><?= $bookings ?></p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function () {
    $(".load-page").click(function (e) {
        e.preventDefault();
        let page = $(this).data("page");

        // Show loading text
        $("#main-content").html("<p class='text-muted'>Loading...</p>");

        // Load page inside the content area
        $.ajax({
            url: page,
            type: "GET",
            success: function (data) {
                $("#main-content").html(data);
            },
            error: function () {
                $("#main-content").html("<p class='text-danger'>Error loading page.</p>");
            }
        });
    });
});
</script>
