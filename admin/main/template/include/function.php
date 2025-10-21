<?php
    include"connection.php";
     $query="INSERT INTO `booking`(`name`, `room`, `cnic`, `email`, `Check_in`, `Check_out`, `message`, `time`, `date`)VALUES ('$_POST[name]', '$_POST[room]', '$_POST[cnic]','$_POST[email]','$_POST[Check_in]', '$_POST[Check_out]', '$_POST[message]', CURTIME(),CURDATE());";

     

		$exe=mysqli_query($con,$query);

		if ($exe) {
			echo "Data has been submitted to db successfully";
		}
		else
		{
			echo "Query has an error".mysqli_error($con);
		}
?>