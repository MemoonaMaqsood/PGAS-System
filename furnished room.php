<?php
include "include/header.php";
include "include/connection.php";
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- Start Row -->
<div class="page-head"> 
    <div class="container">
        <div class="row">
            <div class="page-head-content">
                <h1 class="page-title">Categories of All Rooms Detail</h1>               
            </div>
        </div>
    </div>
</div>
<!-- End Row -->

<!-- Start Property Area -->
<div class="content-area home-area-1 recent-property" style="background-color: #FCFCFC; padding-bottom: 55px;">
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1 col-sm-12 text-center page-title" style="margin-top: 45px; margin-left: 10%;">
                <h2 class="styling">All Furnished Rooms Available For Rent</h2>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <h3>FURNISHED ROOMS</h3>
    <div class="row">
        <?php
        $query = "SELECT * FROM `add_room` WHERE status='1' AND room_catagories='Furnished Room'";
        $exe = mysqli_query($con, $query);

        if ($exe && mysqli_num_rows($exe) > 0) {
            while ($data = mysqli_fetch_array($exe)) {
        ?>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                    <div class="card card2">
                        <div class="card-header"></div>
                        <div class="card-body">
                            <img src="room images/<?php echo $data['image']; ?>" class="logos-img" alt="Room Image">
                            <h5 class="styling"><?php echo $data['room_name']; ?></h5>
                            <h6 class="style">Area: <?php echo $data['room_aera']; ?></h6>
                            <h5 class="style">Rent: <?php echo $data['room_price']; ?></h5>
                            <div class="btn-group">
                                <span class="btn btn-dark btn-xs" style="border-radius: 5px; font-size: 10px;"><?php echo $data['room_status']; ?></span>
                                <a href="furnished services.php" class="btn btn-info btn-sm" style="border-radius: 5px; font-size: 11px;">Services</a>
                            </div>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="page.php?id=<?php echo $data['id']; ?>" class="btn btn-primary mt-3" style="width: 100%;">View Detail</a>
                            <?php else: ?>
                                <button type="button" class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#authModal" onclick="storeRoomId(<?php echo $data['id']; ?>);" style="width: 100%;">View Detail</button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<div class='col-12'><p class='alert alert-info'>No rooms are currently available.</p></div>";
        }
        ?>
    </div>
</div>

<!-- Login Modal -->
<div class="modal fade" id="authModal" tabindex="-1" role="dialog" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow rounded-4" style="border: 2px solid #007BFF;">
            <div class="modal-header" style="background-color: #007BFF; color: white;">
                <h5 class="modal-title" id="authModalLabel">Login Required</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="background-color: #ffffff;">
                <p class="mb-4" style="font-size: 16px; color: #333;">
                    Please <strong>login or register</strong> to view room details and book your stay.
                </p>
                <a href="page-login.php" class="btn mr-2" style="background-color: #007BFF; color: white; border: none; border-radius: 5px;">
                    Login
                </a>
                <a href="register.php" class="btn btn-outline-primary" style="color: #007BFF; border-color: #007BFF; border-radius: 5px;">
                    Register
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function storeRoomId(roomId) {
    fetch('store_room_session.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'room_id=' + roomId
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            console.log('Room ID stored successfully');
        } else {
            console.error('Failed to store Room ID:', data.message);
        }
    })
    .catch(error => {
        console.error('Error storing room ID:', error);
    });
}
</script>


    <!--div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/Furnished room/f-14.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:23,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="registration.php"><button type="button" class="button1">Booking Now</button></a>

            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-15.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:20,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
</div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-16.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:24,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
</div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-17.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/Furnished room/f-18.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:21,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
          </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-19.PNG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:22,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
</div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-23.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:25,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
</div></div></div>
   </div><br>
<!-----2nd row----------------->
<!--/div>
</body>
</html-->


<!-- Start Footer Area --></div>
</div></br>
 <?php
    include "include/footer.php"
 ?>
<!-- End Footer Area -->
