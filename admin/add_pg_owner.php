
<?php
include "admin_dashboard.php";
require ('../vendor/autoload.php'); // MongoDB Library

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG->owner;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id= $_POST['oid'];
    $owner_name = $_POST['owner_name'];
    $email = $_POST['email'];
    $phone=$_POST['phone'];
    $address=$_POST['add'];
    $pwd= $_POST['pwd'];
    
    $new_owner = [
        'owner_id' => $id,
        'name' => $owner_name,
        'email' => $email,
        'phone'=>$phone,
        'address'=>$address,
        'pwd' => $pwd
        
    ];

    $collection->insertOne($new_owner);
    echo "<script>alert('PG Owner added successfully!'); window.location.href='view.php';</script>";
}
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
        <h2 class="text-center">Add PG Owner</h2>
        <form method="POST" action=""  class="shadow p-4 bg-white rounded">
            <div class="mb-3">
                <label class="form-label">Owner id</label>
                <input type="text" class="form-control"name="oid" required>
            </div>
           
                <div class="md-3">
                    <label class="form-label">Owner Name</label>
                    <input type="text" class="form-control" name="owner_name" required>
                </div>
                <div class="md-3">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" name="email" required>
                </div>
                <div class="md-3">
                    <label class="form-label">Phone No</label>
                    <input type="text" class="form-control" name="phone" required>
                </div>
                <div class="md-3">
                    <label class="form-label">Address</label>
                    <input type="text" class="form-control" name="add" required>
                </div>
            <div class="md-3">
                    <label class="form-label">Password</label>
                    <input type="number" class="form-control" name="pwd" required>
            </div>
         <div class="mt-3">
                <button type="submit" class="btn btn-primary">Add PG Owner</button>
            </div>
        </form>
    </div>
</body>
</html>

