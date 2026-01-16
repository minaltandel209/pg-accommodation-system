<?php
    include "admin_dashboard.php";
    require ('../vendor/autoload.php');

    $client = new MongoDB\Client("mongodb://localhost:27017");

    // Collections
    $pgCollection = $client->PG->pg_room;
    $ownerCollection = $client->PG->owner;

    // Fetch all PG details
    $pgs = $pgCollection->find();
?>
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
            background-color:rgb(14, 214, 240);
            color: black;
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
    
 <div  class="container mt-4">
 <h2>PG Listings</h2>
 <div>
    <input type="button" value="ADD New PG" onclick="window.location.href='add_pg.php';"/>
</div>

<table border="1">
    <thead>
        <tr>
            <th>PG Name</th>
            <th>Location</th>
            <th>Type</th>
            <th>Room</th>
            <th>Owner Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($pgs as $pg) { 
            $ownerName = "N/A"; // Default if owner not found

            // Ensure owner_id is an integer (if stored as string)
            $ownerId = isset($pg['owner_id']) ? (int) $pg['owner_id'] : null;

            if ($ownerId) {
                $owner = $ownerCollection->findOne(['owner_id' => (string) $ownerId]); 
                if ($owner) {
                    $ownerName = $owner['name']; // Assign owner name if found
                }
            }
        ?>
            <tr>
                <td><?php echo htmlspecialchars($pg['pg_name']); ?></td>
                <td><?php echo htmlspecialchars($pg['address']); ?></td>
                <td><?php echo htmlspecialchars($pg['type']); ?></td>
                <td><?php echo htmlspecialchars($pg['rooms']); ?></td>
                <td><?php echo htmlspecialchars($ownerName); ?></td> <!-- Display Owner Name -->
                <td>
                      <a href="delete_pg.php?id=<?php echo htmlspecialchars($pg['_id']); ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
        </div>
    </tbody>
</table>
