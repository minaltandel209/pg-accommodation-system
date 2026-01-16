<?php
session_start();

require ('../vendor/autoload.php');
use MongoDB\BSON\ObjectID as MongoId;

$client = new MongoDB\Client('mongodb://localhost:27017/');
$id=$_REQUEST['id'];
$pg=$client->PG;
$owner = $pg->owner;

 $owner->deleteOne(['_id' => new MongoId($id)]);

  $_SESSION['flash_message']="supplier Deleted Successfully";
  header("Location:view.php");

?>
