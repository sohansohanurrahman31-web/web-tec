<?php

session_start();

if(!isset($_SESSION["id"]))
{
    header("Location: index.php");
    exit();
}

$username = $_SESSION["username"];

require __DIR__ . "/../views/log.php";

?>
