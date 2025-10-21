<?php
// Make sure to start the session at the very beginning.
// This is crucial for $_SESSION variables to work.
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include "include/header.php";
include "include/connection.php";
?>

<div class="page-head">
    <div class="container">
        <div class="row">
            <div class="page-head-content">
                <h1 class="page-title">All Rooms Available</h1>
            </div>
        </div>
    </div>
</div>
<div class="content-area home-area-1 recent-property" style="background-color: #FCFCFC; padding-bottom: 55px;">
    <div class="container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1 col-sm-12 text-center page-title" style="margin-top: 45px; margin-left: 10%;">
                <h2 class="styling">All Rooms Available For Rent</h2>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <?php
        $query = "SELECT * FROM `add_room` WHERE status='1'";
        $exe = mysqli_query($con, $query);

        if (!$exe) {
            echo "<div class='col-12'><p class='alert alert-danger'>Error: Could not retrieve room data. Please try again later. " . mysqli_error($con) . "</p></div>";
        } else {
            if (mysqli_num_rows($exe) > 0) {
                while ($data = mysqli_fetch_array($exe)) {
        ?>
                    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                        <div class="card card2">
                            <div class="card-header"></div>
                            <div class="card-body">
                                <img src="room images/<?php echo htmlspecialchars($data['image']); ?>" class="logos-img" alt="Room Image">
                                <h5 class="styling"><?php echo htmlspecialchars($data['room_name']); ?></h5>
                                <h6 class="style"><?php echo htmlspecialchars($data['room_aera']); ?></h6>
                                <h5 class="style"><?php echo htmlspecialchars($data['room_price']); ?></h5>
                                <div class="btn-group">
                                    <span class="btn btn-dark btn-xs" style="border-radius: 5px; font-size: 10px;"><?php echo htmlspecialchars($data['room_status']); ?></span>
                                    <a href="all_services.php" class="btn btn-info btn-sm" style="border-radius: 5px; font-size: 11px;">Services</a>
                                </div>
<?php if (isset($_SESSION['user_id'])): ?>
    <a href="page.php?id=<?php echo $data['id']; ?>" 
       class="btn btn-primary mt-3" 
       style="width: 100%;">
       View Detail
    </a>
<?php else: ?>
    <button type="button" 
        class="btn btn-primary mt-3" 
        data-bs-toggle="modal" 
        data-bs-target="#authModal" 
        onclick="storeRoomId(<?php echo $data['id']; ?>);" 
        style="width: 100%;">
        View Detail
    </button>
<?php endif; ?>



                            </div>
                        </div>
                    </div>
        <?php
                }
            } else {
                echo "<div class='col-12'><p class='alert alert-info'>No rooms are currently available.</p></div>";
            }
        }
        ?>
    </div>
</div>

