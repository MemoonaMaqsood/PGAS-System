<?php
	 
	 include "../include/connection.php";
?>	
	<div class="col-lg-10">
<div class="container">
	<h1>Booking Data (Admin View)</h1>
	<table class="table table-bordered table-striped table-responsive">
		<thead>
			<tr>
				<th>Sr#</th>
				<th>Name</th>
				<th>Room</th>
				<th>CNIC</th>
				<th>Email</th>
				<th>Check-in</th>
				<th>Check-out</th>
				<th>Message</th>
				<th>Time</th>
				<th>Date</th>
				<th>Payment Method</th>
				<th>Status</th>
				<th>Proof</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php
				$query = "SELECT * FROM `booking` WHERE status='1'";
				$exe = mysqli_query($con, $query);
				if (!$exe) {
					echo "Data show query failed: " . mysqli_error($con);
				} else {
					$i = 1;
					while ($data = mysqli_fetch_array($exe)) {
			?>
			<tr>
				<td><?= $i++; ?></td>
				<td><?= $data['name']; ?></td>
				<td><?= $data['room']; ?></td>
				<td><?= $data['cnic']; ?></td>
				<td><?= $data['email']; ?></td>
				<td><?= $data['check_in']; ?></td>
				<td><?= $data['check_out']; ?></td>
				<td><?= $data['message']; ?></td>
				<td><?= $data['time']; ?></td>
				<td><?= $data['date']; ?></td>
				<td><?= $data['payment_method']; ?></td>
				<td>
					<?php if ($data['payment_status'] == 'Pending') { ?>
						<span class="badge bg-warning text-dark">Pending</span>
					<?php } else { ?>
						<span class="badge bg-success">Confirmed</span>
					<?php } ?>
				</td>
				<td>
    <?php
    $proof = $data['payment_proof'];
    $path = "../uploads/" . $proof;

    if (!empty($proof)) {
        if (file_exists($path)) {
            echo "<a href='$path' target='_blank'>
                    <img src='$path' width='60' height='60' alt='Proof'>
                  </a>";
        } else {
            echo "<span class='text-danger'>File Missing</span>";
        }
    } else {
        echo "<span class='text-muted'>No Proof</span>";
    }
    ?>
</td>

				<td>
					<a href="#" class="load-page btn btn-info" data-page="dataedit.php?id=<?= $data['id'] ?>">
						<i class="fas fa-edit"></i> Edit
					</a>
					<a href="Delete.php?id=<?= $data['id'] ?>" onclick="return confirm('Are you sure want to delete this data?')" class="btn btn-danger">
						<i class="far fa-trash-alt"></i> Delete
					</a>
				</td>
			</tr>
			<?php
					}
				}
			?>
		</tbody>
	</table>
</div>
</div>
