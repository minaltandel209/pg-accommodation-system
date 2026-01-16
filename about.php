<?php
// Check if the file is accessed as the home page
$is_home_page = basename($_SERVER['PHP_SELF']) == "home.php";

// Include header only if not home page
if (!$is_home_page) {
    include "include/header.php";
}
?> 
<!-- about -->
<div class="about">
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-5">
                  <div class="titlepage">
                     <h2>About Us</h2>
                     <p>Welcome to PG Accommodation System, your one-stop platform for finding and managing paying guest accommodations with ease. We aim to bridge the gap between PG owners and tenants by providing a seamless, secure, and efficient system for booking and managing PG stays.</p>
                  </div>
               </div>
               <div class="col-md-7">
                  <div class="about_img">
                     <figure><img src="/img1/about.jpg" alt="#"/></figure>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- end about -->
       
<?php
// Include footer only if not home page
if (!$is_home_page) {
    include "include/footer.php";
}
?>