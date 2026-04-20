<?php
include "views/header.php";
?>
      <div class="reg-form" aria-label="Registration form">
        <form method="POST" action="models/register_account.php">
            
          <label for="email">Email</label>
          <input type="email" name="email" id="email" placeholder="sample@hotmail.com" autocomplete="email" required/>

          <label for="firstname">First Name</label>
          <input type="text"  name="firstname" id="firstname" placeholder="Johnny"/>

          <label for="lastname">Last Name</label>
          <input type="text" name="lastname" id="lastname" placeholder="Test"/>

          <label for="password">Password</label>
          <input type="password" name="password" id="password"/>
          
          <label for="cpassword">Confirm Password</label>
          <input type="password" name="cpassword" id="cpassword"/>

          <input type="submit" value="Signup" />
          
        </form>
      </div>
<?php
    include "views/footer.php";