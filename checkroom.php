<?php

  session_start();
  $myid=$_SESSION['myid'];
  if ($_SESSION['myid']=='') {
    header('location:registration.php');
  }
  else
  {
?>
<?php
	include "include/header.php";
    include "include/connection.php";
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

<div class="pcoded-content">
    <div class="pcoded-inner-content">
<!-- Main-body start -->
    <div class="main-body">
        <div class="page-wrapper">
    <!-- Page-header start -->
            <div class="page-header card">
            <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <i class="icofont icofont-file-code bg-c-blue"></i>
                    <div class="d-inline">
                     	<h4>Submit New room</h4>
                    </div>
                </div>
            </div>
                                            
            </div>
            </div>
            <!-- Page-header end -->
            <div class="content-area submit-room" style="background-color: #FCFCFC;">&nbsp;
            <div class="container">
            	<div class="clearfix">
            		<div class="wizard-container">
            			<div class="wizard-card ct-wizard-orange" id="wizardProperty">
                            <h4><b>Step 1</b></h4>
                            <button type="button" style="float: right;"  class="btn btn-primary" data-toggle="modal" data-target="#mymodal">Add Rooms</button>
                                    <div class="modal fade justify-content-center" id="mymodal">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h1 class="modal-title" style="font-size: 30px; color: #f8801a">Add Room</h1>
                                                </div>
                                                <div class="modal-body">
                                                <form class="form-group">
                                                    <label>Chosse image:</label>
                                                    <input type="file"  class="form-control"></br>
                                                    <label>Chosse image:</label>
                                                    <input type="file" class="form-control"></br>
                                                    <label>Chosse image:</label>
                                                    <input type="file" class="form-control"></br>
                                                </form>
                                                <button type="Submit" class="btn btn-primary">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
            				<form action="insert_room.php" method="post" enctype="multipart/form-data">
            					<!--step 1 start-->
            					
            					<h6 class="info-text"> Let's start with the basic information (with validation)</h6>
            					<div class="row">
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Room name</b></label>
                                            <input name="room_name" type="text" class="form-control" placeholder="Enter room name">
                                        </div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Room price</b></label>
                                            <input name="room_price" type="text" class="form-control" placeholder="Enter Room price">
                                        </div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Telephone</b></label>
                                            <input name="phone" type="number" class="form-control" placeholder="Enter number">
                                        </div>
									</div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room Adress</b></label>
                                            <input name="room_address" type="text" class="form-control" placeholder="address">
                                        </div>
                                    </div>
            					</div>
            					<!-- Step 1 end-->
            					<h4><b>Step 2</b></h4>
            					<!--step 2 start-->
            					<h6 class="info-text">How much your room is Beautiful?</h6>
            					<div class="row">
            						<div class="col-sm-12"> 
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room Description :</b></label>
                                            <input type="text" name="description" class="form-control" placeholder="Room description">
                                        </div> 
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room catagories:</b></label></br>
                                            <select title="Select your state" class="form-control" name="catagories">
                                                <option>Select catagories</option>
                                                 <option value="Normal Room">Normal Room</option>
                                                 <option value="Executive Room">Executive Room</option>
                                                 <option value="Furnished Room">Furnished Room</option>
                                                 <option value="Modern Room"> Modern Room</option>
                                                 <option value="Shared Room">Shared Room</option>
                                                 <option value="Standard Room">Standard Room</option>

                                            </select>
                                        </div>
                                    </div>
                                   
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                        	<label style="font-size: 17px"><b>Room Area:</b></label>
                                            <select id="basic" title="Select area" class="selectpicker show-tick form-control" name="area">
                                                <option>Select your area</option>
                                                <option value="1st floor">1st floor</option>
                                                <option value="2nd floor">2nd floor</option>
                                                <option value="3rd floor">3rd floor</option> 
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6">
            							<div class="form-group">
                                        	<label style="font-size: 17px"><b>Min bed</b></label>
                                        	<input name="bed" type="number" class="form-control" placeholder="Enter min bed">
                                    	</div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                        	<label style="font-size: 17px"><b>Min bath</b></label>
                                        	<input name="bath" type="number" class="form-control" placeholder="Enter min bath">
                                    	</div>
            						</div>
                                    <!--checkbox--> 
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="single Story"> single Story
                                                </label>
                                            </div>
                                        </div>
                                    </div>    
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="Lawn">Lawn
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="Bike park area"> Bike park area
                                                </label>
                                            </div>
                                        </div>
                                    </div>
            					<!--step 2 end-->
            				</div>
            				<h4><b>Step 3</b></h4>
            					<!--step 3 start-->
            				<h6 class="info-text">Give us some images?</h6>
            				<div class="row">
            					<div class="col-sm-12">
            						<div class="form-group">
                                        <label for="property-images" style="font-size: 17px"><b>Choose Images:</b></label>
                                        <input class="form-control" type="file" name="imgz"  id="property-images">
                                        <p class="help-block">Select multipel images for your room .</p>
                                    </div>
            					</div>
            					

            				</div>
            					<!--step 3 start-->
            				<div class="wizard-footer">
                                <div style="margin-left: 400px; margin-top: 20px;">
                                    <button class="btn btn-primary btn-small" type="submit" name="" title="submit">Submit</button>
                                </div></br>
                            </div>
            				</form>
            			</div>
            		</div>
            	</div>
            </div>
</div>
</div>
</div>
</div>
<?php
	include "include/footer.php";
?>
<?php










    }

