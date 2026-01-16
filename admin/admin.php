<?php
    include "admin_dashboard.php";
?>
<?php
require ('../vendor/autoload.php');

$client = new MongoDB\Client('mongodb://localhost:27017/');
//pg owner
$login=$client->PG;
$owner = $login->owner;
$room = $login->pg_room;
$user=$login->users;
$booking=$login->bookings;

// Count documents
$totalowner = $owner->countDocuments();
$totalroom = $room->countDocuments();
$totaluser= $user->countDocuments();
$totalbooking = $booking->countDocuments();
?>

            <!-- Main Content -->
            <main class="col-md-10 content">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-custom bg-primary">
                            <h4>Total PG Owner</h4>
                            <p><?php echo $totalowner; ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-custom bg-danger">
                            <h4>Total PGs</h4>
                            <p><?php echo $totalroom; ?></p>
                         
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-custom bg-secondary">
                            <h4>Registered Users</h4>
                            <p><?php echo $totaluser; ?></p>
                        </div>
                    </div>
                    <div class="col-md-6">
                      <div class="card card-custom bg-success">
                            <h4>Total Bookings</h4>
                            <p><?php echo $totalbooking; ?></p>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
