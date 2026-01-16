<?php
session_start();
require ('../vendor/autoload.php'); 

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$bookingCollection = $collection->bookings;
$pgCollection = $collection->pg_room;

if (!isset($_GET['booking_id'])) {
    die("Invalid request!");
}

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

// Handle actions (update, cancel, delete)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['update'])) {
        $new_checkin_date = $_POST['checkin_date'];
        
        $bookingCollection->updateOne(
            ['_id' => $booking_object_id],
            ['$set' => [
                'checkin_date' => new MongoDB\BSON\UTCDateTime(strtotime($new_checkin_date) * 1000)
            ]]
        );
        
        echo "<script>alert('Check-in Date Updated!'); window.location.href='dashboard.php';</script>";
    } 
    
    elseif (isset($_POST['cancel'])) {
        $bookingCollection->updateOne(
            ['_id' => $booking_object_id],
            ['$set' => ['status' => 'Cancelled']]
        );

        echo "<script>alert('Booking Cancelled!'); window.location.href='dashboard.php';</script>";
    } 
    
    elseif (isset($_POST['delete'])) {
        $bookingCollection->deleteOne(['_id' => $booking_object_id]);

        echo "<script>alert('Booking Deleted!'); window.location.href='dashboard.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Booking</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Booking Details</h2>
        <table class="table table-bordered">
            <tr><th>Booking ID</th><td><?php echo $booking['_id']; ?></td></tr>
            <tr><th>PG Name</th><td><?php echo $pg['pg_name']; ?></td></tr>
            <tr><th>Booking Date</th><td><?php echo date('Y-m-d', $booking['start_date']->toDateTime()->getTimestamp()); ?></td></tr>
            
            <!-- Editable Check-in Date -->
            <tr>
                <th>Check-in Date</th>
                <td>
                    <form method="POST">
                        <input type="date" name="checkin_date" value="<?php echo date('Y-m-d', $booking['end_date']->toDateTime()->getTimestamp()); ?>" required class="form-control">
                        <button type="submit" name="update" class="btn btn-warning mt-2">Update Date</button>
                    </form>
                </td>
            </tr>

            <tr><th>Payment Status</th><td><?php echo $booking['payment_status']; ?></td></tr>
            <tr><th>Status</th><td><?php echo $booking['status']; ?></td></tr>
        </table>

        <!-- Cancel & Delete Booking Buttons -->
        <form method="POST" class="mt-3">
            <button type="submit" name="cancel" class="btn btn-danger">Cancel Booking</button>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>
</html>
