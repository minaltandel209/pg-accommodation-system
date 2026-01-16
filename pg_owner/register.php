<?php
session_start();
include('../include/header.php');
include('../include/login_form.php');
?>

   
<div class="login-container">
      <form action="o_register.php" method="post">
        <h2 > New PG Owner Register</h2>
        <input type="text" name="id" placeholder="ID" />
        <input type="text" name="name" placeholder="Name" />
        <div class="invalid-feedback">Please enter your name.</div>
       <input type="email" name="email" placeholder="Email"/>
       <div class="invalid-feedback">Please enter your email.</div>
       <input type="text" name="phone"  placeholder="phone No" />
       <input type="text" name="add"  placeholder="Address" />
        <input type="password" name="pwd"  placeholder="Password" />
		
        <button type="submit">Register</button>
      

      </form><br>
      <div>
      Already have an account? <a href="login.php">Login</a>
    </div>
</div>

	
  <?php
include ("../include/footer.php");
?> 