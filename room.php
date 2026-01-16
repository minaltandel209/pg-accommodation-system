<?php
// Check if the file is accessed as the home page
$is_home_page = basename($_SERVER['PHP_SELF']) == "home.php";

// Include header only if not home page
if (!$is_home_page) {
    include "include/header.php";
}

require 'vendor/autoload.php'; // Include MongoDB PHP library
$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG;
$pg = $collection->pg_room; 
$pgs = $pg->find();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PG Listings</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- External CSS -->
   
</head>
<body>
<div class="title-container">
        <h2 class="section-title">ROOM LISTINGS</h2>
    </div>

    <div class="pg-container">

        <?php foreach ($pgs as $pg) { ?>
            <div class="pg-card">
                <div class="pg-image">
                    <img src="<?php echo 'uploads/' . basename($pg['image']); ?>" alt="PG Image">
                </div>
                <div class="pg-details">
                    <form method="GET">
                    <h2><?php echo htmlspecialchars($pg['pg_name']); ?></h2>
                    <p><?php echo htmlspecialchars($pg['address']); ?></p>
                    <p class="price">₹ <?php echo number_format($pg['rent']); ?>/month onwards</p>
                    <a href="room_details.php?pid=<?php echo $pg['_id']; ?>" class="details-btn">View Details</a>
                    </form>
                      </div>
            </div>
        <?php } ?>
    </div>

</body>
</html>

<?php
// Include footer only if not home page
if (!$is_home_page) {
    include "include/footer.php";
}
?>
