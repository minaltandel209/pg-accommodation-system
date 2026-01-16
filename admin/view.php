
<?php
include "admin_dashboard.php";
require ('../vendor/autoload.php');

$client = new MongoDB\Client('mongodb://localhost:27017/');
$pg = $client->PG;
$owner = $pg->owner;
$documents = $owner->find();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View PG Owners</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            display: flex;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            height: 100vh;
            padding: 20px;
            position: fixed;
            left: 0;
            top: 0;
        }
        .content {
            margin-left: 260px; /* Space for sidebar */
            flex-grow: 1;
            padding: 20px;
            background: linear-gradient(to right, #e66465, #9198e5);
            height: 100vh;
            overflow-y: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .btn-update, .btn-delete {
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
        }
        .btn-update {
            background-color: #28a745;
        }
        .btn-delete {
            background-color: #dc3545;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>

   

    <div >
        <h2>PG Owners List</h2>
        <table>
            <tr>
                <th>Owner ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Address</th>
                <th>Phone No</th>
                <th>Actions</th>
            </tr>
            <?php foreach ($documents as $document) { ?>
            <tr>
                <td><?= $document['owner_id'] ?></td>
                <td><?= $document['name'] ?></td>
                <td><?= $document['email'] ?></td>
                <td><?= $document['address'] ?></td>
                <td><?=$document['phone']?></td>
                <td>
                    <a class="btn-update" href="owner_update.php?id=<?= $document->_id; ?>">Update</a>
                    <a class="btn-delete" href="owner_delete.php?id=<?= $document->_id; ?>" onclick="return confirm('Are you sure you want to delete this?');">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>

