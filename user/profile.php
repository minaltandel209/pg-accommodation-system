<?php
session_start();
include 'user_header.php';
require ('../vendor/autoload.php'); // MongoDB Connection

use MongoDB\Client;
use MongoDB\BSON\ObjectId;

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

$client = new Client("mongodb://localhost:27017");
$collection = $client->PG;
$userCollection = $collection->users;

// Fetch user details
try {
    $user_object_id = new ObjectId($user_id);
    $user = $userCollection->findOne(['_id' => $user_object_id]);

    if (!$user) {
        die("User not found!");
    }
} catch (Exception $e) {
    die("Invalid User ID!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('../images/profile-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        .profile-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin: auto;
            margin-top: 50px;
            text-align: center;
        }
        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 3px solid white;
            object-fit: cover;
        }
        .btn {
            margin: 5px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="profile-container">
        <h2>My Profile</h2>
        <img src="/img1/WhatsApp Image 2024-04-11 at 13.45.37_32235dd2.jpg " class="profile-pic" alt="Profile Picture">
        <h4><?= htmlspecialchars($user['name'] ?? 'N/A'); ?></h4>
        <p>Email: <?= htmlspecialchars($user['email'] ?? 'N/A'); ?></p>
        <p>Phone: <?= htmlspecialchars($user['mobile'] ?? 'N/A'); ?></p>

        <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
        <a href="change_password.php" class="btn btn-warning">Change Password</a>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
