<?php
include __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Registration</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <h1>Registration Page</h1>

        <!-- multipart/form-data lets the browser send the selected file. -->
        <form method="post" action="" enctype="multipart/form-data">
            <label for="Name">Name</label>
            <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name); ?>">
            <span class="error">
                <?php echo $NameError; ?>
            </span>

            <label for="Phone">Phone</label>
            <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>">
            <span class="error">
                <?php echo $PhoneError; ?>
            </span>

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email); ?>">
            <span class="error">
                <?php echo $EmailError; ?>
            </span>

            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()">
            <span id="userresponse" class="error">
                <?php echo $UserNameError; ?>
            </span>

            <label for="Password">Password</label>
            <input type="password" id="Password" name="password">
            <span class="error">
                <?php echo $PasswordError; ?>
            </span>

            <!-- accept only filters the file picker; the controller does the real validation. -->
            <label for="attachment">Attachment (optional, PDF or image; max 5 MB)</label>
            <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp,application/pdf,image/jpeg,image/png,image/gif,image/webp">
            <span class="error">
                <?php echo $AttachmentError; ?>
            </span>

            <span class="error">
                <?php echo $RegistrationError; ?>
            </span>

            <input type="submit" id="submit" value="Register">
        </form>

        <p> 
            Aready have an account <a href="Login.php"> Login </a>
        </p>
    </body>
    <script src="../JS/checkUser.js"> </script>
</html>
