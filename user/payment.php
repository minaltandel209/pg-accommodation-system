<?php
session_start();
require ('../vendor/autoload.php'); 

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['booking_id'])) {
    die("Invalid request!");
}

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$bookingCollection = $collection->bookings;
$pgCollection = $collection->pg_room;
$userCollection = $collection->users;

$booking_id = $_GET['booking_id'];

try {
    $booking_object_id = new ObjectId($booking_id);
} catch (Exception $e) {
    die("Invalid Booking ID!");
}

// Fetch booking details
$booking = $bookingCollection->findOne(['_id' => $booking_object_id]);
if (!$booking) {
    die("Booking not found!");
}

// Fetch PG details
$pg = $pgCollection->findOne(['_id' => new ObjectId($booking['pg_id'])]);

// Handle Payment Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $payment_method = $_POST['payment_method'];

    // Simulating Payment Success
    $payment_status = 'Paid';

    // Update Payment Status in MongoDB
    $bookingCollection->updateOne(
        ['_id' => $booking_object_id],
        ['$set' => ['payment_status' => $payment_status, 'payment_method' => $payment_method]]
    );

    // Fetch PG Owner details
    $owner = $userCollection->findOne(['_id' => new ObjectId($pg['owner_id'])]);

    // Notify Owner (Simulated)
    $_SESSION['payment_message'] = "Payment received for PG: " . $pg['pg_name'];

    echo "<script>alert('Payment Successful! Owner Notified.'); window.location.href='dashboard.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Make Payment</h2>
        
        <form method="POST" class="mt-4">
            <div class="mb-3">
                <label for="payment_method" class="form-label">Select Payment Method:</label>
                <select name="payment_method" class="form-control" required>
                    <option value="UPI">UPI</option>
                    <option value="Credit/Debit Card">Credit/Debit Card</option>
                    <option value="Net Banking">Net Banking</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Pay Now</button>
            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
