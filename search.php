<?php
if (session_status() == PHP_SESSION_NONE) { session_start(); }
include "include/connection.php"; // DB connection

$query = isset($_GET['query']) ? strtolower(trim($_GET['query'])) : '';

// Static Page Matching
$pages = [
    'home' => 'index.php',
    'about' => 'about.php',
    'room' => 'All Rooms.php',
    'rooms' => 'All Rooms.php',
    'categories' => 'Catagories.php',
    'services' => 'all_services.php',
    'contact' => 'contact.php',
];

foreach ($pages as $keyword => $link) {
    if (strpos($query, $keyword) !== false) {
        header("Location: $link");
        exit;
    }
}

// Dynamic Room Search
$stmt = $conn->prepare("SELECT * FROM rooms WHERE room_title LIKE ?");
$searchParam = "%" . $query . "%";
$stmt->bind_param("s", $searchParam);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="assets/css/bootstrap-4.3.1.min.css">
</head>
<body class="container py-5">
    <h3 class="mb-4">Search Results for "<span class="text-primary"><?php echo htmlspecialchars($query); ?></span>"</h3>

    <?php if ($result->num_rows > 0): ?>
        <div class="row">
            <?php while ($room = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="uploads/<?php echo $room['room_image']; ?>" class="card-img-top" alt="Room Image">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $room['room_title']; ?></h5>
                            <p class="card-text"><?php echo substr($room['room_description'], 0, 100) . '...'; ?></p>
                            <a href="room_detail.php?id=<?php echo $room['id']; ?>" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No results found.</div>
        <a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>
    <?php endif; ?>
</body>
</html>
