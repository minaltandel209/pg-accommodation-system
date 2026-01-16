<?php
require 'vendor/autoload.php'; // Include MongoDB Library

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG->pg_room;

$pg_id = $_GET['pid'] ?? null;
$pg = $collection->findOne(['_id' => new MongoDB\BSON\ObjectID($pg_id)]);

if (!$pg) {
    echo "PG details not found!";
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pg['pg_name']; ?> - Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color:rgb(161, 194, 221);}
        .container { display: flex; align-items: center; justify-content: space-between; }
        .details { width: 60%; }
        .facilities { width: 35%; }
        table { width: 40%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color:rgb(229, 79, 79); }
        .book-btn { 
            display: block; width: 200px; text-align: center; 
            background-color: #28a745; color: white; padding: 10px; 
            text-decoration: none; margin: 20px auto; border-radius: 5px;
        }
        tr{width: 20px;}
        .book-btn:hover { background-color: #218838; }
        h2,img { display: block; margin: 0 auto; width: 500px ; height: auto; font-size:30px; }
        img{border: 1px solid;}
    </style>
</head>
<body>

<h2><?php echo $pg['pg_name']; ?>'s Details</h2>
<img src="<?php echo 'uploads/' . basename($pg['image']); ?>" alt="PG Image" width="600" height="400" >
<div>
    <table>
        <tr><th>State</th><td><?php echo $pg['state']; ?></td></tr>
        <tr><th>City</th><td><?php echo $pg['city']; ?></td></tr>
        <tr><th>Rent Per Month</th><td><?php echo $pg['rent']; ?></td></tr>
        <tr><th>Number of Rooms</th><td><?php echo $pg['rooms']; ?></td></tr>
        <tr><th>Address</th><td><?php echo $pg['address']; ?></td></tr>
    </table>
<?php
    $facilities = [
    "electricity" => "Electricity",
    "parking" => "Parking",
    "refrigerator" => "Refrigerator",
    "full_furnished" => "Full Furnished",
    "ac" => "AC",
    "balcony" => "Balcony",
    "study_lamp" => "Table/Study Lamp",
    "laundry" => "Laundry",
    "security" => "Security"
];

echo "<table border='1' style='border-collapse: collapse; width: 100%; text-align: center;'>";
echo "<tr style='background-color: red; color: white;'>
        <th>Facility</th>
        <th>Available</th>
      </tr>";
      foreach ($facilities as $key => $label) {
        // Check if facility is available
        $available = isset($pg['facilities'][$key]) && $pg['facilities'][$key] ? "Available" : "Not Available";
    
        echo "<tr>
                <td>$label</td>
                <td>$available</td>
              </tr>";
    }
   
echo "</table>";
?>
    </div>


    <!-- BOOK NOW BUTTON -->
    <a href="booking.php?pg_id=<?php echo $pg['_id']; ?>" class="book-btn">Book Now</a>

</body>
</html>


