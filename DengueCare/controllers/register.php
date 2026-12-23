<?php

require_once __DIR__ . "/../models/Customer.php";

$fullname = "";
$email = "";
$phone = "";
$district = "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $district = trim($_POST["district"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    if(empty($fullname))
    {
        $error = "Enter Full Name";
    }

    else if(empty($email))
    {
        $error = "Enter Email";
    }

    else if(!filter_var($email, FILTER_VALIDATE_EMAIL))
    {
        $error = "Enter Valid Email";
    }

    else if(empty($phone))
    {
        $error = "Enter Phone Number";
    }

    else if(empty($district))
    {
        $error = "Enter District";
    }

    else if(empty($password))
    {
        $error = "Enter Password";
    }

    else if(empty($confirm_password))
    {
        $error = "Confirm Password";
    }

    else if($password != $confirm_password)
    {
        $error = "Password Does Not Match";
    }

    else
    {
        $customer = new Customer($conn);

        if($customer->emailExists($email))
        {
            $error = "Email Already Registered";
        }

        else
        {
            $hash_password = password_hash($password, PASSWORD_DEFAULT);

            if($customer->create($fullname, $email, $phone, $district, $hash_password))
            {
                echo "<script>
                alert('Registration Successful');
                window.location='index.php';
                </script>";

                exit();
            }

            else
            {
                $error = "Registration Failed";
            }
        }
    }
}

require __DIR__ . "/../views/register.php";

?>
