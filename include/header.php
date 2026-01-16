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
   <!-- body -->
   <body class="main-layout">
      <!-- header -->
      <header>
         <!-- header inner -->
         <div class="header" style="position: fixed; top: 0; left: 0; width: 100%; background: white; z-index: 1000; padding: 10px;">
            <div class="container">
               <div class="row">
                  <div class="col-xl-1 col-lg-1 col-md-1 col-sm-1 col logo_section">
                     <div class="full">
                        <div class="center-desk">
                           <div class="logo">
                              <a href="index.html"><img src="/img1/logo1.png"  /></a>
                           </div>
                           
                        </div>
                     </div>
                  </div>
                  <div class="top-bar" style="background-color: #f8f9fa; padding: 5px 20px; display: flex; justify-content: flex-start;">
    <a href="/admin/login.php" style="text-decoration: none; color: #000; font-weight: bold;">Admin</a>
</div>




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
                              <a  href="/pg_owner/register.php" class="nav-item nav-link <?php echo $current_page == 'pg_owner/register.php' ? 'active' : ''; ?>">For PG Owner</a>
                              </li>
                              <li class="nav-item">
                            
                  <a  href="/user/login.php" class="nav-item nav-link <?php echo $current_page == '/user/login.php' ? 'active' : ''; ?>">login/register</a>
                    </li>
                                <li class="nav-item">
                                 <a class="nav-link" href="/contact.php">Contact Us</a>
                              </li>
                           </ul>
                        </div>
                     </nav>
                  </div>
               </div>
            </div>
         </div>
      </header>
      <!-- end header inner -->