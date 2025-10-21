<?php
include("../include/connection.php");

$query = "SELECT * FROM booking ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>

<div class="container mt-4">
    <h4 class="text-center mb-4">Total Bookings</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>CNIC</th>
                    <th>Email</th>
                    
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Message</th>
                    <th>Booking Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>{$i}</td>";
                    echo "<td>{$row['name']}</td>";
                    echo "<td>{$row['cnic']}</td>";
                    echo "<td>{$row['email']}</td>";
                   
                     echo "<td>{$row['check_in']}</td>";
                    echo "<td>{$row['check_out']}</td>";
                    echo "<td>{$row['message']}</td>";
                    echo "<td>{$row['time']}</td>";
                    echo "</tr>";
                    $i++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
