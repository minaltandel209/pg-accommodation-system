
<?php
// Check if the file is accessed as the home page
$is_home_page = basename($_SERVER['PHP_SELF']) == "home.php";

include "include/header.php";
include "include/banner.php";
include "about.php";
include "room.php";
include "contact.php";
include "include/footer.php";

?>
    
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js"></script>
      <script src="js/bootstrap.bundle.min.js"></script>
      <script src="js/jquery-3.0.0.min.js"></script>
      <!-- sidebar -->
      <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
      <script src="js/custom.js"></script>
   </body>
</html>