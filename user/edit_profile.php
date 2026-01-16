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

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $mobile= trim($_POST['mobile']);
    $email = trim($_POST['email'] );

    
    // Update MongoDB
    $updateResult = $userCollection->updateOne(
        ['_id' => $user_object_id],
        ['$set' => ['name' => $name, 'mobile' => $mobile, 'email' => $email]]
    );

    if ($updateResult->getModifiedCount() > 0) {
        echo "<script>alert('Profile updated successfully!'); window.location.href='profile.php';</script>";
    } else {
        echo "<script>alert('No changes made!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('../images/profile-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        .edit-container {
            background: rgba(0, 0, 0, 0.7);
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin: auto;
            margin-top: 50px;
        }
        .form-control {
            background: rgba(255, 255, 255, 0.8);
        }
        .btn {
            margin-top: 10px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <div class="edit-container">
        <h2 class="text-center">Edit Profile</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="name" class="form-label">Full Name:</label>
                <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($user['name'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label for="phone" class="form-label">Phone Number:</label>
                <input type="text" class="form-control" id="mobile" name="mobile" value="<?= htmlspecialchars($user['phone'] ?? ''); ?>" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email:</label>
                <input type="email" class="form-control" id="email" name="email">
                      </div>
            <button type="submit" class="btn btn-primary w-100">Save Changes</button>
            <a href="profile.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
