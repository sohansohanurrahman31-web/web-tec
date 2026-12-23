<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";

$username = $_COOKIE["username"] ?? "";
$error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $username = $_POST["username"];
    $password = $_POST["password"];

    if(empty($username))
    {
        $error = "Enter Email";
    }

    else if(empty($password))
    {
        $error = "Enter Password";
    }

    else
    {
        $customer = new Customer($conn);
        $row = $customer->findByEmail($username);

        if($row)
        {
            if(password_verify($password, $row["password"]))
            {
                $_SESSION["id"] = $row["id"];
                $_SESSION["username"] = $row["full_name"];
                $_SESSION["role"] = "customer";

                // Cookie Created
                setcookie("username", $username, time() + 60, "/");

                header("Location: log.php");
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

require __DIR__ . "/../views/index.php";

?>
