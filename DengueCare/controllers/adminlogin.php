<?php

session_start();

require_once __DIR__ . "/../models/Admin.php";

$email = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = $_POST["email"];
    $password = $_POST["password"];

    if(empty($email))
    {
        $error = "Enter Email";
    }

    else if(empty($password))
    {
        $error = "Enter Password";
    }

    else
    {
        $admin = new Admin($conn);
        $row = $admin->login($email, $password);

        if($row)
        {
            $_SESSION["admin_id"] = $row["id"];
            $_SESSION["admin_email"] = $row["email"];
            $_SESSION["role"] = "admin";

            header("Location: admindashboard.php");
            exit();
        }

        else
        {
            $error = "Invalid Email or Password";
        }
    }
}

require __DIR__ . "/../views/adminlogin.php";

?>
