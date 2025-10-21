<?php

  session_start();
  $myid=$_SESSION['myid'];
  if ($_SESSION['myid']=='') {
    header('location:page-login.php');
  }
  else
  {
?>
<?php
 include "include/header.php";
  $id=$_GET['id'];
    $query="SELECT * FROM `add_room` where id='$id'";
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

<style type="text/css">
  
  /*registration start*/
    .heading{
      color: black;
      text-align: center;
    }
    .head{
      height: 100px;
      width: 800px;
      margin-left: 320px;
      margin-top: 50px;
      border-top-left-radius: 20px;
      border-top-right-radius: 20px;
    }
    .main{
      height: 500px; 
      width: 700px; 
      background: white; 
      opacity:0.7;  

      border-radius: 0px; 
      margin-bottom: 80px;
      margin-left: 320px;
      box-shadow: 10px 10px 10px 0 grey;
      
    }
    .lable{
      margin-top: 40px;
    }
    .input{
      margin-top: 40px; 
    }
    .input1{
      margin-top: 25px;
    }
  

</style>
<h1 style="margin-left: 50%; margin-top: 3%;"><p><?php echo $data['room_name']?></p></h1>
<div class="room-area recent-room" style="background-color: #FFF;">
  <div class="container">
    <div class="row" style="margin-left: 3%;">
      <div class="col-sm-6" style="height: 300px;">
        <img style="height: 300px; width: 550px; margin-top: 10%;" src="room images/<?php echo $data['image']?>">
      </div>
      <div class="col-sm-6" style=" height: 700px; width: 450px;">
        <h5 style="font-size: 30px;"></h5></br>
        <span class="pull-left" style="font-size: 15px;">


      <table class="table table-striped table-bordered mt-3" style="width: 80%; margin-left: 5%; ">
       
     <tr>
        <th scope="row" class="w-150 dark-grey-text h6"><em>Rent:</th></em>
        <td scope="row" class="w-150 dark-grey-text h6"><em><?php echo $data['room_price']?></em></td>
      </tr>
      <tr>
        <th scope="row" class="w-150 dark-grey-text h6"><em>Min_bed:</th></em>
        <td scope="row" class="w-150 dark-grey-text h6"><em><?php echo $data['min_bed']?></em></td>
      </tr>
      <tr>
        <th scope="row" class="w-150 dark-grey-text h6"><em>Min_bath:</th></em>
        <td scope="row" class="w-150 dark-grey-text h6"><em><?php echo $data['min_bath']?></em></td>
      </tr>
        <tbody>
          <tr>
            <th scope="row" class="w-150 dark-grey-text h6"><em>Area:</th></em>
            <td scope="row" class="w-150 dark-grey-text h6"><em><?php echo $data['room_aera']?></em></td>
          </tr>
          <tr>
            <th scope="row" class="w-150 dark-grey-text h6"><em>Address</th></em>
            <td scope="row" class="w-150 dark-grey-text h6"><em><?php echo $data['room_adress']?></td>
          </tr>
          </tbody>
        </table></span>
</div>
</div>
</div>
  <!--order now -->
  
<?php
  include "include/footer.php";
?>
<?php
  }

?>