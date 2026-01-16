<?php
require ('../vendor/autoload.php');

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG->pg_room;

if (!isset($_GET['id'])) {
    die("PG ID not provided.");
}

$id = new MongoDB\BSON\ObjectId($_GET['id']);
$pg = $collection->findOne(['_id' => $id]);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pg_name = $_POST["pg_name"];
    $type = $_POST["type"];
    $state = $_POST["state"];
    $city = $_POST["city"];
    $rent = $_POST["rent"];
    $rooms = $_POST["rooms"];
    $address = $_POST["address"];
    
    // Facilities
    $facilities = [
        "electricity" => $_POST["electricity"],
        "parking" => $_POST["parking"],
        "refrigerator" => $_POST["refrigerator"],
        "full_furnished" => $_POST["full_furnished"],
        "ac" => $_POST["ac"],
        "balcony" => $_POST["balcony"],
        "study_lamp" => $_POST["study_lamp"],
        "laundry" => $_POST["laundry"],
        "security" => $_POST["security"]
    ];

    // Handle Image Upload (if new image is uploaded)
    if (!empty($_FILES['pg_image']['name'])) {
        $targetDir = __DIR__ . '/../uploads/';
        $imagePath = $targetDir . basename($_FILES["pg_image"]["name"]);
        move_uploaded_file($_FILES['pg_image']['tmp_name'], $imagePath);
    } else {
        $imagePath = $pg['image']; // Keep old image if no new image is uploaded
    }

    // Update Data in MongoDB
    $collection->updateOne(
        ['_id' => $id],
        ['$set' => [
            "pg_name" => $pg_name,
            "type" => $type,
            "state" => $state,
            "city" => $city,
            "rent" => (int)$rent,
            "rooms" => (int)$rooms,
            "address" => $address,
            "facilities" => $facilities,
            "image" => $imagePath
        ]]
    );

    echo "<script>alert('PG Details Updated Successfully!'); window.location.href='manage_pg.php';</script>";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit PG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <h2>Edit PG</h2>
    <div class="container">
        <form method="POST" enctype="multipart/form-data" class="shadow p-4 bg-white rounded">
            <div class="mb-3">
                <label class="form-label">PG Name:</label>
                <input type="text" class="form-control" name="pg_name" value="<?php echo $pg['pg_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Type of PG:</label>
                <select class="form-control" name="type">
                    <option value="Boys" <?php if($pg['type'] == "Boys") echo "selected"; ?>>Boys</option>
                    <option value="Girls" <?php if($pg['type'] == "Girls") echo "selected"; ?>>Girls</option>
                    <option value="Both" <?php if($pg['type'] == "Both") echo "selected"; ?>>Both</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">State:</label>
                    <input type="text" class="form-control" name="state" value="<?php echo $pg['state']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">City:</label>
                    <input type="text" class="form-control" name="city" value="<?php echo $pg['city']; ?>" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Rent Per Month:</label>
                    <input type="number" class="form-control" name="rent" value="<?php echo $pg['rent']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Number of Rooms:</label>
                    <input type="number" class="form-control" name="rooms" value="<?php echo $pg['rooms']; ?>" required>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Address:</label>
                <textarea class="form-control" name="address" required><?php echo $pg['address']; ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Current Image:</label><br>
                <img src="../uploads/<?php echo basename($pg['image']); ?>" alt="PG Image" width="150" 
onerror="this.onerror=null; this.src='../uploads/default.jpg';">
</div>
            <div class="mb-3">
                <label class="form-label">Upload New Image (Optional):</label>
                <input type="file" class="form-control" name="pg_image">
            </div>
            <h5 class="text-danger">Facilities</h5>
            <?php
   $facilities = [
    "electricity" => "Electricity",
    "parking" => "Parking",
    "refrigerator" => "Refrigerator",
    "full_furnished" => "Fully Furnished",
    "ac" => "Air Conditioner",
    "balcony" => "Balcony",
    "study_lamp" => "Study Lamp",
    "laundry" => "Laundry",
    "security" => "Security"
];

foreach ($facilities as $key => $label) {
    // Ensure the value exists before checking it
    $facilityValue = isset($pg['facilities'][$key]) ? $pg['facilities'][$key] : false;

    // Set checked attributes correctly based on true/false values
    $yesChecked = ($facilityValue) ? "checked" : "";
    $noChecked = (!$facilityValue) ? "checked" : "";

    echo "<label class='form-label me-3' style='min-width: 150px;'>$label:</label> ";
    echo "<input type='radio' name='facilities[$key]' value='true' $yesChecked> Available ";
    echo "<input type='radio' name='facilities[$key]' value='false' $noChecked> Not Available ";
    echo "<br>";
}
?>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Update PG</button>
            </div>
        </form>
    </div>
</body>
</html>
