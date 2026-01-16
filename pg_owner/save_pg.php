<?php
include "owner_dashbord.php";
session_start(); // Ensure session is started

// Check if owner is logged in
if (!isset($_SESSION['owner_id'])) {
    echo "<script>alert('You must be logged in to add a PG!'); window.location.href='owner_login.php';</script>";
    exit;
}

// MongoDB Connection
require ('../vendor/autoload.php'); 

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG;
$pg = $collection->pg_room; 

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pg_name = trim($_POST["pg_name"]);
    $type = $_POST["type"];
    $state = $_POST["state"];
    $city = $_POST["city"];
    $rent = (int)$_POST["rent"];
    $rooms = (int)$_POST["rooms"];
    $address = trim($_POST["address"]);
    $owner_id = $_SESSION['owner_id']; // Get owner ID from session

    // Facilities
    $facilities = [
        "electricity" => isset($_POST["electricity"]) && $_POST["electricity"] == "Yes" ? true : false,
        "parking" => isset($_POST["parking"]) && $_POST["parking"] == "Yes" ? true : false,
        "refrigerator" => isset($_POST["refrigerator"]) && $_POST["refrigerator"] == "Yes" ? true : false,
        "full_furnished" => isset($_POST["full_furnished"]) && $_POST["full_furnished"] == "Yes" ? true : false,
        "ac" => isset($_POST["ac"]) && $_POST["ac"] == "Yes" ? true : false,
        "balcony" => isset($_POST["balcony"]) && $_POST["balcony"] == "Yes" ? true : false,
        "study_lamp" => isset($_POST["study_lamp"]) && $_POST["study_lamp"] == "Yes" ? true : false,
        "laundry" => isset($_POST["laundry"]) && $_POST["laundry"] == "Yes" ? true : false,
        "security" => isset($_POST["security"]) && $_POST["security"] == "Yes" ? true : false
    ];
    
    // Image Upload
    $targetDir = __DIR__ . '/../uploads/'; 
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true); // Ensure uploads folder exists
    }

    $pgImage = $_FILES['pg_image']['name']; 
    $pgImageName = time() . '_' . basename($pgImage);
    $imagePath = $targetDir . $pgImageName;

    if (move_uploaded_file($_FILES['pg_image']['tmp_name'], $imagePath)) {
        $imageStored = $pgImageName; // Store only filename in DB
    } else {
        echo "<script>alert('Image upload failed! Please try again.');</script>";
        $imageStored = null; // Set to null if upload fails
    }

    // Insert into MongoDB
    $document = [
        "owner_id" => $owner_id, // Store Owner ID
        "pg_name" => $pg_name,
        "type" => $type,
        "state" => $state,
        "city" => $city,
        "rent" => $rent,
        "rooms" => $rooms,
        "address" => $address,
        "facilities" => $facilities,
        "image" => $imageStored
    ];

    $pg->insertOne($document);
    echo "<script>alert('PG Details Added Successfully!'); window.location.href='owner.php';</script>";
}
?>
