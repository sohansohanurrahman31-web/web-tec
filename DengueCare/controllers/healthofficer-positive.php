<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";

// Health Officer Login Check
if(!isset($_SESSION["health_officer_id"]))
{
    header("Location: healthofficerlogin.php");
    exit();
}

$message = "";
$message_type = "";

$customer = new Customer($conn);

// Send Message
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $patient_id = (int)$_POST["patient_id"];
    $officer_message = trim($_POST["officer_message"]);

    if(empty($officer_message))
    {
        $message = "Please write a message.";
        $message_type = "error";
    }
    else
    {
        // Check whether patient is Positive
        if($customer->isPositive($patient_id))
        {
            // Save message
            if($customer->saveOfficerMessage($patient_id, $officer_message))
            {
                $message = "Message sent successfully.";
                $message_type = "success";
            }
            else
            {
                $message = "Message could not be sent.";
                $message_type = "error";
            }
        }
        else
        {
            $message = "Positive patient not found.";
            $message_type = "error";
        }
    }
}

// Get Positive Patients
$patients = $customer->getPositive();

require __DIR__ . "/../views/healthofficer-positive.php";

?>
