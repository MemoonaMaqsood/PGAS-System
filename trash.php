<?php
	include"include/header.php";
	include "include/connection.php";
?>	

	<div class="container">
		<h1>Trash Table Data</h1>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th>Sr#</th>
					<th>First_Name</th>
					<th>Last_Name</th>
					<th>Email</th>
					<th>Password</th>
					<th>Confirm_password</th>
					<th>Phone_Number</th>
					<th>Gender</th>
					<th>City</th>
					<th>Language</th>
					<th>Cnic</th>
					<th>DOB</th>
					<th>Date</th>
					<th>Time</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
				<?php
					$query="SELECT * FROM `registration` where status='0'";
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
					<td><?php  echo isset($data['first_name']); ?></td>
					<td><?php  echo isset($data['last_name']); ?></td>
					<td><?php  echo isset($data['email']); ?></td>
					<td><?php  echo isset($data['password']); ?></td>
					<td><?php  echo isset($data['confirm_password']); ?></td>
					<td><?php  echo isset($data['phone_number']); ?></td>
					<td><?php  echo isset($data['gender']); ?></td>
					<td><?php  echo isset($data['city']); ?></td>
					<td><?php  echo isset($data['language']); ?></td>
					<td><?php  echo isset($data['cnic']); ?></td>
					<td><?php  echo isset($data['DOB']); ?></td>
					<td><?php  echo isset($data['date']); ?></td>
					<td><?php  echo isset($data['time']); ?></td>
					<td>

						<a href="Redodata.php?id=<?php echo isset($data['id']); ?>" onclick="return confirm('Are you sure want to redo this data?') "class="btn btn-danger"><i class="far fa-repeat-alt"></i></a>

					</td>
				</tr>
				<?php
					  }
					}
				?>
			</tbody>
		</table>
	</div>