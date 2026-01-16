<?php
session_start();
ob_start();
include('../include/header.php');
include('../include/login_form.php');

require '../vendor/autoload.php';

$client = new MongoDB\Client('mongodb://localhost:27017/');
$db = $client->PG;
$collection = $db->owner;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['name']);
    $password = trim($_POST['pwd']);

    $query = ['name' => $username];
    $owner = $collection->findOne($query);

    if ($owner) {
        // Verify hashed password
        if (password_verify($password, $owner['pwd'])) {
            $_SESSION['owner_logged_in'] = true;
            $_SESSION['owner_id'] = $owner['owner_id']; // Store owner_id
            $_SESSION['owner_username'] = $owner['name'];
            header('Location: owner.php');
            exit;
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Owner Login</title>
</head>
<body>
  <div class="login-container">
    <form action="" method="post">
      <h2>Owner Login</h2>
      <input type="text" name="name" placeholder="Name" required />   
      <input type="password" name="pwd" placeholder="Password" required />
      <button type="submit">Login</button>
    </form>
    <br>
    <p>Don't have an account? <a href="Register.php">Register</a></p>
  </div>
</body>
</html>

<?php include ("../include/footer.php"); ?>
