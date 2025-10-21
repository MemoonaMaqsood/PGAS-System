<?php
 
 $con=mysqli_connect('localhost', 'root', '', 'pgas');

 if ($con) {
 	echo '';
 }
 else
 {
 	echo "db is not connected";
 }
 ?>