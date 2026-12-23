<?php

session_start();

if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

require __DIR__ . "/../views/adminpanel.php";

?>
