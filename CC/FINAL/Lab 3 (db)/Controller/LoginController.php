<?php 
require_once __DIR__ ."/../Model/db.php";
session_start();

// already logged in -> go to dashboard
if(!empty($_SESSION["loged_in"]))
    {
        header("Location: Dashboard.php");
        exit();
    }

function validateUserName(string $UserName): string
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword(string $Password): string
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Bangladesh@123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Please follow the rules";
        }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";


$Message ="";
$Remember = false;

//check rememeber me clicked or not
if(isset($_COOKIE["remember_user"]))
    {
        $UserName = $_COOKIE["remember_user"];
        $Remember = true;
    }



if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);

        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                $user = $db->loginUser($UserName, $Password);


            if($user)
            {
                session_regenerate_id(true);
                $_SESSION["loged_in"] = true;
                $_SESSION["username"] = $UserName;
                $Message = "Loged In Success";

                if($Remember)
                    {
                        setcookie("remember_user", $UserName, time() + 3600, "/");
                    }
                else{
                    setcookie("remember_user", "", time() - 3600, "/");
                }
        
                header("Location: Dashboard.php");
                exit();
            }
            else
            {
                $Message = "Invalid Username or Password";
            }
            }
    }
