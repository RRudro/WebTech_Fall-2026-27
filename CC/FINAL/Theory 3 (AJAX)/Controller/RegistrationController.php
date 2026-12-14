<?php
require_once __DIR__ ."/../Model/db.php";
function validateName(string $Name): string
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validatePhone(string $Phone): string
{
    if($Phone == "")
        {
            return "Phone Number Required";
        }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
        {
            return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
        }
    return "";
}

function validateEmail(string $Email): string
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
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char (Strong@S123)
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
        {
            return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
        }
    return "";
}



$Name = $Password = $Email = $UserName = $Phone = "";
$NameError = $PhoneError = $EmailError = $UserNameError = $PasswordError = "";


if(isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);
        if($UserNameError=="")
            {
                $db = new Database();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "Username Already Exists";
                    }
            }
            echo $UserNameError == "" ? "<span class='success'> User Name Available </span>":$UserNameError;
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
                // header("Location: Login.php");
                // exit();

                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email Already Exists";
                    }
                else if($db->createUser($Name, $Phone, $Email, $UserName, $Password))
                    {
                        header("Location: Login.php");
                        exit();
                    }
                else{
                     $UserNameError = "Failed for Registration";
                }
            }
    }
