<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";

if(!isset($_SESSION["id"]))
{
    header("Location: index.php");
    exit();
}

$customer_id = $_SESSION["id"];

// Get patient and location information
$customer = new Customer($conn);
$patient = $customer->getDetails($customer_id);

if(!$patient)
{
    die("Patient information not found.");
}

require __DIR__ . "/../views/dengue-status.php";

?>
