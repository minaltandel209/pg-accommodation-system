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
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify old password
    if (!password_verify($old_password, $user['password'])) {
        echo "<script>alert('Incorrect old password!');</script>";
    } elseif ($new_password !== $confirm_password) {
        echo "<script>alert('New passwords do not match!');</script>";
    } else {
        // Hash new password
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update MongoDB
        $updateResult = $userCollection->updateOne(
            ['_id' => $user_object_id],
            ['$set' => ['password' => $hashed_password]]
        );

        if ($updateResult->getModifiedCount() > 0) {
            echo "<script>alert('Password changed successfully! Please log in again.'); window.location.href='logout.php';</script>";
        } else {
            echo "<script>alert('Error updating password!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: url('../images/password-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            color: white;
        }
        .password-container {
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
    <div class="password-container">
        <h2 class="text-center">Change Password</h2>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="old_password" class="form-label">Old Password:</label>
                <input type="password" class="form-control" id="old_password" name="old_password" required>
            </div>
            <div class="mb-3">
                <label for="new_password" class="form-label">New Password:</label>
                <input type="password" class="form-control" id="new_password" name="new_password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm New Password:</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Update Password</button>
            <a href="profile.php" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
