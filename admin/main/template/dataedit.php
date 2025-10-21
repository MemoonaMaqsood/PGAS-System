<?php
	include"include/header.php";
	ob_start();

//super global array
	$id=$_GET['id'];
			$query="SELECT * FROM `booking` where id='$id'" ;
			$exe=mysqli_query($con,$query);
			if (!$exe) {
				echo "Data show Query is not working".mysqli_error($con);
			}
			$data=mysqli_fetch_array($exe);
						

?>	

<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">

            <div class="row page-titles mx-0">
                <div class="col-sm-6 p-md-0">
                    <div class="breadcrumb-range-picker">
                        </div>
                </div>
                <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                    
                </div>
            </div>
            <!-- row -->	

      
      
     <<div class="container">
  <!--h1 start -->
  <h1 style="text-align: center; margin-top: 10px; " >Edit Registration Form</h1>
  <!--h1 ends -->
  <!--row start -->
  <div class="jumbotron" >
    
      <!--form start -->
      <form class="form-group" method="post" >

        <!--name starts-->
        <label for="Name" style="margin-left: 5px; "><b>Name:</b></label>
        <input class="form-control" type="text" name="name" value="<?php  echo $data['name']; ?>" required="" placeholder="Enter your name">
        <!--name ends-->

        <!--room start -->
        <label for="room" style="margin-left: 5px; "><b>Room:</b></label>
        <input class="form-control" type="text" name="room"  value="<?php  echo $data['room']; ?>" required="" placeholder="Enter your room no">
        <!--room ends -->

        <!--cnic_no start -->
        <label for="cnic" style="margin-left: 5px; ">Cnic_no:</label>
        <input class="form-control" type="text" name="cnic"  value="<?php  echo $data['cnic']; ?>" required="" placeholder="Enter your cnic_no" maxlength="15"><br>
        <!--cnic ends -->

        <!--Email start -->
        <label for="email" style="margin-left: 5px; "><b>Email:</b></label>
        <input class="form-control" type="email" name="email"  value="<?php  echo $data['email']; ?>" required="" placeholder="Enter your Email">
        <!--Email ends -->

        <!--Check_in start -->
        <label for="Check_in" style="margin-left: 5px; "><b>Check_in:</b></label>
        <input class="form-control" type="text" name="check_in"  value="<?php  echo $data['check_in']; ?>" required=""  >
        <!--Check_in ends -->

        <!--Check_out start -->
        <label for="Check_out" style="margin-left: 5px; "><b>Check_out:</b></label>
        <input class="form-control" type="text" name="check_out" required=""   value="<?php  echo $data['check_out']; ?>"  >
        <!--confirm-password ends -->

        <!--message start -->
        <label for="message" style="margin-left: 5px; "><b>Message:</b></label>
        <textarea name="message" class="form-control"  cols="30" rows="4"  value="<?php  echo $data['message']; ?>" placeholder="Message"></textarea>
        <!--message ends -->

        <button class="btn btn-primary btn-block" type="Submit" name="send">Update</button>
      </form>
	
			<!--form ends -->
			<!--updatedata start-->
			<?php
			if (isset($_POST['send'])) {

				$name=$_POST['name'];
				$room=$_POST['room'];
				$cnic=$_POST['cnic'];
				$email=$_POST['email'];
				$Check_in=$_POST['check_in'];
				$Check_out=$_POST['check_out'];
				$message=$_POST['message'];

				$update="UPDATE `booking` SET `name`='$name', `room`='$room', `cnic`='$cnic',`email`='$email', `Check_in`='$Check_in', `Check_out`='$Check_out', `message`='$message' WHERE id='$id' ";

				$exe=mysqli_query($con,$update);
				if ($exe) {
					echo "Data has been updated";
					header('location:data.php');
				}
				else
				{
					echo "you've a query error".mysqli_query($con);
				}
				
			}

			?>
			<!--updatedata ends-->
	</div>
	<!--row ends -->
</div>
<?php
  include "include/footer.php";
?>
