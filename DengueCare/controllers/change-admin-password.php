<?php

session_start();

require_once __DIR__ . "/../models/Admin.php";

if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

$message = "";
$message_type = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $current_password = $_POST["current_password"];
    $new_password = $_POST["new_password"];
    $confirm_password = $_POST["confirm_password"];

    if(empty($current_password) || empty($new_password) || empty($confirm_password))
    {
        $message = "Please fill all fields";
        $message_type = "error";
    }
   else if(strlen($new_password) < 1)
{
    $message = "New password is required";
    $message_type = "error";
}
    else if($new_password != $confirm_password)
    {
        $message = "New Password and Confirm Password do not match";
        $message_type = "error";
    }
    else
    {
        $admin_id = $_SESSION["admin_id"];

        $admin = new Admin($conn);
        $row = $admin->getPassword($admin_id);

        if($row)
        {            $stored_password = $row["password"];

            // Check current password (supports old plain-text and hashed passwords)
            $valid = password_verify($current_password, $stored_password);

            if(!$valid && $current_password === $stored_password)
            {
                $valid = true;
            }

            if($valid)
            {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

                if($admin->updatePassword($admin_id, $hashed_password))
                {
                    $message = "Password Changed Successfully";
                    $message_type = "success";
                }
                else
                {
                    $message = "Password Could Not Be Changed";
                    $message_type = "error";
                }
            }
            else
            {
                $message = "Current Password is Incorrect";
                $message_type = "error";
            }
        }
        else
        {
            $message = "Admin Account Not Found";
            $message_type = "error";
        }
    }
}

require __DIR__ . "/../views/change-admin-password.php";

?>
