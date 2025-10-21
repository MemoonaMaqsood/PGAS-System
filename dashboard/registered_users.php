<?php
include("../include/connection.php");

$sql = "SELECT id, username, email FROM registration WHERE status='1'"; // You can add status check if needed
$result = mysqli_query($con, $sql);
?>

<h4>Registered Users</h4>
<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>User Name</th>
            <th>Email</th>
           
        </tr>
    </thead>
    <tbody>
        <?php
        $count = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$count}</td>
                    <td>{$row['username']}</td>
                    <td>{$row['email']}</td>
                    
                  </tr>";
            $count++;
        }
        ?>
    </tbody>
</table>
