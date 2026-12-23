<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";
require_once __DIR__ . "/../models/Location.php";

if(!isset($_SESSION["id"]))
{
    header("Location: index.php");
    exit();
}

$customer_id = $_SESSION["id"];

$location = new Location($conn);

// Save location details
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $division = trim($_POST["division"]);
    $upazila = trim($_POST["upazila"]);
    $area = trim($_POST["area"]);
    $road = trim($_POST["road"]);
    $postal_code = trim($_POST["postal_code"]);

    if($location->save($customer_id, $division, $upazila, $area, $road, $postal_code))
    {
        $_SESSION["location_message"] =
        "Location Details Saved Successfully!";
    }
    else
    {
        $_SESSION["location_message"] =
        "Location Details Could Not Be Saved.";
    }

    // Reload page and clear input boxes
    header("Location: my-location.php");
    exit();
}

// Success or error message
$message = "";

if(isset($_SESSION["location_message"]))
{
    $message = $_SESSION["location_message"];
    unset($_SESSION["location_message"]);
}

// Get patient and location information
$customer = new Customer($conn);
$patient = $customer->getDetails($customer_id);

if(!$patient)
{
    die("Patient information not found.");
}

require __DIR__ . "/../views/my-location.php";

?>
