<?php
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
}



$Name = "";
$Phone = "";
$PhoneError = "";
$NameError ="";

if($_SERVER["REQUEST_METHOD"] ?? "" == "POST" )
    {
        $Name = trim($POST["Name"] ?? "");
        $Phone = trim($POST["Phone"] ?? "");

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
    }


?>