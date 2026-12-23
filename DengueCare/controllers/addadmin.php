<?php

session_start();

require_once __DIR__ . "/../models/Admin.php";

if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if(empty($name) || empty($email) || empty($password))
    {
        $message = "Please fill all fields";
    }
    else
    {
        $admin = new Admin($conn);

        if($admin->emailExists($email))
        {
            $message = "This email already exists";
        }
        else
        {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            if($admin->create($name, $email, $hashed_password))
            {
                $message = "Admin Added Successfully";
            }
            else
            {
                $message = "Admin Could Not Be Added";
            }
        }
    }
}

require __DIR__ . "/../views/addadmin.php";

?>
