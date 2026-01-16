<?php
session_start();
require ('../vendor/autoload.php'); 

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized access!");
}

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$bookingCollection = $collection->bookings;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_id'], $_POST['action'])) {
    $booking_id = $_POST['booking_id'];
    $action = $_POST['action'];
    $user_id = $_SESSION['user_id'];

    // Validate booking ID
    try {
        $booking_object_id = new ObjectId($booking_id);
    } catch (Exception $e) {
        die("Invalid Booking ID!");
    }

    // Fetch booking
    $booking = $bookingCollection->findOne(['_id' => $booking_object_id, 'user_id' => $user_id]);
    if (!$booking) {
        die("Booking not found or unauthorized!");
    }

    // Perform Action
    if ($action == 'cancel') {
        $bookingCollection->updateOne(
            ['_id' => $booking_object_id],
            ['$set' => ['status' => 'Cancelled']]
        );
        echo "<script>alert('Booking Cancelled Successfully!'); window.location.href='dashboard.php';</script>";
    } elseif ($action == 'delete') {
        $bookingCollection->deleteOne(['_id' => $booking_object_id]);
        echo "<script>alert('Booking Deleted Successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        die("Invalid Action!");
    }
}
?>
