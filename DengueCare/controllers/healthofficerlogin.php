<?php

session_start();

require_once __DIR__ . "/../models/HealthOfficer.php";

$email = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $email = trim($_POST["email"]);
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
        $officer = new HealthOfficer($conn);
        $row = $officer->findByEmail($email);

        if($row)
        {
            $stored_password = $row["password"];

            // Check hashed password first
            $is_valid = password_verify($password, $stored_password);

            // Support old plain-text passwords
            if(!$is_valid && $password === $stored_password)
            {
                $is_valid = true;

                // Convert old password to hashed password
                $new_password = password_hash($password, PASSWORD_DEFAULT);

                $officer->updatePassword($row["id"], $new_password);
            }

            if($is_valid)
            {
                $_SESSION["health_officer_id"] = $row["id"];
                $_SESSION["health_officer_name"] = $row["full_name"];
                $_SESSION["health_officer_email"] = $row["email"];
                $_SESSION["role"] = "health_officer";

                header("Location: healthofficerdashboard.php");
                exit();
            }
            else
            {
                $error = "Invalid Email or Password";
            }
        }
        else
        {
            $error = "Invalid Email or Password";
        }
    }
}

require __DIR__ . "/../views/healthofficerlogin.php";

?>
