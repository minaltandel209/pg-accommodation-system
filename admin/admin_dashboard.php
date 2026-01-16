<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* General Reset */
body {
    margin: 0;
    font-family: Arial, sans-serif;
}

/* Header Styling */
.header {
    background: #f4b6b6;
    padding: 15px;
    display: flex;
    justify-content: flex-end;
    align-items: center;
    position: relative;
}

/* Admin Dropdown */
.admin-dropdown {
    position: relative;
}

.admin-btn {
    background: #91628a;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 20px;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-btn i {
    font-size: 18px;
}
        body {
            background: linear-gradient(to right,rgb(208, 130, 130), #c9d6ff);
        }
        .sidebar {
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px;
            display: block;
        }
        .sidebar a:hover {
            background: #34495e;
        }
        .content {
            padding: 20px;
        }
        .card-custom {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-block: 20px;
        }
        
/* Dropdown Menu */
.sidebar .dropdown-menu {
    background: #34495e;
    border: none;
    padding: 0;
   
}

.sidebar .dropdown-menu .dropdown-item {
    color: white;
    padding: 10px 20px;
}

.sidebar .dropdown-menu .dropdown-item:hover {
    background: #1abc9c;
}
    </style>
</head>
<body>
    
    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-dark  ">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Admin Dashboard</span>
                   
<!-- Dropdown Button -->
<div class="dropdown">
    <button class="btn btn-primary dropdown-toggle" type="button" id="adminDropdown" data-bs-toggle="dropdown" aria-expanded="false">
        Admin
    </button>
    <ul class="dropdown-menu" aria-labelledby="adminDropdown">
        <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
    </ul>
</div>
 
    </div>
    </nav>
    
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-none d-md-block sidebar">
                <ul class="nav flex-column">
                    <li><a href="admin.php">Dashboard</a></li>
                    <li><a class="nav-link dropdown-toggle" href="#" id="listPgDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    PG Owners </a>
            <ul class="dropdown-menu" >
                <li><a class="dropdown-item" href="add_pg_owner.php">Add PG owner</a></li>
                <li><a class="dropdown-item" href="view.php">View </a></li>
            </ul></li>
                  
                    <li><a href="admin_pg_detail.php">PG Details</a></li>
                    <li><a href="report.php">View Report</a></li>
                    
                </ul>
            </nav>
            
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
