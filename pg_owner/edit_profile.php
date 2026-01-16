<?php
session_start();
require '../vendor/autoload.php'; // MongoDB Library

// Connect to MongoDB
$client = new MongoDB\Client('mongodb://localhost:27017/');
$database = $client->PG;
$collection = $database->owner;

// Check if the owner is logged in
if (!isset($_SESSION['owner_username'])) {
    echo "Please login first.";
    exit;
}

// Find owner details from MongoDB
$owner = $collection->findOne(['name' => $_SESSION['owner_username']]);

if (!$owner) {
    echo "Owner profile not found.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $updatedData = [
        'email' => $_POST['email'],
        'phone' => $_POST['phone'],
        'address' => $_POST['address']
    ];

    $collection->updateOne(
        ['name' => $_SESSION['owner_username']],
        ['$set' => $updatedData]
    );

    echo "<script>alert('PG Owner profile update successfully!'); window.location.href='profile.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, rgb(114, 156, 191), #c9d6ff);
        }
        .edit-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .edit-container h2 {
            text-align: center;
            color: #2c3e50;
        }
        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>Edit Profile</h2>
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['success_message']; 
                unset($_SESSION['success_message']); 
            ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="form-group">
            <label><strong>Name:</strong></label>
            <input type="text" class="form-control" value="<?php echo $owner->name; ?>" readonly>
        </div>
        <div class="form-group">
            <label><strong>Email:</strong></label>
            <input type="email" class="form-control" name="email" value="<?php echo $owner->email ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label><strong>Phone:</strong></label>
            <input type="text" class="form-control" name="phone" value="<?php echo $owner->phone ?? ''; ?>" required>
        </div>
        <div class="form-group">
            <label><strong>Address:</strong></label>
            <input type="text" class="form-control" name="address" value="<?php echo $owner->address ?? ''; ?>" required>
        </div>
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success">Save Changes</button>
            <a href="profile.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>
