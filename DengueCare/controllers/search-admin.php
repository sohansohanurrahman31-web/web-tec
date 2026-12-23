<?php

session_start();

require_once __DIR__ . "/../models/Admin.php";

// Admin Login Check
if(!isset($_SESSION["admin_id"]))
{
    header("Location: adminlogin.php");
    exit();
}

$search = "";
$admins = array();

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $search = trim($_POST["search"]);

    if($search != "")
    {
        $admin = new Admin($conn);
        $admins = $admin->search($search);
    }
}

require __DIR__ . "/../views/search-admin.php";

?>
