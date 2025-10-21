<?php
   session_start();
   $myid=$_SESSION['myid'];
   if ($_SESSION['myid']=='')
    {
   	header('location:page-login.php');
   }
   else{

?>
<?php
	include"include/header.php";
	include"include/connection.php";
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
		
        <h2 style="margin-top: -30px; margin-left: 20px;">Contact User</h2>
		<table class="table table-bordered table-striped">
			<thead>
				<tr>
					<th scope="col">Sr#</th>
					<th scope="col">Name</th>
					<th scope="col">Email</th>
					<th scope="col">Phone_Number</th>
					<th scope="col">Message</th>
					<th scope="col">Date</th>
				    <th scope="col">Edit</th>
				    <th scope="col">Delete</th>
				</tr>
			</thead>
			<tbody>
				<?php
					 $query="SELECT * FROM `contact` where status='1'";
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
					<td><?php  echo $data['name']; ?></td>
					<td><?php  echo $data['email']; ?></td>
					<td><?php  echo $data['phone_no']; ?></td>
					<td><?php  echo $data['message']; ?></td>
					<td><?php  echo $data['date']; ?></td>
					<td>


                        <a href="contact_edit.php?id=<?php echo $data['id']; ?>" class="btn btn-primary"><i class="fa fa-pencil"></i></a></td>
                        <td><a href="contact_delete.php?id=<?php echo $data['id']; ?>"onclick="return confirm('Are you sure want to delete this data?') " class="btn btn-danger"><i class="fa fa-trash"></i></a>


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
  include 'include/footer.php';
?>
<?php
}
?>

