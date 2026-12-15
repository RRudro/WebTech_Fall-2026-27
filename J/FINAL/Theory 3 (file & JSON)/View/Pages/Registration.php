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
        <!-- multipart/form-data allows the browser to send the selected file. -->
        <form method ="post" action="" enctype="multipart/form-data">

        <label for = "Name"> Name </label>
        <input type ="text" id = "Name" name="Name" value="<?php echo $Name ?>">
        <span class="error"> <?php echo $NameError ?> </span>

        <label for = "Phone"> Phone </label>
        <input type = "tel" id="Phone" name ="Phone" value="<?php echo $Phone ?>">
        <span class="error"> <?php echo $PhoneError ?> </span>

        <label for="Email"> Email </label>
        <input type ="email" id="Email" name="Email" value="<?php echo $Email ?>">
        <span class="error"> <?php echo $EmailError ?> </span>

        <label for="username"> Username</label>
        <input type="text" id="username" name="username" value="<?php echo $UserName ?>" oninput="CheckUser()">
        <span id="userresponse" class="error"> <?php echo $UserNameError ?> </span>

        <label for="password"> Password </label>
        <input type="password" id="password" name="password" value="">
        <span class="error"> <?php echo $PasswordError ?> </span>

        <!-- File type hints improve selection UX; the controller performs the actual validation. -->
        <label for="attachment"> Attachment (optional, PDF or image; max 5 MB) </label>
        <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,application/pdf,image/jpeg,image/png,image/gif,image/webp">
        <span class="error"> <?php echo $AttachmentError ?> </span>

        <span class="error"> <?php echo $RegistrationError ?> </span>

        <input type="submit" id="submit" value="Register">

        </form>

        <p> If You Have already Register <a href="Login.php">Log In</a></p>
        <script src="../JS/CheckUser.js"> </script>
    </body>
</html>
