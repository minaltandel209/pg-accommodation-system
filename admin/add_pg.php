<?php
require ('../vendor/autoload.php');

$client = new MongoDB\Client("mongodb://localhost:27017");
$pg = $client->PG->pg_room;

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pg_name = $_POST["pg_name"];
    $type = $_POST["type"];
    $state = $_POST["state"];
    $city = $_POST["city"];
    $rent = $_POST["rent"];
    $rooms = $_POST["rooms"];
    $address = $_POST["address"];
    $pgImage = $_FILES['pg_image']['name'];
    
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

    $targetDir = __DIR__ . '/../uploads/'; 
$pgImage = $_FILES['pg_image']['name']; 
// Generate Unique Name to Avoid Overwriting
$pgImageName = time() . '_' . basename($pgImage);
$imagePath = $targetDir . $pgImageName;

// Ensure uploads folder exists
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true); // Create folder if not exists
}
// Move uploaded file
if (move_uploaded_file($_FILES['pg_image']['tmp_name'], $imagePath))
    
    // Insert into MongoDB
    $document = [
        "pg_name" => $pg_name,
        "type" => $type,
        "state" => $state,
        "city" => $city,
        "rent" => (int)$rent,
        "rooms" => (int)$rooms,
        "address" => $address,
        "facilities" => $facilities,
        "image" => $imagePath
    ];

    $pg->insertOne($document);
    echo "<script>alert('PG Details Added Successfully!'); window.location.href='admin_pg_detail.php';</script>";

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add PG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css"> 
</head>
<body>
    <h2>Add New PG</h2>
    <div class="container mt-4">
        <form method="POST"  enctype="multipart/form-data" class="shadow p-4 bg-white rounded">
            <div class="mb-3">
                <label class="form-label">PG Name:</label>
                <input type="text" class="form-control" name="pg_name" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Type of PG:</label>
                <select class="form-control" name="type">
                    <option value="Boys">Boys</option>
                    <option value="Girls">Girls</option>
                    <option value="Both">Both</option>
                </select>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label">State:</label>
                    <input type="text" class="form-control" name="state" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">City:</label>
                    <input type="text" class="form-control" name="city" required>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-6">
                    <label class="form-label">Rent Per Month:</label>
                    <input type="number" class="form-control" name="rent" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Number of Rooms:</label>
                    <input type="number" class="form-control" name="rooms" required>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label">Address:</label>
                <textarea class="form-control" name="address" required></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Upload Image:</label>
                <input type="file" class="form-control" name="pg_image">
            </div>

            <h5 class="text-danger">Facilities</h5>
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

foreach ($facilities as $key => $label) {
    echo "
    <div class='mb-3 d-flex align-items-center'>
        <label class='form-label me-3' style='min-width: 150px;'>$label:</label>
        <div>
            <input type='radio' name='$key' value='Yes' required> Yes
            <input type='radio' name='$key' value='No' required> No
        </div>
    </div>";
}
?>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
