<?php
session_start();
require ('../vendor/autoload.php'); // MongoDB Connection

use MongoDB\Client;

// MongoDB connection
$client = new Client("mongodb://localhost:27017");
$collection = $client->PG->users;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $user = $collection->findOne(['email' => $email]);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = (string) $user['_id'];

        // Check if there's a stored redirection URL
        $redirect_url = $_SESSION['redirect_url'] ?? 'dashboard.php';
        unset($_SESSION['redirect_url']); // Clear it after use

        header("Location: $redirect_url");
        exit();
    } else {
        echo "<script>alert('Invalid email or password!'); window.location.href='login.php';</script>";
        exit();
    }
}
?>
