<?php

session_start();

require_once __DIR__ . "/../models/Admin.php";

// Admin Login Check
if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

$message = "";
$admin = new Admin($conn);

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $admin_id = intval($_POST["admin_id"]);

    if($admin_id <= 0)
    {
        $message = "Enter a valid Admin ID";
    }
    else if($admin_id == $_SESSION["admin_id"])
    {
        $message = "You cannot delete your own account";
    }
    else
    {
        // Check Admin
        if($admin->exists($admin_id))
        {
            // Keep at least one admin account
            if($admin->countAll() <= 1)
            {
                $message = "At least one Admin account must remain";
            }
            else
            {
                if($admin->delete($admin_id))
                {
                    $message = "Admin Deleted Successfully";
                }
                else
                {
                    $message = "Admin Could Not Be Deleted";
                }
            }
        }
        else
        {
            $message = "Admin ID Not Found";
        }
    }
}

// Get All Admins
$admins = $admin->getAll();

require __DIR__ . "/../views/delete-admin.php";

?>
