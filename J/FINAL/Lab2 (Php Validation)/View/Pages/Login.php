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
            <input type="text" id="username" name="username" value="<?php echo $UserName?>">
            <span class="error">
                <?php echo $UserNameError ?> 
            </span>

            <label for="password"> Password </label>
            <input type="password" id="password" name="password" value="<?php echo $ ?>">

        </form>
    </body>
</html>