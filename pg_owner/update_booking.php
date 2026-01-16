<?php
session_start();
require ('../vendor/autoload.php'); 

use MongoDB\Client;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

if (!isset($_SESSION['owner_id'])) {
    die("Unauthorized access!");
}

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$bookingCollection = $collection->bookings;
$notificationCollection = $collection->notifications;
$pgCollection = $collection->pg_room;

// Owner can only update bookings of his PG
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];
    $owner_id = $_SESSION['owner_id'];

    // Validate booking ID
    try {
        $booking_object_id = new ObjectId($booking_id);
    } catch (Exception $e) {
        die("Invalid Booking ID!");
    }

    // Fetch booking
    $booking = $bookingCollection->findOne(['_id' => $booking_object_id]);
    if (!$booking) {
        die("Booking not found!");
    }

    // Ensure the owner has the right to update this booking
    $pg = $pgCollection->findOne(['_id' => new ObjectId($booking['pg_id']), 'owner_id' => $owner_id]);
    if (!$pg) {
        die("You do not have permission to update this booking!");
    }

    // Update status
    if ($action == 'accept') {
        $new_status = "Confirmed";
    } elseif ($action == 'reject') {
        $new_status = "Rejected";
    } else {
        die("Invalid Action!");
    }

    $bookingCollection->updateOne(
        ['_id' => $booking_object_id],
        ['$set' => ['status' => $new_status]]
    );

    // Send Notification to User
    $notificationCollection->insertOne([
        'user_id' => $booking['user_id'],
        'message' => "Your booking request has been $new_status.",
        'created_at' => new UTCDateTime(),
    ]);

    echo "<script>alert('Booking $new_status successfully!'); window.location.href='/user/dashboard.php';</script>";
}
?>
