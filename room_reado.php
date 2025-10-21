<?php

	include"include/connection.php";

	$id=$_GET['id'];

	//delete query
	 //$delete="DELETE  FROM `reg` where id='$id' ";

	$trash="UPDATE `add_room` SET status='1' where id='$id' ";
	$exe=mysqli_query($con,$trash);
	if ($exe) {
					
		echo "<script>alert('Data has been deleted');</script>";
		header('location:all_room.php');
	}
	else
	{
		echo "you have a query error".mysqli_error($con);
	}
?>