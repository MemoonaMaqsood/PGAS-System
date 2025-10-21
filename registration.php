<//form class="form-group" method="post" action="include/function.php" enctype="multipart/form-data">
    <!-- Existing Fields (same as before)
    <!-- ... Name, Room, CNIC, Email, Check-in, Check-out, Message -->

    <!-- 👇 Payment Method -
    <div class="row">
        <div class="col-2" style="margin-top: 25px;">
            <label for="payment_method">Payment Method:</label>
        </div>
        <div class="input1 col-8">
            <select class="form-control" name="payment_method" id="payment_method" required>
                <option value="">-- Select Payment Method --</option>
                <option value="Cash on Arrival">Cash on Arrival</option>
                <option value="JazzCash">JazzCash</option>
                <option value="EasyPaisa">EasyPaisa</option>
            </select>
        </div>
    </div>

    <!-- 👇 Instructions will show here -
    <div class="row" id="payment_instructions" style="display: none;">
        <div class="col-2" style="margin-top: 25px;">
            <label></label>
        </div>
        <div class="input1 col-8 text-info">
            <span id="instruction_text"></span>
        </div>
    </div>

    <!-- 👇 Payment Screenshot Upload --
    <div class="row" id="proof_row" style="display: none;">
        <div class="col-2" style="margin-top: 25px;">
            <label for="payment_proof">Upload Screenshot:</label>
        </div>
        <div class="input1 col-8">
            <input type="file" name="payment_proof" accept="image/*" class="form-control">
        </div>
    </div>

    <!-- Submit Button (unchanged) --
    <button type="submit" name="send" class="btn btn-outline-info" style="margin-left: 30%; margin-top: 3px; width: 300px">Book Now</button>
</form>
