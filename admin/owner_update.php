<?php
session_start();
include "admin_dashboard.php";
require ('../vendor/autoload.php'); // MongoDB Library
use MongoDB\BSON\ObjectId;

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG->owner;

if (isset($_GET['id'])) {
    try {
        $owner_id = new ObjectId($_GET['id']); // Convert ID to ObjectId
        $owner = $collection->findOne(['_id' => $owner_id]);
    } catch (Exception $e) {
        die("Invalid Owner ID");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $owner_id = new ObjectId($_POST['owner_id']);
        $owner_name = $_POST['owner_name'];
        $email = $_POST['email'];
        $phone=$_POST['phone'];
    $address=$_POST['add'];
        $pwd = $_POST['pwd'];

        $collection->updateOne(
            ['_id' => $owner_id],
            ['$set' => ['name' => $owner_name, 'email' => $email, 'phone'=>$phone, 'address'=>$address,'pwd' => $pwd]]
        );

        echo "<script>alert('PG Owner updated successfully!'); window.location.href='view.php';</script>";
    } catch (Exception $e) {
        die("Update failed: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update PG Owner</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styles.css"> <!-- External CSS -->
</head>
<body>
    <div class="container mt-4">
        <h2 class="text-center">Update PG Owner</h2>
        <form method="POST" action="" class="shadow p-4 bg-white rounded">
            <input type="hidden" name="owner_id" value="<?php echo $owner['_id']; ?>">
            
            <div class="mb-3">
                <label class="form-label">Owner Name</label>
                <input type="text" name="owner_name" class="form-control" value="<?php echo $owner['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $owner['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pwd" class="form-control" value="<?php echo $owner['pwd']; ?>" required>
            </div>

            <button type="submit" class="btn btn-primary">Update PG Owner</button>
        </form>
    </div>
</body>
</html>
