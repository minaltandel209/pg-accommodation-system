<?php
session_start();
require ('../vendor/autoload.php'); 

use MongoDB\Client;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

if (!isset($_SESSION['owner_id'])) {  
    header("Location: owner/login.php");
    exit();
}

$owner_id = $_SESSION['owner_id'];

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$bookingCollection = $collection->bookings;
$userCollection = $collection->users;
$pgCollection = $collection->pg_room;

// 🔹 Fetch PGs owned by this owner
$pgs = $pgCollection->find(['owner_id' => $owner_id])->toArray();
$pg_ids = array_map(fn($pg) => $pg['_id'], $pgs); // Extract PG IDs

// 🔹 Fetch only bookings for these PGs
$bookings = $bookingCollection->find([
    'pg_id' => ['$in' => $pg_ids] // Filter bookings where PG ID matches
]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body style="background-color:aliceblue;">
    <div class="container mt-5">
        <h2 class="text-center">Your PG Bookings</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>User Name</th>
                    <th>PG Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <?php 
                        $user = $userCollection->findOne(['_id' => new ObjectId($booking['user_id'])]);
                        $pg = $pgCollection->findOne(['_id' => new ObjectId($booking['pg_id'])]);
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['name']); ?></td>
                        <td><?php echo htmlspecialchars($pg['pg_name']); ?></td>
                        <td><?php echo date('Y-m-d', $booking['start_date']->toDateTime()->getTimestamp()); ?></td>
                        <td><?php echo date('Y-m-d', $booking['end_date']->toDateTime()->getTimestamp()); ?></td>
                        <td><?php echo htmlspecialchars($booking['status']); ?></td>
                        <td>
                            <?php if ($booking['status'] == 'Pending'): ?>
                                <form method="POST" action="update_booking.php">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['_id']; ?>">
                                    <button type="submit" name="action" value="accept" class="btn btn-success">Accept</button>
                                    <button type="submit" name="action" value="reject" class="btn btn-danger">Reject</button>
                                </form>
                            <?php else: ?>
                                <?php echo $booking['status']; ?>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
