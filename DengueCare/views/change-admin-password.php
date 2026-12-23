<!DOCTYPE html>
<html>

<head>

    <title>Change Admin Password - DengueCare</title>

    <link rel="stylesheet" href="../views/change-admin-password.css">

</head>

<body>

<div class="container">

    <h1>Change Password</h1>

    <p class="subtitle">Update Your Admin Password</p>

    <?php if($message != "") { ?>

        <p class="<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>Current Password</label>
        <input type="password" name="current_password"
               placeholder="Enter Current Password" required>

        <label>New Password</label>
        <input type="password" name="new_password"
               placeholder="Enter New Password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password"
               placeholder="Confirm New Password" required>

        <button type="submit">Change Password</button>

    </form>

    <a href="adminpanel.php" class="back-btn">
        Back to Admin Panel
    </a>

</div>

</body>
</html>
