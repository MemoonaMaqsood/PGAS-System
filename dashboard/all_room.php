
<?php
 
 include("../include/connection.php");
?>

<style type="text/css">
    .add{
        margin-left: 900px;
        margin-top: -60px;
        position: relative;
        
    }
</style>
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

	<div class="container">
		
        <h2 style="margin-top: -30px; margin-left: 20px;">All Rooms Detail </h2>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th scope="col">Sr#</th>
					<th scope="col">Room Catagories</th>
					<th scope="col">Room Price</th>
					<th scope="col">Phone No</th>
					<th scope="col">Room Address</th>
					<th scope="col">Room Area</th>
					<th scope="col">facility</th>
					<th scope="col">Room Status</th>
					
					<th scope="col">Edit/Update</th>
					<th scope="col">Delete</th>
				</tr>
			</thead>
			<tbody>
				<?php
					 $query="SELECT * FROM `add_room` where status='1'";
					$exe=mysqli_query($con,$query);
					if (!$exe) {
						echo "Data show Query is not working".mysqli_error($con);
					}
					else
					{
						$i=1;
						while ($data=mysqli_fetch_array($exe)) {
						
					
				?>
				<tr>
					<td><?php echo $i++; ?></td>
					<td><?php  echo $data['room_name']; ?></td>
					<td><?php  echo $data['room_price']; ?></td>
					<td><?php  echo $data['telephone']; ?></td>
					<td><?php  echo $data['room_adress']; ?></td>
					<td><?php  echo $data['room_aera']; ?></td>
					<td><?php  echo $data['facilities']; ?></td>
					<td><?php  echo $data['room_status']; ?></td>

                   
	
				<td>
					<a href="#" class="btn btn-primary btn-sm load-page" data-page="edit_room.php?id=<?= $data['id'] ?>"><i class="fa fa-pencil"></i> Edit/Update</a>

					
				</td>
				<td>
					<a href="room_delete.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Are you sure you want to delete this data?')" class="btn btn-danger btn-sm"><i class="fa fa-trash"> </i>Delete</a>
				</td>
				</tr>
				<?php
					  }
					}
				?>
			</tbody>
		</table>
	</div>
</div>


<?php

?>