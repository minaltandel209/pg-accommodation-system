<?php
session_start();
require ('../vendor/autoload.php'); // MongoDB PHP Library

$Client = new MongoDB\Client("mongodb://localhost:27017");
$db = $Client->PG; 
$adminCollection = $db->admin; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        echo "<script>alert('Passwords do not match!'); window.location.href='admin_password_update.php';</script>";
        exit;
    }
    if(isset($_POST['Submit'])){

        $sup= array (
          'id'=>$_POST['s_id'],
          'name' => $_POST['name'],
          'email'=>  $_POST['email'],
          'pwd'=> $_POST['pwd']
        );

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $adminId = "67d7d69a32436b037d52e643"; 

    $updateResult = $adminCollection->updateOne(
        ['_id' => new MongoDB\BSON\ObjectId($adminId)], 
        ['$set' => ['password' => $hashedPassword]]
    );

    if ($updateResult->getModifiedCount() > 0) {
        echo "<script>alert('Password updated successfully!'); window.location.href='admin_password_update.php';</script>";
    } else {
        echo "<script>alert('Failed to update password!');</script>";
    }
}
?>
