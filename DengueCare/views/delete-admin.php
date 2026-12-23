<!DOCTYPE html>
<html>

<head>
    <title>Delete Admin - DengueCare</title>
    <link rel="stylesheet" href="../views/delete-admin.css">
</head>

<body>

<div class="container">

    <h1>Delete Admin</h1>

    <p class="subtitle">Enter Admin ID to Delete</p>

    <?php if($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" class="delete-form"
          onsubmit="return confirm('Are you sure you want to delete this Admin?');">

        <label>Admin ID</label>

        <input type="number" name="admin_id"
               placeholder="Enter Admin ID" min="1" required>

        <button type="submit">Delete Admin</button>

    </form>

    <h2>All Admin List</h2>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Admin Name</th>
                <th>Email</th>
            </tr>

            <?php foreach($admins as $row) { ?>

            <tr>
                <td><?php echo $row["id"]; ?></td>

                <td>
                    <?php echo htmlspecialchars($row["full_name"] ?? ""); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row["email"]); ?>
                </td>
            </tr>

            <?php } ?>

        </table>

    </div>

    <a href="adminpanel.php" class="back-btn">
        Back to Admin Panel
    </a>

</div>

</body>
</html>
