<?php
require ('../vendor/autoload.php');

$client = new MongoDB\Client("mongodb://localhost:27017");
$collection = $client->PG->pg_room;

if (!isset($_GET['id'])) {
    die("PG ID not provided.");
}

$id = new MongoDB\BSON\ObjectId($_GET['id']);
$pg = $collection->findOne(['_id' => $id]);

// Delete Image from Server
if (file_exists($pg['image'])) {
    unlink($pg['image']);
}

// Delete PG from MongoDB
$collection->deleteOne(['_id' => $id]);

echo "<script>alert('PG Deleted Successfully!'); window.location.href='admin_pg_detail.php';</script>";
?>
