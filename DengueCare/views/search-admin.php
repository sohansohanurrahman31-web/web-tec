<!DOCTYPE html>
<html>

<head>

    <title>Search Admin - DengueCare</title>

    <link rel="stylesheet" href="../views/search-admin.css">

</head>

<body>

<div class="container">

    <h1>Search Admin</h1>

    <p class="subtitle">Find Admin Account</p>

    <form method="POST" class="search-form">

        <label>Search Admin</label>

        <input type="text"
               name="search"
               placeholder="Enter Admin ID, Name or Email"
               value="<?php echo htmlspecialchars($search); ?>"
               required>

        <button type="submit">Search Admin</button>

    </form>

    <?php if($_SERVER["REQUEST_METHOD"] == "POST") { ?>

        <h2>Search Results</h2>

        <div class="table-box">

            <table>

                <tr>
                    <th>ID</th>
                    <th>Admin Name</th>
                    <th>Email</th>
                </tr>

                <?php if(count($admins) > 0) { ?>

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

                <?php } else { ?>

                    <tr>
                        <td colspan="3">No Admin Found</td>
                    </tr>

                <?php } ?>

            </table>

        </div>

    <?php } ?>

    <a href="adminpanel.php" class="back-btn">
        Back to Admin Panel
    </a>

</div>

</body>
</html>
