<?php

session_start();

// Health Officer Login Check
if(!isset($_SESSION["health_officer_id"]))
{
    header("Location: healthofficerlogin.php");
    exit();
}

$officer_name = $_SESSION["health_officer_name"] ?? "Health Officer";

require __DIR__ . "/../views/healthofficerdashboard.php";

?>
