<?php
session_start();

if(empty($_SESSION["loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$UserName = $_SESSION["username"] ?? "";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../Design/Design.css">
        <title>Dashboard</title>
    </head>
    <body>
        <h1>Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($UserName); ?>!</p>
        <p><a href="Logout.php">Log Out</a></p>
    </body>
</html>
