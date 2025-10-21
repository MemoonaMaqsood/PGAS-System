<?php
if (isset($_GET['redirect']) && $_GET['redirect'] === 'page' && isset($_GET['id'])) {
    $redirect_url = 'page.php?id=' . $_GET['id'];
    header("Location: $redirect_url");
    exit;
}

// Assuming this file is located at /pgas/dashboard/users.php or similar
// Adjust include paths if necessary based on your file structure
include "include/connection.php";
session_start();

// Basic session check for unauthorized access
if (!isset($_SESSION['myid'])) {
    // If not logged in, redirect to login page (adjust path if needed)
    header("Location: ../page-login.php");
    exit();
}

// Fetch registered user data
// IMPORTANT: Your query for registration table is missing 'registration_date' column.
// Make sure 'registration_date' column exists in your 'registration' table
// or remove it from the SELECT and table header if it's not present.
$query = "SELECT id, username, email,  status FROM registration WHERE status = '1' "; // Added registration_date back
$result = mysqli_query($con, $query);

// Check for query errors
if (!$result) {
    die("Database query failed: " . mysqli_error($con));
}

?>

<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm mb-4"> <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="card-title text-white mb-0">Registered Users</h4> <a href="#" class="load-page btn btn-light btn-sm" data-page="add_user.php"> <i class="fas fa-user-plus me-1"></i> Add New User </a>
                </div>
                <div class="card-body p-4"> <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-align-middle table-hover text-center" id="usersTable">
                            <thead class="bg-light"> <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">Username</th>
                                    <th class="text-center">Email</th>
                                    
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $count = 1;
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                ?>
                                <tr>
                                    <td><?= $count++ ?></td>
                                    <td><?= htmlspecialchars($row['username']) ?></td>
                                    <td><?= htmlspecialchars($row['email']) ?></td>
                                    
                                    <td>
                                        <?php
                                        // Display status badge
                                        if ($row['status'] == '1') {
                                            echo '<span class="badge bg-success">Active</span>'; // Changed badge-success to bg-success for Bootstrap 5
                                        } else {
                                            echo '<span class="badge bg-danger">Inactive</span>'; // Changed badge-danger to bg-danger for Bootstrap 5
                                        }
                                        ?>
                                    </td>
                                    <td class="text-nowrap"> <a href="#" class="load-page btn btn-info btn-sm me-2"
                                           data-page="user_edit.php?id=<?= htmlspecialchars($row['id']) ?>"
                                           title="Edit User">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <a href="#" class="delete-user-btn btn btn-danger btn-sm"
                                           data-id="<?= htmlspecialchars($row['id']) ?>"
                                           title="Delete User">
                                            <i class="fas fa-trash-alt"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                    echo '<tr><td colspan="6" class="text-center py-4">No registered users found.</td></tr>'; // Added py-4 for vertical padding
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
mysqli_free_result($result); // Free result set
mysqli_close($con); // Close database connection
?>