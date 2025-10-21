<!--alert message display in php-->
<?php
 
 $con=mysqli_connect('localhost', 'root', '', 'pgac');

 if ($con) {
 	echo '';
 }
 else
 {
 	echo "db is not connected";
 }
 ?>