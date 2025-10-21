<?php
include("../include/connection.php");

// Fetch only reserved rooms
$sql = "SELECT * FROM add_room WHERE room_status = 'Reserved' AND status = '1'";
$result = mysqli_query($con, $sql);
?>

<div class="container mt-4">
    <h4 class="text-center mb-4">Reserved Rooms</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Room Name</th>
                    <th>Price</th>
                    <th>Telephone</th>
                    <th>Address</th>
                    <th>Status</th>
                    <th>Category</th>
                    <th>Area</th>
                    <th>Facilities</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $count = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $imagePath = "../uploads/" . $row['image'];
                    echo "<tr>";
                    echo "<td>{$count}</td>";
                    echo "<td><img src='$imagePath' width='80' height='60' style='object-fit:cover; border-radius:4px;' alt='Room Image'></td>";
                    echo "<td>{$row['room_name']}</td>";
                    echo "<td>{$row['room_price']}</td>";
                    echo "<td>{$row['telephone']}</td>";
                    echo "<td>{$row['room_adress']}</td>";
                    echo "<td><span class='badge bg-warning text-dark'>{$row['room_status']}</span></td>";
                    echo "<td>{$row['room_catagories']}</td>";
                    echo "<td>{$row['room_aera']}</td>";
                    echo "<td>{$row['facilities']}</td>";
                    echo "</tr>";
                    $count++;
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
