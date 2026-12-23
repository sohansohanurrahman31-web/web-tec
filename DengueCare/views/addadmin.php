<!DOCTYPE html>
<html>
<head>
    <title>Add Admin - DengueCare</title>
    <link rel="stylesheet" href="../views/addadmin.css">
</head>
<body>

<div class="container">

    <h2>Add New Admin</h2>

    <?php if($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Admin Name</label>
        <input type="text" name="name" placeholder="Enter Admin Name" required>

        <label>Email</label>
        <input type="email" name="email" placeholder="Enter Email" required>

        <label>Password</label>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit">Add Admin</button>

    </form>

    <a href="adminpanel.php" class="back-btn">Back to Admin Panel</a>

</div>

</body>
</html>
