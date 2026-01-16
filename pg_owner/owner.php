<?php
    include "owner_dashbord.php";
    require ('../vendor/autoload.php');


$client = new MongoDB\Client('mongodb://localhost:27017/');
$login = $client->PG;

// Collections
$room = $login->pg_room;
$booking = $login->bookings;
$notifications = $login->notifications;

// **Total Listed PGs**
$totalroom = $room->countDocuments();

// **Total Bookings**
$totalbooking = $booking->countDocuments();

// **New Bookings (Pending)**
$newBookings = $booking->countDocuments(['status' => 'Pending']);

// **Confirmed Bookings**
$confirmedBookings = $booking->countDocuments(['status' => 'Confirmed']);

// **Not Confirmed Bookings (Rejected/Pending)**
$notConfirmedBookings = $booking->countDocuments([
    'status' => ['$in' => ['Rejected', 'Pending']]
]);
?>

<!-- Main Content -->
<main class="col-md-10 content">
    <div class="row">
        <div class="col-md-6">
            <div class="card card-custom bg-success">
                <h4>Total Listed PG</h4>
                <p><?php echo $totalroom; ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom bg-primary">
                <h4>Total Booking</h4>
                <p><?php echo $totalbooking; ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom bg-danger">
                <h4>New Booking</h4>
                <p><?php echo $newBookings; ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom bg-secondary">
                <h4>Confirmed Booking</h4>
                <p><?php echo $confirmedBookings; ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-custom bg-primary">
                <h4>Not Confirmed Booking</h4>
                <p><?php echo $notConfirmedBookings; ?></p>
            </div>
        </div>
    </div>
</main>
