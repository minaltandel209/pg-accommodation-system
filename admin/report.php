<?php

require ('../vendor/autoload.php');
use MongoDB\Client;

$client = new Client("mongodb://localhost:27017");
$database = $client->PG;
$pgRooms = $database->pg_room;
$bookings = $database->bookings;
$users = $database->users;
$owners = $database->owner;

// Fetch Data
$pgRoomsData = $pgRooms->find();
$bookingsData = $bookings->find();
$usersData = $users->find();
$owners_Count=$owners->find();
$ownersCount = $owners->countDocuments();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Full PG System Report</title>
    <style>
        /* General Page Styling */
body {
    font-family: Arial, sans-serif;
    margin: 20px;
    padding: 20px;
    background-color: #f9f9f9;
}

/* Heading Styles */
h2 {
    text-align: center;
    color: #333;
    border-bottom: 3px solid #007BFF;
    padding-bottom: 10px;
}

h3 {
    color: #007BFF;
    margin-top: 20px;
}

/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
    background: #fff;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

th {
    background-color: #007BFF;
    color: white;
}

/* Alternate Row Colors */
tr:nth-child(even) {
    background-color: #f2f2f2;
}

/* Highlight Row on Hover */
tr:hover {
    background-color: #d1ecf1;
}

/* Responsive Table */
@media screen and (max-width: 768px) {
    table {
        font-size: 14px;
    }

    th, td {
        padding: 8px;
    }
}

    </style>
</head>
<body class="container mt-4">

    <h2>PG Accommodation System Report</h2>

    <!-- PG Rooms Table -->
    <h3>PG Rooms</h3>
    <table>
        <tr>
            <th>PG Name</th>
            <th>City</th>
            <th>Rent</th>
            <th>Owner ID</th>
        </tr>
        <?php foreach ($pgRoomsData as $pg): ?>
            <tr>
                <td><?php echo $pg['pg_name']; ?></td>
                <td><?php echo $pg['city']; ?></td>
                <td>₹<?php echo number_format($pg['rent']); ?></td>
                <td><?php echo $pg['owner_id']; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- Total Owners -->
    <h3>Total PG Owners: <?php echo $ownersCount; ?></h3>

    <!-- Users Table -->
    <h3>Users</h3>
    <table>
        <tr>
            <th>User ID</th>
            <th>Name</th>
            <th>Email</th>
        </tr>
        <?php foreach ($usersData as $user): ?>
            <tr>
                <td><?php echo $user['_id']; ?></td>
                <td><?php echo $user['name'] ?? 'N/A'; ?></td>
                <td><?php echo $user['email'] ?? 'N/A'; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <h3>Owner</h3>
    <table>
        <tr>
            <th>owner ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone No</th>
        </tr>
        <?php foreach ($owners_Count as $owner): ?>
            <tr>
                <td><?php echo $owner['_id']; ?></td>
                <td><?php echo $owner['name'] ?? 'N/A'; ?></td>
                <td><?php echo $owner['email'] ?? 'N/A'; ?></td>
          
                <td><?php echo $owner['phone'] ?? 'N/A'; ?></td>
                </tr>
        <?php endforeach; ?>
    </table>

    <!-- Booking Table -->
    <h3>Bookings</h3>
    <table>
        <tr>
            <th>PG ID</th>
            <th>User ID</th>
            <th>Status</th>
            <th>Payment Status</th>
            <th>Start Date</th>
            <th>End Date</th>
        </tr>
        <?php foreach ($bookingsData as $booking): ?>
            <tr>
                <td><?php echo $booking['pg_id']; ?></td>
                <td><?php echo $booking['user_id']; ?></td>
                <td><?php echo $booking['status']; ?></td>
                <td><?php echo $booking['payment_status']; ?></td>
                <td><?php echo date('d-M-Y', strtotime($booking['start_date'])); ?></td>
                <td><?php echo date('d-M-Y', strtotime($booking['end_date'])); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