?>











<?php

  session_start();
  $myid=$_SESSION['myid'];
  if ($_SESSION['myid']=='') {
    header('location:registration.php');
  }
  else
  {
?>

<?php
	include "include/header.php";
    ob_start();
    $id=$_GET['id'];
    $query="SELECT * FROM add_room where id='$id'";
    $show=mysqli_query($con,$query);
    if (!$show) 
        {
            echo "No result".mysqli_error($con);
        }
    $data=mysqli_fetch_array($show);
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

<div class="pcoded-content">
    <div class="pcoded-inner-content">
<!-- Main-body start -->
    <div class="main-body">
        <div class="page-wrapper">
    <!-- Page-header start -->
            <div class="page-header card">
            <div class="row align-items-end">
            <div class="col-lg-8">
                <div class="page-header-title">
                    <i class="icofont icofont-file-code bg-c-blue"></i>
                    <div class="d-inline">
                     	<h4>Submit New room</h4>
                    </div>
                </div>
            </div>
                                            
            </div>
            </div>
            <!-- Page-header end -->
            <div class="content-area submit-room" style="background-color: #FCFCFC;">&nbsp;
            <div class="container">
            	<div class="clearfix">
            		<div class="wizard-container">
            			<div class="wizard-card ct-wizard-orange" id="wizardProperty">
                            <h4><b>Step 1</b></h4>
            				<form  method="post" enctype="multipart/form-data">
            					<!--step 1 start-->
            					
            					<h6 class="info-text"> Let's start with the basic information (with validation)</h6>
            					<div class="row">
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Room name</b></label>
                                            <input name="room_name" type="text" class="form-control"  value="<?php  echo $data['room_name']; ?>"placeholder="Enter room name">
                                        </div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Room price</b></label>
                                            <input name="room_price" type="text" class="form-control" value="<?php  echo $data['room_price']; ?>" placeholder="Enter Room price">
                                        </div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                            <label style="font-size: 17px"><b>Telephone</b></label>
                                            <input name="phone" type="number" class="form-control" value="<?php  echo $data['telephone']; ?>"placeholder="Enter number">
                                        </div>
									</div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room Adress</b></label>
                                            <input name="room_address" type="text" class="form-control" value="<?php  echo $data['room_adress']; ?>" placeholder="address">
                                        </div>
                                    </div>
            					</div>
            					<!-- Step 1 end-->
            					<h4><b>Step 2</b></h4>
            					<!--step 2 start-->
            					<h6 class="info-text">How much your room is Beautiful?</h6>
            					<div class="row">
            						<div class="col-sm-12"> 
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room Description :</b></label>
                                            <input type="text" name="description" class="form-control" value="<?php  echo $data['room_description']; ?>" placeholder="Room description">
                                        </div> 
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room catagories:</b></label></br>
                                            <select title="Select your state" class="form-control" name="catagories">
                                                <option value="Select_Catagories">Select category
                                             </option>
                                                 <option value="Normal_Room"
                                                <?php
                                                 if ($data['room_catagories']=='Normal_Room') {echo "selected=selected";}?>>Normal Room</option>
                                                 <option value="Executive Room" 
                                                <?php
                                                 if ($data['room_catagories']=='Executive_Room') {echo "selected=selected";}?>>Executive Room</option>
                                                 <option value="Furnished Room"
                                                <?php
                                                 if ($data['room_catagories']=='Furnished_Room') {echo "selected=selected";}?>>Furnished Room</option>
                                                 <option value="Modern Room"
                                                <?php
                                                 if ($data['room_catagories']=='Modern_Room') {echo "selected=selected";}?>> Modern Room</option>
                                                 <option value="Shared Room"
                                                <?php
                                                 if ($data['room_catagories']=='Shared_Room') {echo "selected=selected";}?>>Shared Room</option>
                                                 <option value="Standard Room"
                                                <?php
                                                 if ($data['room_catagories']=='Standard_Room') {echo "selected=selected";}?>>Standard Room</option>

                                            </select>
                                        </div>
                                    </div>
                                   
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                        	<label style="font-size: 17px"><b>Room Area:</b></label>
                                            <select id="basic" title="Select aera" class="selectpicker show-tick form-control" name="area">
                                                <option value="">Select your area</option>
                                                <option value="1st floor"
                                                <?php
                                                 if ($data['room_aera']=='1st_floor') {echo "selected=selected";}?>>1st floor</option>
                                                <option value="2nd floor" <?php
                                                 if ($data['room_aera']=='2nd_floor') {echo "selected=selected";}?>>2nd floor</option>
                                                <option value="3rd floor"<?php
                                                 if ($data['room_aera']=='3rd_floor') {echo "selected=selected";}?>>3rd floor</option> 
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6">
            							<div class="form-group">
                                        	<label style="font-size: 17px"><b>Min bed</b></label>
                                        	<input name="bed" type="number" class="form-control" value="<?php  echo $data['min_bed']; ?>" placeholder="Enter min bed">
                                    	</div>
            						</div>
            						<div class="col-sm-6">
            							<div class="form-group">
                                        	<label style="font-size: 17px"><b>Min bath</b></label>
                                        	<input name="bath" type="number" class="form-control" value="<?php  echo $data['min_bath']; ?>"placeholder="Enter min bath">
                                    	</div>
            						</div>

                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label style="font-size: 17px"><b>Room Status:</b></label>
                                            <select id="basic" title="Select Status" class="selectpicker show-tick form-control" name="room_status">
                                                <option>Select Status</option>
                                                <option value="Available Room">Available</option>
                                                <option value="Reserved Room">Reserved</option> 
                                            </select>
                                        </div>
                                    </div>
                                    <!--checkbox--> 
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="single Story" <?php if ($data['facilities']=='single story'){echo "checked=checked";}?>>single Story
                                                </label>
                                            </div>
                                        </div>
                                    </div>    
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="Lawn" <?php if ($data['facilities']=='Lawn'){echo "checked=checked";}?>>Lawn
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <div class="checkbox">
                                                <label>
                                                    <input type="checkbox" name="box" value="Bike park area"  <?php if ($data['facilities']=='Bike park area'){echo "checked=checked";}?>>> Bike park area
                                                </label>
                                            </div>
                                        </div>
                                    </div>
            					<!--step 2 end-->
            				</div>
            				<h4><b>Step 3</b></h4>
            					<!--step 3 start-->
            				<h6 class="info-text">Give us some images?</h6>
            				<div class="row">
            					<div class="col-sm-12">
            						<div class="form-group">
                                        <label for="room-images" style="font-size: 17px"><b>Choose Images:</b></label>
                                        <input class="form-control" type="file" name="imgz"  id="room-images">
                                        <p class="help-block">Select multipel images for your room .</p>
                                    </div>
            					</div>
            					

            				</div>
            					<!--step 3 start-->
            				<div class="wizard-footer">
                                <div style="margin-left: 400px; margin-top: 20px;">
                                    <button class="btn btn-primary btn-small" type="submit" name="update" title="submit">Update</button>
                                </div></br>
                            </div>
            				</form>

                            <!--updatedata start-->
            <?php
                                if (isset($_POST['update'])) {

                                    $filename=basename($_FILES['imgz']['name']);
                                    $loc=time().$filename;

                                    if ($filename==''){
                                        $update="UPDATE add_room SET room_name='$_POST[room_name]',room_price='$_POST[room_price]',telephone='$_POST[phone]',room_adress='$_POST[room_address]',room_description='$_POST[description]',room_catagories='$_POST[catagories]',room_aera='$_POST[area]',min_bed='$_POST[bed]',min_bath='$_POST[bath]',facilities='$_POST[box]',room_status='$_POST[room_status]' WHERE id='$id'";
                                    }
                                    
                                    else
                                    {
                                        $update="UPDATE add_room SET room_name='$_POST[room_name]',room_price='$_POST[room_price]',telephone='$_POST[phone]',room_adress='$_POST[room_address]',room_description='$_POST[description]',room_catagories='$_POST[catagories]',room_aera='$_POST[area]',min_bed='$_POST[bed]',min_bath='$_POST[bath]',facilities='$_POST[box]',room_status='$_POST[room_status]',image='$loc' WHERE id='$id'";
                                    }
                                    $runq=mysqli_query($con,$update);
                                    if (!$runq) 
                                    {
                                        echo "Can't update your data".mysqli_error($con);
                                    }
                                    else
                                    {
                                        if (move_uploaded_file($_FILES['imgz']['tmp_name'], $loc)) {
                                        echo "file has been uploaded";
                                        }
                                        echo "<script>alert('Data has been updated')</script>";
                                        header('location:all_room.php');
                        
                                    }
}
                            ?>
            <!--updatedata ends-->

            			</div>
            		</div>
            	</div>
            </div>
</div>
</div>
</div>
</div>
<?php
	include "include/footer.php";
?>
<?php

    }

?>