<?php
 
 require ('../vendor/autoload.php');

 $client = new MongoDB\Client('mongodb://localhost:27017/');
 $login=$client->PG;
 $admin = $login->admin;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Find user by usernamecomposer require mongodb/mongodb

    $user = $admin->findOne(['username' => $username]);

    // Check password
    if ($user && $user['password'] == $password) {

         // Redirect to dashboard
        header('Location:admin.php');
        exit;
    } else {
      
        echo "<script>alert('Invalid username or password!!');</script>";

    }
}
?>
