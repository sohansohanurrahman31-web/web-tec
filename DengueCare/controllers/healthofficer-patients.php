<?php

session_start();

require_once __DIR__ . "/../models/Customer.php";

if(!isset($_SESSION["health_officer_id"]))
{
    header("Location: healthofficerlogin.php");
    exit();
}

$customer = new Customer($conn);
$patients = $customer->getAllForOfficer();

require __DIR__ . "/../views/healthofficer-patients.php";

?>
