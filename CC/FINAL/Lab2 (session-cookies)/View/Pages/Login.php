<?php 
require_once __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/Design.css">
        <title> Log In Page</title>
    </head>
    <body>
        <h1> Log In Page </h1>
        <form method="post" action="">
            <label for="username"> UserName</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
            <span class="error">
                <?php echo $UserNameError ?> 
            </span>

            <label for="password"> Password </label>
            <input type="password" id="password" name="password" value="<?php echo htmlspecialchars($Password); ?>">
            <span class="error">
                <?php echo $PasswordError ?>
            </span>

            <p>
                <input type="checkbox" name="remember" id="remember" 
                <?php if($Remember) echo "Checked" ?>> Remember Me
            </p>
            
            <input type="submit" id="submit" value="LogIn">

        </form>

        <p> <?php echo $Message ?> </p>
        <p> Don't have an account <a href="Registration.php"> Register </a></p>

    </body>
</html>