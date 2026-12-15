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

// Validate the optional upload using its actual file type and size.
function validateAttachment($file, &$extension)
{
    $extension = "";
    if ($file === null) {
        return "";
    }

    if (!is_array($file)) {
        return "Invalid attachment upload";
    }

    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return "";
    }

    if (($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return "The attachment could not be uploaded";
    }

    $temporaryPath = $file["tmp_name"] ?? "";
    if (!is_string($temporaryPath) || !is_uploaded_file($temporaryPath)) {
        return "Invalid attachment upload";
    }

    $fileSize = filesize($temporaryPath);
    if ($fileSize === false || $fileSize > 5 * 1024 * 1024) {
        return "The attachment must be no larger than 5 MB";
    }

    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($temporaryPath);
    $allowedTypes = [
        "application/pdf" => "pdf",
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];

    if (!is_string($mimeType) || !isset($allowedTypes[$mimeType])) {
        return "Only PDF and image files (JPEG, PNG, GIF, WebP) are allowed";
    }

    $extension = $allowedTypes[$mimeType];
    return "";
}

// Keep registration activity in a timestamped JSON array.
function appendActivity($activity)
{
    $activityFile = __DIR__ . "/../storage/activity.json";
    $contents = file_get_contents($activityFile);
    $activities = $contents === false ? null : json_decode($contents, true);
    if (!is_array($activities)) {
        return false;
    }

    $activities[] = $activity;
    $json = json_encode($activities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return $json !== false && file_put_contents($activityFile, $json, LOCK_EX) !== false;
}


$Name = "";
$Phone = "";
$Email = "";
$UserName = "";
$Password = "";
$AttachmentError = "";
$RegistrationError = "";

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
        $attachment = $_FILES["attachment"] ?? null;

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $AttachmentExtension = "";
        $AttachmentError = validateAttachment($attachment, $AttachmentExtension);


       
        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $UserNameError == "" && $PasswordError == "" && $AttachmentError == "")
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
                else{
                    $storedPath = null;
                    // Store valid uploads privately and keep only their relative path in the user row.
                    if ($attachment !== null && ($attachment["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                        $uploadDirectory = __DIR__ . "/../storage/uploads";
                        if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory)) {
                            $AttachmentError = "Unable to prepare the upload folder";
                        } else {
                            $fileName = bin2hex(random_bytes(16)) . "." . $AttachmentExtension;
                            if (move_uploaded_file($attachment["tmp_name"], $uploadDirectory . "/" . $fileName)) {
                                $storedPath = "storage/uploads/" . $fileName;
                            } else {
                                $AttachmentError = "Unable to save the attachment";
                            }
                        }
                    }

                    if ($AttachmentError === "") {
                        if ($db->createUser($Name, $Phone, $Email, $UserName, $Password, $storedPath)) {
                            // Log the registration after the user record is created.
                            $activitySaved = appendActivity([
                                "event" => "user_registered",
                                "username" => $UserName,
                                "attachment_path" => $storedPath,
                                "timestamp" => date(DATE_ATOM)
                            ]);

                            if ($activitySaved) {
                                header("Location: Login.php");
                                exit();
                            }
                            $RegistrationError = "Registration was saved, but its activity could not be recorded.";
                        } else {
                            if ($storedPath !== null && !unlink(__DIR__ . "/../" . $storedPath)) {
                                $RegistrationError = "Registration failed and the uploaded attachment could not be removed.";
                            } else {
                                $UserNameError = "Registration Failed";
                            }
                        }
                    }
                }
            }
    }

?>
