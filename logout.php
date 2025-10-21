<//?php 
session_start();

if (isset($_SESSION['myid'])) {
    session_unset(); // clear all session variables
    session_destroy(); // end the session
}

header('Location: page-login.php');
exit();

    


<//?php
session_start();
session_unset();    // Clear all session variables
session_destroy();  // Destroy session

header('Location: page-login.php');
exit();
?>
<?php
session_start();
session_unset();
session_destroy();

// Redirect to homepage or login page
header("Location: index.php");
exit;
