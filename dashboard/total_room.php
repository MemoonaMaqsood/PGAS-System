<?php
include("../include/connection.php");

$sql = "SELECT * FROM add_room WHERE status='1'";
$result = mysqli_query($con, $sql);
?>

<h4 class="mb-4">All Rooms</h4>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Room Name</th>
            <th>Price</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Category</th>
            <th>Area</th>
            <th>Bed</th>
            <th>Bath</th>
            <th>Status</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>";
            echo "<td>{$i}</td>";
            echo "<td>{$row['room_name']}</td>";
            echo "<td>{$row['room_price']}</td>";
            echo "<td>{$row['telephone']}</td>";
            echo "<td>{$row['room_adress']}</td>";
            echo "<td>{$row['room_catagories']}</td>";
            echo "<td>{$row['room_aera']}</td>";
            echo "<td>{$row['min_bed']}</td>";
            echo "<td>{$row['min_bath']}</td>";
            echo "<td>{$row['room_status']}</td>";
            echo "<td><img src='../uploads/{$row['image']}' width='60'></td>";
            echo "</tr>";
            $i++;
        }
        ?>
    </tbody>
</table>
