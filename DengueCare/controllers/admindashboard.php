<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";
require_once __DIR__ . "/../models/Location.php";

// Admin Login Check
if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

$page = isset($_GET["page"]) ? $_GET["page"] : "dashboard";

$allowed_pages = array(
    "dashboard",
    "patients",
    "locations",
    "search",
    "delete"
);

if(!in_array($page, $allowed_pages))
{
    $page = "dashboard";
}

$customer = new Customer($conn);
$location = new Location($conn);

// Delete Patient
$message = "";

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_patient"]))
{
    $patient_id = (int)$_POST["patient_id"];

    if($patient_id > 0)
    {
        if($customer->delete($patient_id))
        {
            $message = "Patient Deleted Successfully!";
        }
        else
        {
            $message = "Patient Not Found!";
        }
    }
    else
    {
        $message = "Please Enter Valid Patient ID!";
    }

    $page = "delete";
}

// Dashboard Counts
$total_patients = $customer->countAll();
$positive = $customer->countByStatus("Positive");
$negative = $customer->countByStatus("Negative");
$total_locations = $location->countAll();

// Data for the selected page
$patients = array();
$searched = false;

if($page == "patients" || $page == "delete")
{
    $patients = $customer->getAll();
}
else if($page == "locations")
{
    $patients = $location->getAllWithPatients();
}
else if($page == "search" && isset($_GET["keyword"]) && trim($_GET["keyword"]) != "")
{
    $searched = true;
    $patients = $customer->search(trim($_GET["keyword"]));
}

require __DIR__ . "/../views/admindashboard.php";

?>
