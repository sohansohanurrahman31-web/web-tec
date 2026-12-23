<!DOCTYPE html>
<html>

<head>

    <title>DengueCare Login</title>

    <link rel="stylesheet" href="../views/style.css?v=2">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Dengue Awareness & Prevention Platform</p>

</div>

<div class="container">

    <h2>Login</h2>

    <form method="post">

        <label>Email</label>

        <input type="email" name="username"
        value="<?php echo htmlspecialchars($username); ?>">

        <label>Password</label>

        <input type="password" name="password">

        <input type="submit" value="Login" class="login-btn">

    </form>

    <p class="new-customer">New?</p>

    <a href="register.php" class="register-btn">
        Registration
    </a>

</div>

<div class="admin-section">

    <h3>Admin Access</h3>

    <a href="adminlogin.php" class="admin-btn">
        Admin Login
    </a>

    <a href="healthofficerlogin.php" class="health-officer-btn">
        Health Officer Login
    </a>

</div>

<div class="footer">

    Copyright &copy; <?php echo date("Y"); ?> DengueCare

</div>

<?php

if($error != "")
{
    echo "<script>alert(" . json_encode($error) . ");</script>";
}

?>

</body>

</html>
