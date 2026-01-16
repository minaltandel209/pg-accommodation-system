<?php
require ('../vendor/autoload.php');// Load MongoDB Library

// MongoDB Connection
$mongoClient = new MongoDB\Client("mongodb://localhost:27017");
$db = $mongoClient->PG; // Database Name
$collection = $db->users; // Collection Name

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $verfication_doc=$_FILES['doc']['name'];// Encrypt Password
}
    // File Upload Handling
    $targetDir = "uploads/";
    $verfication_doc = $_FILES["doc"]["name"];
    $targetFilePath = $targetDir . $verfication_doc;
    move_uploaded_file($_FILES['doc']['name'], $targetFilePath);

  // Insert data into MongoDB
      $data= [
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "password" => $password,
            "verification_doc" => $targetFilePath, // Store file path in DB
            "created_at" => new MongoDB\BSON\UTCDateTime()
        ];
        $result = $collection ->insertOne($data);

        if ($result->getInsertedCount() > 0) {
            // Success message and redirect to user dashboard
            echo "<script>
                    alert('Registration Successful!');
                    window.location.href = 'user_dashboard.php';
                  </script>";
        }
        else {
            echo "<script>alert('Error in registration. Please try again.'); window.history.back();</script>";
        }
?>
