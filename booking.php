<?php
session_start();
require 'vendor/autoload.php'; // MongoDB Connection

use MongoDB\Client;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {  // If user is not logged in
    $_SESSION['redirect_url'] = "booking.php?pg_id=" . ($_GET['pg_id'] ?? '');
    header("Location: user/login.php");
    exit();
}



$user_id = $_SESSION['user_id'];
$pg_id = $_GET['pg_id'] ?? '';

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$pgCollection = $collection->pg_room;
$bookingCollection = $collection->bookings;
$ownerCollection = $collection->owner;
$userCollection = $collection->users;
$notificationCollection = $collection->notifications; // Ensure notifications collection exists

if (!$pg_id) {
    die("PG ID is missing!");
}

// Validate PG ID format
if (!preg_match('/^[a-f\d]{24}$/i', $pg_id)) {
    die("Invalid PG ID format.");
}

try {
    $pg_object_id = new ObjectId($pg_id);
} catch (Exception $e) {
    die("Invalid PG ID: " . $e->getMessage());
}

// Check if PG exists
$pg = $pgCollection->findOne(['_id' => $pg_object_id]);
if (!$pg) {
    die("PG not found!");
}

// Validate User ID
try {
    $user_object_id = new ObjectId($_SESSION['user_id']);
} catch (Exception $e) {
    die("Invalid User ID format: " . $_SESSION['user_id']);
}

// Fetch user details
$user = $userCollection->findOne(['_id' => $user_object_id]);
if (!$user) {
    die("User not found in database!");
}

// Fetch Owner details
$owner_id = $pg['owner_id'];

try {
    $ownerObjectId = new ObjectId($owner_id);
    $owner = $ownerCollection->findOne(['_id' => $ownerObjectId]);
} catch (Exception $e) {
    $owner = $ownerCollection->findOne(['owner_id' => $owner_id]); // Fallback for string IDs
}

if (!$owner) {
    die("Owner not found!");
}

// Handle Booking Request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the user already has an active booking (Pending or Confirmed)
    $existingBooking = $bookingCollection->findOne([
        'user_id' => $user_object_id,
        'status' => ['$in' => ['Pending', 'Confirmed']] // Active bookings
    ]);

    if ($existingBooking) {
        echo "<script>alert('You already have an active booking! Complete or cancel your current booking before requesting another.'); 
        window.location.href='/user/dashboard.php';</script>";
        exit();
    }

    // Get form data
    $start_date = $_POST['start_date'] ?? '';
    $end_date = $_POST['end_date'] ?? '';

    if (!$start_date || !$end_date) {
        echo "<script>alert('Please select both Start Date and End Date.'); window.location.href='booking_pg.php?pg_id=$pg_id';</script>";
        exit();
    }

    // Convert to UTCDateTime
    $start_date_utc = new UTCDateTime(strtotime($start_date) * 1000);
    $end_date_utc = new UTCDateTime(strtotime($end_date) * 1000);

    // Ensure end date is after start date
    if (strtotime($end_date) <= strtotime($start_date)) {
        echo "<script>alert('End Date must be after Start Date.'); window.location.href='booking_pg.php?pg_id=$pg_id';</script>";
        exit();
    }

    // Insert booking into MongoDB
    $bookingData = [
        'pg_id' => $pg_object_id,
        'user_id' => $user_object_id,
        'owner_id' => $owner_id,
        'status' => 'Pending',
        'payment_status' => 'Pending',
        'start_date' => $start_date_utc,
        'end_date' => $end_date_utc,
        'created_at' => new UTCDateTime(),
    ];

    $bookingCollection->insertOne($bookingData);

    // Send notification to owner
    $notification = [
        'owner_id' => $owner_id,
        'message' => "New Booking Request for PG: " . $pg['pg_name'] . " by " . $user['name'],
        'created_at' => new UTCDateTime(),
    ];
    $notificationCollection->insertOne($notification);

    // Redirect to user dashboard with success message
    echo "<script>alert('Booking request successfully submitted! Check details in your dashboard.'); 
    window.location.href='/user/dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book PG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body { background-color: #f0f8ff; padding: 20px; }
        .container { max-width: 600px; background: white; padding: 20px; border-radius: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Book PG: <?php echo htmlspecialchars($pg['pg_name']); ?></h2>
        <p><strong>Owner:</strong> <?php echo htmlspecialchars($owner['name']); ?></p>
        <p><strong>Location:</strong> <?php echo htmlspecialchars($pg['address']); ?></p>
        <p><strong>Rent:</strong> <?php echo htmlspecialchars($pg['rent']); ?> per month</p>

        <h4 class="mt-4">User Details</h4>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($user['name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

        <h4 class="mt-4">Booking Details</h4>
        <form method="POST">
            <div class="mb-3">
                <label for="start_date" class="form-label">Start Date:</label>
                <input type="date" id="start_date" name="start_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="end_date" class="form-label">End Date:</label>
                <input type="date" id="end_date" name="end_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Request Booking</button>
        </form>
    </div>
</body>
</html>
