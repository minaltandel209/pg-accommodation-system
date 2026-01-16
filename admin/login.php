<?php
include('../include/header.php');
include('../include/login_form.php');

?>
<div> </div>
<div class="login-container">
      <form action="admin_login.php" method="post">
        <h2 > Admin Login</h2>
        <input type="text" name="username" placeholder="Name" />
       
        <input type="password" name="password" placeholder="Password" />
		
        <button type="submit"  >Login</button>
      </form>
	 </div>
	<br><br><br><br>
  <?php
include ("../include/footer.php");
?>