<div class="modal fade" id="authModal" tabindex="-1" role="dialog" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow rounded-4" style="border: 2px solid #007BFF;">
            <div class="modal-header" style="background-color: #007BFF; color: white;">
                <h5 class="modal-title" id="authModalLabel">Login Required</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center" style="background-color: #ffffff;">
                <p class="mb-4" style="font-size: 16px; color: #333;">
                    Please **login or register** to view room details and book your stay.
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
// This JavaScript function stores the room ID in a session variable
// when the "View Detail" button is clicked and the user is not logged in.
function storeRoomId(roomId) {
    fetch('store_room_session.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'room_id=' + roomId
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success'){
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
                 <img src="assets/img/Furnished room/f-3.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:12,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="page.php"><button type="button" class="button1">View Detail</button></a>

            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-4.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:13,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
</div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-5.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:14,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
</div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-6.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:14,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="page.php"><button type="button" class="button1">View Detail</button></a>
              
</div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/Furnished room/f-7.JPG" class="logos-img">
                  <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:10,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
          </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-8.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:12,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
</div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/Furnished room/f-9.JPG" class="logos-img">
                 <h5 class="styling">Funished Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:15,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
</div></div></div>
   </div><br>
<!-----2nd row----------------->
<!--h3>STANDARED ROOM</h3>
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-1.JPEG" class="logos-img">
                  <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:20,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/standar rooms/ss-2.JPG" class="logos-img">
                  <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:21,000</h5>
                            
            </div>
            <div class="card-footer">
            <a href="page.php"><button type="button" class="button1">View Detail</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-9.JPG" class="logos-img">
                 <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-4.JPEG" class="logos-img">
                 <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:18,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-5.JPG" class="logos-img">
                  <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/standar rooms/ss-6.JPG" class="logos-img">
                  <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:20,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-7.JPG" class="logos-img">
                 <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:17,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/standar rooms/ss-8.JPG" class="logos-img">
                 <h5 class="styling">Standared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div></div></div>
   </div><br>
<!------ row 3-------------------->
<!--h3>MODERN ROOM</h3>
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m1.JPEG" class="logos-img">
                  <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:17,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/modern rooms/m2.JPG" class="logos-img">
                  <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:18,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m4.JPG" class="logos-img">
                 <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:15,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m5.JPG" class="logos-img">
                 <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:16,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="page.php"><button type="button" class="button1">View Detail</button></a>
            </div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m6.JPG" class="logos-img">
                  <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:22,000</h5>
                            
            </div>
            <div class="card-footer">
                <a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/modern rooms/m7.JPG" class="logos-img">
                  <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:21,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m8.JPG" class="logos-img">
                 <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/modern rooms/m9.JPG" class="logos-img">
                 <h5 class="styling">Modern Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:15,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
   </div><br>
<!----- row 4--------------->
<!--h3>SHARED ROOM</h3>
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-1.JPEG" class="logos-img">
                  <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:10,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/share room/s-3.JPEG" class="logos-img">
                  <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:9,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-4.JPEG" class="logos-img">
                 <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:8,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-5.JPEG" class="logos-img">
                 <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:9,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-6.JPEG" class="logos-img">
                  <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:6,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/share room/s-7.JPG" class="logos-img">
                  <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:5,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-8.JPG" class="logos-img">
                 <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:7,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/share room/s-9.JPG" class="logos-img">
                 <h5 class="styling">Shared Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:5,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
   </div><br>
    <!------ row 5-------------------->
	<!--h3>EXECUTIVE ROOM</h3>
<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-9.JPG" class="logos-img">
                  <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:17,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/executive rooms/e-1.JPEG" class="logos-img">
                  <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:16,000</h5>
                            
            </div>
            <div class="card-footer"
            ><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-2.JPG" class="logos-img">
                 <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:18,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-3.JPG" class="logos-img">
                 <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:15,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-8.JPG" class="logos-img">
                  <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:14,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/executive rooms/e-5.JPEG" class="logos-img">
                  <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:16,000</h5>
                            
            </div>
            <div class="card-footer">
              <a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-6.JPEG" class="logos-img">
                 <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:20,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/executive rooms/e-7.JPG" class="logos-img">
                 <h5 class="styling">Executive Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:19,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a>
            </div></div></div>
   </div><br>


<!--row6-->
  <!--h3>NORMAL ROOM</h3>

<div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-1.JPG" class="logos-img">
                  <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:10,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/normal rooms/n-2.JPG" class="logos-img">
                  <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:9,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"10,000><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-3.JPG" class="logos-img">
                 <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:8,000</h5>
                            
            </div>
            <div class="card-footer"<a href="registration.php"><button type="button" class="button1">Booking Now</button></a>></div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-4.JPG" class="logos-img">
                 <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:7,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
   </div><br>
    <div class="row">
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-5.JPG" class="logos-img">
                  <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:7,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div>
    </div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                 <img src="assets/img/normal rooms/n-6.JPG" class="logos-img">
                  <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:6,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div>
        </div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12"><div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-7.JPG" class="logos-img">
                 <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:11,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
    <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
        <div class="card card2">
            <div claas="card-header"></div>
            <div class="card-body">
                <img src="assets/img/normal rooms/n-8.JPG" class="logos-img">
                 <h5 class="styling">Normal Room</h5>
                            <h6 class="style">Area:150m</h6>
                            <h5 class="style">Rent:12,000</h5>
                            
            </div>
            <div class="card-footer"><a href="registration.php"><button type="button" class="button1">Booking Now</button></a></div></div></div>
   </div><br>
   </div>
   </div>
  </div>
</body>
</html>

<!-- Start Footer Area --></div></div></br>
 <?php
    include "include/footer.php"
 ?>
<!-- End Footer Area -->
