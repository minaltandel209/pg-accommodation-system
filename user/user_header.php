<?php
    $current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
   <head>
   
   
      <!-- bootstrap css -->
      <link rel="stylesheet" href="/css/bootstrap.min.css">
      <!-- style css -->
      <link rel="stylesheet" href="/css/style.css">
      <!-- Responsive-->
      <link rel="stylesheet" href="/css/responsive.css">
      <!-- fevicon -->
      <link rel="icon" href="/images/fevicon.png" type="/image/gif" />
      <!-- Scrollbar Custom CSS -->
      <link rel="stylesheet" href="/css/jquery.mCustomScrollbar.min.css">
      <!-- Tweaks for older IEs-->
      <link rel="stylesheet" href="https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/2.1.5/jquery.fancybox.min.css" media="screen">
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
   </head>
   <style>/* Navbar Styling */
/* Fix background and text contrast */
.hero-section {
    background: url('background.jpg') center/cover no-repeat;
    height: 200px;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem; /* Increase text size */
    font-weight: bold;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5); /* Improve visibility */
}

/* Center container and adjust width */
.container {
    max-width: 200%;
    margin: auto;
    padding: 20px;
}


/* Improve visibility of "My Bookings" heading */
.hero-section {
    background-color: rgba(0, 0, 0, 0.1); /* Light grey overlay */
    padding: 30px;
    text-align: center;
    text-align: center;
    margin-top: 20px;
    margin-right: 200px;
}



.hero-section h1 {
    color: #333; /* Dark color for visibility */
    font-size: 2.5rem;
    font-weight: bold;
    text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
}

/* Table Styling */
.table-container {
    width: 80%;
    margin: 20px auto; /* Centers the table */
    background: white;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background-color: black;
    color: white;
}

.table td, .table th {
    padding: 10px;
    text-align: center;
}


/* Fix table alignment */
.table {
    width: 100%;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

/* Improve table header appearance */
.table thead {
    background-color: black;
    color: white;
}

/* Improve action button */
.btn-info {
    background-color: #17a2b8;
    border: none;
    padding: 5px 10px;
}

.btn-info:hover {
    background-color: #138496;
}

/* Ensure responsive layout */
@media (max-width: 768px) {
    .hero-section {
        height: 150px;
        font-size: 1.5rem;
    }
    .container {
        max-width: 100%;
        padding: 10px;
    }
    .table {
        font-size: 14px;
    }
}

</style>
 
      <!-- header -->
      <header>
      <div class="col-xl-9 col-lg-9 col-md-9 col-sm-9">
                     <nav class="navigation navbar navbar-expand-md navbar-dark ">
                        
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExample04" aria-controls="navbarsExample04" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarsExample04">
                           <ul class="navbar-nav mr-auto">
                              <li class="nav-item active">
                                 <a  a href="home.php"  class="nav-item nav-link <?php echo $current_page == 'home.php' ? 'active' : ''; ?>">Home</a>
                              </li>
                              <li class="nav-item">
                                 <a href="about.php" class="nav-item nav-link <?php echo $current_page == 'about.php' ? 'active' : ''; ?>">About</a>
                              </li>
                             <li class="nav-item">
                                 <a  href="/room.php"class="nav-item nav-link <?php echo $current_page == 'room.php' ? 'active' : ''; ?>">PG</a>
                              </li>
                              <li class="nav-item">
                                 <a class="nav-link" href="/contact.php">Contact Us</a>
                              </li>
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" id="accountDropdown" role="button" data-bs-toggle="dropdown">
        My Account
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
        <li><a class="dropdown-item" href="dashboard.php">My Bookings</a></li>
          <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
    </ul>
</li>

                  </div>
               </div>
            </div>
         </div>
      </header>
       
      <!-- end header inner -->