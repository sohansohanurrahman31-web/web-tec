<!DOCTYPE html>
<html>

<head>

    <title>Patient Registration - DengueCare</title>

    <link rel="stylesheet" href="../views/style.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Dengue Awareness & Prevention Platform</p>

</div>

<div class="register-container">

    <h2>Patient Registration</h2>

    <p class="form-description">
        Create Your Patient Account
    </p>

    <form method="post">

        <label>Full Name</label>

        <input type="text" name="fullname"
        value="<?php echo htmlspecialchars($fullname); ?>">

        <label>Email Address</label>

        <input type="email" name="email"
        value="<?php echo htmlspecialchars($email); ?>">

        <label>Phone Number</label>

        <input type="text" name="phone"
        value="<?php echo htmlspecialchars($phone); ?>">

        <label>District</label>

        <input type="text" name="district"
        value="<?php echo htmlspecialchars($district); ?>">

        <label>Password</label>

        <input type="password" name="password">

        <label>Confirm Password</label>

        <input type="password" name="confirm_password">

        <input type="submit" value="Create Account" class="register-submit">

    </form>

    <p class="register-error">
        <?php echo htmlspecialchars($error); ?>
    </p>

    <div class="login-link">

        Already Have An Account?

        <a href="index.php">Login Here</a>

    </div>

</div>

<div class="footer">

    Copyright &copy; <?php echo date("Y"); ?> DengueCare

</div>

</body>

</html>
