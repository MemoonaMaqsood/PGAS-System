<?php
session_start();
include "include/connection.php";

if (!isset($_SESSION['myid']) || $_SESSION['myid'] == '') {
    header('location:page-login.php');
    exit;
}

$id = $_GET['id'];
$query = "SELECT * FROM `contact` WHERE id='$id'";
$exe = mysqli_query($con, $query);
if (!$exe) {
    echo "Data show query is not working: " . mysqli_error($con);
    exit;
}
$data = mysqli_fetch_array($exe);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_no = $_POST['phone_no'];
    $message = $_POST['message'];

    $update = "UPDATE `contact` SET `name`='$name', `email`='$email', `phone_no`='$phone_no', `message`='$message' WHERE id='$id'";
    $exe = mysqli_query($con, $update);
    if ($exe) {
        header('location:contact.php'); // Redirect back to the contact list
        exit;
    } else {
        echo "You've a query error: " . mysqli_error($con);
    }
}

include "include/header.php";
?>

<!--**********************************
    Content body start
***********************************-->
<div class="content-body">
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="breadcrumb-range-picker"></div>
        </div>
        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex"></div>
    </div>

    <div class="container">
        <h1 style="text-align: center; margin-top: 10px;">Edit Contact Form</h1>
        <div class="jumbotron">
            <form class="form-group" method="post">
                <!-- Name -->
                <label for="name" style="margin-left: 5px;"><b>Name:</b></label>
                <input class="form-control" type="text" name="name" value="<?php echo $data['name']; ?>" required="" placeholder="Enter your name">

                <!-- Email -->
                <label for="email" style="margin-left: 5px;"><b>Email:</b></label>
                <input class="form-control" type="email" name="email" value="<?php echo $data['email']; ?>" required="" placeholder="Enter your email">

                <!-- Phone Number -->
                <label for="phone_no" style="margin-left: 5px;"><b>Phone Number:</b></label>
                <input class="form-control" type="text" name="phone_no" value="<?php echo $data['phone_no']; ?>" required="" placeholder="Enter your number">

                <!-- Message -->
                <label for="message" style="margin-left: 5px;"><b>Message:</b></label>
                <textarea name="message" class="form-control" cols="30" rows="5" placeholder="Your message" required><?php echo $data['message']; ?></textarea><br>

                <button class="btn btn-primary btn-block" type="submit" name="send">Update</button>
            </form>
        </div>
    </div>
</div>

<?php include "include/footer.php"; ?>
