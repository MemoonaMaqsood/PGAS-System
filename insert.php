<?php  
	include "include/connection.php";

	$query="INSERT INTO `contact`(`name`, `email`, `phone_no`, `message`, `date`, `time`) VALUES('$_POST[name]','$_POST[email]','$_POST[phone]','$_POST[message]',CURDATE(),CURTIME());";

	$exe=mysqli_query($con,$query);

		if ($exe) {
			echo "Data has been submitted to db successfully";
		}
		else
		{
			echo "Query has an error".mysqli_error($con);
		}
?>