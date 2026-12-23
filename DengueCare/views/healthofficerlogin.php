<!DOCTYPE html>
<html>

<head>

    <title>Health Officer Login - DengueCare</title>

    <link rel="stylesheet" href="../views/healthofficerlogin.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Dengue Awareness & Prevention Platform</p>

</div>

<div class="login-container">

    <h2>Health Officer Login</h2>

    <form method="post">

        <label>Email</label>

        <input type="email"
               name="email"
               value="<?php echo htmlspecialchars($email); ?>"
               placeholder="Enter Email">

        <label>Password</label>

        <input type="password"
               name="password"
               placeholder="Enter Password">

        <button type="submit">Login</button>

    </form>

    <a href="index.php" class="back-btn">Back to Home</a>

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
