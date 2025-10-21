<?php
include "include/header.php";
include "include/connection.php";

// Get room ID from URL
$id = $_GET['id'] ?? null;

// Fetch room details
$query = "SELECT * FROM `add_room` WHERE id = '$id'";
$show = mysqli_query($con, $query);
$data = mysqli_fetch_array($show);
?>
<div class="container mt-5">
    <h2 class="text-center"><?php echo $data['room_name']; ?></h2>
    <div class="row mt-4">
        <div class="col-md-6">
            <img src="room images/<?php echo $data['image']; ?>" class="img-fluid rounded shadow" alt="Room Image">
        </div>
        <div class="col-md-6">
            <table class="table table-bordered">
                <tr><th>Rent</th><td><?php echo $data['room_price']; ?></td></tr>
                <tr><th>Min Beds</th><td><?php echo $data['min_bed']; ?></td></tr>
                <tr><th>Min Baths</th><td><?php echo $data['min_bath']; ?></td></tr>
                <tr><th>Area</th><td><?php echo $data['room_aera']; ?></td></tr>
                <tr><th>Address</th><td><?php echo $data['room_adress']; ?></td></tr>
                <tr><th>Facilities</th><td><?php echo $data['facilities']; ?></td></tr>
            </table>
        </div>
    </div>
</div>

<hr>

<!-- Booking Form -->
<div class="container mt-5">
    <h3 class="text-center">Book This Room</h3>
    <form method="post" action="include/function.php" enctype="multipart/form-data">
        <div class="row mt-4">
            <div class="col-md-6">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Room Type:</label>
                <select name="room" class="form-control" required>
                    <option value="">Select Room</option>
                    <option value="Normal Room">Normal Room</option>
                    <option value="Executive Room">Executive Room</option>
                    <option value="Furnished Room">Furnished Room</option>
                    <option value="Modern Room">Modern Room</option>
                    <option value="Shared Room">Shared Room</option>
                    <option value="Standard Room">Standard Room</option>
                </select>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label>CNIC:</label>
                <input type="cnic" name="cnic" placeholder="12345-6789012-3" class="form-control" required pattern="\d{5}-\d{7}-\d{1}">
            </div>
            <div class="col-md-6">
                <label>Email:</label>
                <input type="email" name="email" placeholder="@gmail.com" class="form-control" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <label>Check In:</label>
                <input type="date" name="check_in" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label>Check Out:</label>
                <input type="date" name="check_out" class="form-control" required>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-12">
                <label>Message:</label>
                <textarea name="message" rows="4" class="form-control" required></textarea>
            </div>
        </div>

        <!-- 👇 Payment Method -->
        <div class="row mt-3">
            <div class="col-md-6">
                <label>Payment Method:</label>
                <select name="payment_method" id="payment_method" class="form-control" required>
                    <option value="">Select Method</option>
                    
                    <option value="JazzCash">JazzCash</option>
                    <option value="EasyPaisa">EasyPaisa</option>
                </select>
            </div>
            <div class="col-md-6" id="payment_instructions" style="display: none;">
                <label>Instructions:</label>
                <div class="form-control text-info" id="instruction_text"></div>
            </div>
        </div>

        <!-- 👇 Payment Proof Upload -->
        <div class="row mt-3" id="proof_upload_row" style="display: none;">
    <div class="col-md-12">
        <label class="form-label">Upload Screenshot of Payment:</label>
        <input type="file" name="payment_proof" class="form-control" accept="image/*">
        <small class="text-muted">Only JPG, PNG allowed.</small>
    </div>
</div>


        <!-- 👇 Submit Button -->
        <div class="text-center mt-4">
            <button type="submit" name="send" class="btn btn-primary px-5">Book Now</button>
        </div>
    </form>
</div>

<!-- 👇 JS to control instructions -->


<!-- JavaScript validation -->
<script>
function valid() {
    var name = document.getElementById('name').value.trim();
    const msg = document.getElementById('msg');
    msg.innerHTML = "";

    if (name.toLowerCase() === 'abc' || name.toLowerCase() === 'xyz') {
        msg.innerHTML = "<font color='red'>Invalid name entered</font>";
        return false;
    }

    const method = document.getElementById('payment_method').value;
    if (method === "") {
        alert("Please select a payment method.");
        return false;
    }

    // Optional: If payment proof is required, ensure it's uploaded
    const proofRow = document.getElementById('proof_upload_row');
    if (proofRow && proofRow.style.display !== 'none') {
        const fileInput = document.querySelector('input[name="payment_proof"]');
        if (!fileInput.files.length) {
            alert("Please upload your payment screenshot.");
            return false;
        }
    }

    return true;
}

// Handle dynamic instructions
document.addEventListener('DOMContentLoaded', function () {
    const paymentSelect = document.getElementById('payment_method');
    const instructionBox = document.getElementById('payment_instructions');
    const proofUpload = document.getElementById('proof_upload_row');
    const instructionText = document.getElementById('instruction_text');

    paymentSelect.addEventListener('change', function () {
        const method = this.value;
        instructionBox.style.display = 'none';
        proofUpload.style.display = 'none';
        instructionText.innerHTML = "";

        if (method === 'JazzCash') {
            instructionBox.style.display = 'block';
            proofUpload.style.display = 'block';
            instructionText.innerHTML = "Send your payment to <strong>0312-XXXXXXX</strong> via JazzCash.";
        } else if (method === 'EasyPaisa') {
            instructionBox.style.display = 'block';
            proofUpload.style.display = 'block';
            instructionText.innerHTML = "Send your payment to <strong>0345-YYYYYYY</strong> via EasyPaisa.";
        }
    });
});
</script>




<?php include "include/footer.php"; ?>
