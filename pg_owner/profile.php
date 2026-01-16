<?php
session_start();
require '../vendor/autoload.php'; // MongoDB Library

// Connect to MongoDB
$client = new MongoDB\Client('mongodb://localhost:27017/');
$database = $client->PG;
$collection = $database->owner;

// Fetch owner data from session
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, rgb(114, 156, 191), #c9d6ff);
        }
        .profile-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        .profile-container h2 {
            text-align: center;
            color: #2c3e50;
        }
        .profile-info {
            margin-top: 20px;
        }
        .profile-info p {
            font-size: 18px;
            color: #34495e;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <h2>Owner Profile</h2>
    <div class="profile-info">
        <p><strong>Name:</strong> <?php echo $owner->name; ?></p>
        <p><strong>Email:</strong> <?php echo $owner->email ?? 'Not provided'; ?></p>
        <p><strong>Phone:</strong> <?php echo $owner->phone ?? 'Not provided'; ?></p>
        <p><strong>Address:</strong> <?php echo $owner->address ?? 'Not provided'; ?></p>
    </div>
    <div class="text-center mt-4">
        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
        <a href="owner.php" class="btn btn-secondary">Back</a>
    </div>
</div>

</body>
</html>
