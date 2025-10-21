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
  

	<div class="container">
		<h1>Table Data</h1>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>Sr#</th>
					<th>Name</th>
					<th>Room</th>
					<th>Cnic</th>
					<th>Email</th>
					<th>Check_in</th>
					<th>Check_out</th>
					<th>Message</th>
					<th>Time</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$query="SELECT * FROM `booking` where status='1'";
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
					<td><?php echo $i++; ?> </td>
					<td><?php  echo $data['name']; ?></td>
					<td><?php  echo $data['room']; ?></td>
					<td><?php  echo $data['cnic']; ?></td>
					<td><?php  echo $data['email']; ?></td>
					<td><?php  echo $data['check_in']; ?></td>
					<td><?php  echo $data['check_out']; ?></td>
					<td><?php  echo $data['message']; ?></td>
					<td><?php  echo $data['time']; ?></td>
					<td>
						<a href="dataedit.php?id=<?php echo $data['id']; ?>" class="btn btn-primary"><i class="fas fa-edit"></i></a>
						<a href="Delete.php?id=<?php echo $data['id']; ?>" onclick="return confirm('Are you sure want to delete this data?') "class="btn btn-danger"><i class="far fa-trash-alt"></i></a>

					</td>
				</tr>
				<?php
					  }
					}
				?>
			</tbody>
		</table>
	</div>



<?php

include 'include/footer.php';
?>