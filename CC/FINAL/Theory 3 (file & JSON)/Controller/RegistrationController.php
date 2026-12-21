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



// Validate the optional upload using its real file type and size.
function validateAttachment(?array $file, string &$extension): string
{
    $extension = "";
    if($file === null)
        {
            return "";
        }
    if(($file["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE)
        {
            return "";
        }
    if(($file["error"] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK)
        {
            return "The attachment could not be uploaded";
        }

    $temporaryPath = $file["tmp_name"] ?? "";
    if(!is_string($temporaryPath) || !is_uploaded_file($temporaryPath))
        {
            return "Invalid attachment upload";
        }

    $fileSize = filesize($temporaryPath);
    if($fileSize === false || $fileSize > 5 * 1024 * 1024)
        {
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
    if(!is_string($mimeType) || !isset($allowedTypes[$mimeType]))
        {
            return "Only PDF and image files (JPEG, PNG, GIF, WebP) are allowed";
        }

    $extension = $allowedTypes[$mimeType];
    return "";
}

// Keep registration activity in a timestamped JSON array.
function appendActivity(array $activity): bool
{
    $activityFile = __DIR__ . "/../storage/activity.json";
    $contents = file_get_contents($activityFile);
    $activities = $contents === false ? null : json_decode($contents, true);
    if(!is_array($activities))
        {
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

$NameError = "";
$PhoneError = "";
$EmailError = "";
$UserNameError = "";
$PasswordError = "";
$AttachmentError = "";
$RegistrationError = "";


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
        $attachment = $_FILES["attachment"] ?? null;
        // Reject attachment[] style uploads; only one file is expected.
        if($attachment !== null && is_array($attachment["error"] ?? null))
            {
                $attachment = null;
                $AttachmentError = "Invalid attachment upload";
            }

        $NameError = validateName($Name);
        $PhoneError = validatePhone($Phone);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);
        $AttachmentExtension = "";
        if($AttachmentError == "")
            {
                $AttachmentError = validateAttachment($attachment, $AttachmentExtension);
            }

        if($NameError == "" && $PhoneError == "" && $EmailError == "" && $UserNameError == "" && $PasswordError == "" && $AttachmentError == "")
            {
                $db = new Database();
                if($db->userExist($UserName, $Email))
                    {
                        $UserNameError = "Username or Email Already Exists";
                    }
                else
                    {
                        $storedPath = null;
                        // Store valid uploads privately and keep only their relative path in the user row.
                        if($attachment !== null && ($attachment["error"] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK)
                            {
                                $uploadDirectory = __DIR__ . "/../storage/uploads";
                                if(!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0750, true) && !is_dir($uploadDirectory))
                                    {
                                        $AttachmentError = "Unable to prepare the upload folder";
                                    }
                                else
                                    {
                                        $fileName = bin2hex(random_bytes(16)) . "." . $AttachmentExtension;
                                        if(move_uploaded_file($attachment["tmp_name"], $uploadDirectory . "/" . $fileName))
                                            {
                                                $storedPath = "storage/uploads/" . $fileName;
                                            }
                                        else
                                            {
                                                $AttachmentError = "Unable to save the attachment";
                                            }
                                    }
                            }

                        if($AttachmentError == "")
                            {
                                if($db->createUser($Name, $Phone, $Email, $UserName, $Password, $storedPath))
                                    {
                                        // Log the registration in the JSON file after the user row is created.
                                        $activitySaved = appendActivity([
                                            "event" => "user_registered",
                                            "username" => $UserName,
                                            "attachment_path" => $storedPath,
                                            "timestamp" => date(DATE_ATOM)
                                        ]);
                                        if($activitySaved)
                                            {
                                                header("Location: Login.php");
                                                exit();
                                            }
                                        $RegistrationError = "Registration was saved, but its activity could not be recorded.";
                                    }
                                else
                                    {
                                        // Remove the uploaded file if the user row could not be saved.
                                        if($storedPath !== null && !unlink(__DIR__ . "/../" . $storedPath))
                                            {
                                                $RegistrationError = "Registration failed and the uploaded attachment could not be removed.";
                                            }
                                        else
                                            {
                                                $UserNameError = "Failed for Registration";
                                            }
                                    }
                            }
                    }
            }
    }
