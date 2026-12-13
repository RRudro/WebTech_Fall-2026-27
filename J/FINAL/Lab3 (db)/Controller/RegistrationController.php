<?php
require_once __DIR__."/../Model/db.php";
function validateName($Name)
{
    if($Name == "")
        {
            return "Name Is Required";
        }
    if(!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name))
        {
            return "Name Must be 3-50 letters (Space and dot will be allowed)";
        }
    return "";
}

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if($Phone == "")
        {
            return "Phone Is Required";
        }
    if(!preg_match($pattern,$Phone))
        {
            return "Enter a Valid Phone Number";
        }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}

function validateUserName($UserName)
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

function validatePassword($Password)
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


$Name = "";
$Phone = "";
$Email = "";
$UserName = "";
$Password = "";

$NameError = "";
$PhoneError = "";
$EmailError = "";
$UserNameError = "";
$PasswordError = "";

if(isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);
        if($UserNameError=="")
            {
                $db = new Database();
                if($db->userExist($UserName, "")) 
                    {
                        $UserNameError = "User Name Already Exist";
                    }
            }
        echo $UserNameError == "" ? "<span class='success'> User Name Available </span>": $UserNameError;
        exit();
        
    }


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Name = trim($_POST["Name"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);


       
        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $UserNameError == "" && $PasswordError == "")
            {
                $db = new Database();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "User Name Already Exist";
                    }
                else if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
                else if($db->createUser($Name,$Phone,$Email,$UserName,$Password))
                    {
                        header("Location: Login.php");
                        exit();
                    }
                else{
                    $UserNameError = "Registration Failed";
                }
            }
    }

?>
