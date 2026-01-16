<?php
session_start();
require ('../vendor/autoload.php'); // MongoDB Connection

use MongoDB\Client;
$client = new Client("mongodb://localhost:27017");
$noti = $client->PG;
// Debugging: Check if session is set
if (!isset($_SESSION['owner_username'])) {
    $_SESSION['owner_username'] = "owner"; // Default value (avoid this if possible)
}
// Fetch notifications from MongoDB
$owner_username = $_SESSION['owner_username'];
$collection = $noti->notifications; // MongoDB notifications collection

$notifications = $collection->find(
    ['owner' => $owner_username],
    [
        'sort' => ['timestamp' => -1], // Sort by latest
        'limit' => 5, // Show latest 5
    ]
);

$notification_count = $collection->countDocuments([
    'owner' => $owner_username,
    'status' => 'unread'
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(to right, rgb(114, 156, 191), #c9d6ff);
        }
        .sidebar {
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .content {
            padding: 20px;
        }
        .card-custom {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-block: 20px;
        }
        .notification-bell {
            position: relative;
            cursor: pointer;
        }
        .notification-bell .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: red;
            color: white;
            border-radius: 50%;
            padding: 5px 8px;
            font-size: 12px;
        }
        /* Sidebar Styling */
.sidebar {
    height: 200vh;
    background: #2c3e50;
    color: white;
    padding-top: 20px;
}

/* Sidebar Links */
.sidebar a {
    color: white;
    text-decoration: none;
    padding: 10px;
    display: block;
}

.sidebar a:hover {
    background: #34495e;
}

/* Dropdown Button */
.nav-item .dropdown-toggle {
    background: none;
    border: none;
    color:rgb(50, 151, 85);
    padding: 10px;
    width: 100%;
    text-align: left;
}

/* Dropdown Menu */
.sidebar .dropdown-menu {
    background: #34495e;
    border: none;
    padding: 0;
   
}

.sidebar .dropdown-menu .dropdown-item {
    color: white;
    padding: 10px 20px;
}

.sidebar .dropdown-menu .dropdown-item:hover {
    background: #1abc9c;
}

    </style>
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark px-3">
        <div class="container-fluid d-flex justify-content-between">
            <span class="navbar-brand mb-0 h1">Owner Dashboard</span>
            <div class="d-flex align-items-center">
            <span class="navbar-text" style="color: white;">
    Welcome, <?php echo isset($_SESSION['owner_username']) ? $_SESSION['owner_username'] : "owner";  ?> !
</span></div>

            <div class="d-flex align-items-center">
                <!-- Notification Dropdown -->
                <div class="dropdown me-3">
                    <button class="btn btn-light position-relative notification-bell" id="notificationDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge" id="notificationCount"><?php echo $notification_count; ?></span>

                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                    <li><a class="dropdown-item" href="view_booking_req.php">View booking request</a></li>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
    <?php foreach ($notifications as $notification) { ?>
        <li><a class="dropdown-item" href="#"><?php echo $notification['message']; ?></a></li>
    <?php } ?>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item text-primary" href="view_all_notifications.php">View all notifications</a></li>
</ul>
  </ul>
                </div>
                
                <!-- Owner Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-primary dropdown-toggle" type="button" id="adminDropdown" data-bs-toggle="dropdown">
                        Owner
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminDropdown">
                        <li><a class="dropdown-item" href="owner_dashbord.php">Dashboard</a></li>
                        <li><a class="dropdown-item" href="profile.php">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <ul class="nav flex-column">
                    <li><a href="owner.php">Dashboard</a></li>
                    <li><a class="nav-link dropdown-toggle" href="#" id="listPgDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                List Your PG
            </a>
            <ul class="dropdown-menu" >
                <li><a class="dropdown-item" href="add_pg.php">Add PG</a></li>
                <li><a class="dropdown-item" href="manage_pg.php">Manage PG</a></li>
            </ul></li>
                    <li><a href="view_booking_req.php">Booking request</a></li>
                </ul>
            </nav>
            
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>
