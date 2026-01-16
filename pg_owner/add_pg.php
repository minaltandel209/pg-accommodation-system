
<?php
    include "owner_dashbord.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Your PG</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css"> <!-- External CSS -->
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">List Your PG</h2>
        <form method="POST" action="save_pg.php" enctype="multipart/form-data" class="shadow p-4 bg-white rounded">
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
