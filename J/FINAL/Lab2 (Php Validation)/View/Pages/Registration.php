<?php
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset = "UTF-8">
        <title> Registration </title>
        <link rel = "stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1> Registration Form </h1>
        <form method ="post" action="#">
        
        <label for = "Name"> Name </label>
        <input type ="text" id = "name" name="name" value="<?php echo $Name ?>">
        <span class="error"> <?php  $NameError ?> </span>

        <label for = "Phone"> Phone </label>
        <input type = "tel" id="Phone" name ="Phone" value="<?php echo $Phone ?>">
        <span class="error"> <?php  $PhoneError ?> </span>

        <label for="Email"> Email </label>
        <input type ="email" id="Email" name="Email" value="<?php echo $Email ?>">
        <span class="error"> <?php  $EmailError ?> </span>
        
        <label for="username"> Username</label>
        <input type="text" id="username" name="username" value="<?php echo $UserName ?>">
        <span class="error"> <?php  $UserNameError ?> </span>

        <label for="password"> Password </label>
        <input type="password" id="password" name="password" value="<?php echo $Password ?>">
        <span class="error"> <?php  $PasswordError ?> </span>

        <input type="submit" id="submit" value="Register">

        </form>
    </body>
</html>

