<?php
session_start();
include 'user_header.php';
require ('../vendor/autoload.php'); // MongoDB Connection

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$userCollection = $collection->users;
$bookingCollection = $collection->bookings;
$pgCollection = $collection->pg_room;
$paymentCollection = $collection->payments;

// Fetch user details
try {
    $user_object_id = new ObjectId($user_id);
    $user = $userCollection->findOne(['_id' => $user_object_id]);

    if (!$user) {
        die("User not found!");
    }
} catch (Exception $e) {
    die("Invalid User ID!");
}

// Fetch user bookings
$bookings = $bookingCollection->find(['user_id' => $user_object_id])->toArray();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f0f8ff; }
        .container { display: flex; flex-direction: column; align-items: center; }
        .hero-section { background: url('background.jpg') center/cover no-repeat; height: 200px; color: white; display: flex; align-items: center; justify-content: center; }
        .table { background: white; border-radius: 10px; overflow: hidden; }
    </style>
</head>
<body>

 

    <!-- Hero Section -->
    <div class="container mt-4">
        <div class="hero-section">
        <h1 style="text-decoration: double"; >My Bookings</h1>
        </div>
  

    <!-- Booking Details Table -->
    
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Booking ID</th>
                    <th>PG Name</th>
                    <th>Booking Date</th>
                    <th>Check-in Date</th>
                    <th>Payment Status</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($bookings) == 0): ?>
                    <tr><td colspan="8">No bookings found!</td></tr>
                <?php else: 
                    $i = 1;
                    foreach ($bookings as $booking):
                        $pg = $pgCollection->findOne(['_id' => $booking['pg_id']]);
                        $payment = $paymentCollection->findOne(['booking_id' => $booking['_id']]);
                        $payment_status = $payment ? $payment['status'] : 'Pending';
                ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td><?= $booking['_id']; ?></td>
                    <td><?= htmlspecialchars($pg['pg_name'] ?? 'N/A'); ?></td>
                    <td><?= date('d-M-Y', $booking['created_at']->toDateTime()->getTimestamp()); ?></td>
                    <td><?= date('d-M-Y', $booking['end_date']->toDateTime()->getTimestamp()); ?></td>
                    <td><?= htmlspecialchars($payment_status); ?></td>
                    <td><?= htmlspecialchars($booking['status']); ?></td>
                    <td>
    <a href="view_booking.php?booking_id=<?php echo $booking['_id']; ?>" class="btn btn-primary">View</a>
    <?php if ($booking['payment_status'] == 'Pending') { ?>
        
    <?php } else { ?>
        <button class="btn btn-secondary" disabled>Paid</button>
    <?php } ?>
</td>

                </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
