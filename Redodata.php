 <?php 

	include"include/connection.php";

	$id=$_GET['id'];


	 $delete="DELETE  FROM `registration` where id='$id' ";

	$trash="UPDATE `registration` SET status='1' where id='$id' ";
	$exe=mysqli_query($con,$trash);
	if ($exe) {
					
		echo "<script>alert('Data has been deleted');</script>";
		header('location:data.php');
	}
	else
	{
		echo "you have a query error".mysqli_error($con);
	}
?> 