<?php
include("../include/connection.php");

// Fetch only available rooms
$query = "SELECT * FROM add_room WHERE room_status='Available'";
$result = mysqli_query($con, $query);
?>

<h4 class="mb-4 text-primary">Available Rooms</h4>

<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Room Name</th>
                <th>Price</th>
                <th>Address</th>
                <th>Area</th>
                <th>Category</th>
                <th>Beds</th>
                <th>Baths</th>
                <th>Status</th>
                <th>Image</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['room_name'] ?></td>
                    <td><?= $row['room_price'] ?></td>
                    <td><?= $row['room_adress'] ?></td>
                    <td><?= $row['room_aera'] ?></td>
                    <td><?= $row['room_catagories'] ?></td>
                    <td><?= $row['min_bed'] ?></td>
                    <td><?= $row['min_bath'] ?></td>
                    <td><?= $row['room_status'] ?></td>
                    <td>
                        <?php if (!empty($row['image'])): ?>
                            <img src="../uploads/<?= $row['image'] ?>" width="70">
                        <?php else: ?>
                            No Image
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
