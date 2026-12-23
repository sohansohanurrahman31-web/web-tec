<!DOCTYPE html>
<html>

<head>

    <title>Negative Patients - DengueCare</title>

    <link rel="stylesheet" href="../views/healthofficer-negative.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Negative Patient Information</p>

</div>

<div class="container">

    <h2>Negative Patients</h2>

    <p class="total">
        Total Negative Patients:
        <?php echo count($patients); ?>
    </p>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
            </tr>

            <?php if(count($patients) > 0) { ?>

                <?php foreach($patients as $row) { ?>

                <tr>

                    <td><?php echo $row["id"]; ?></td>

                    <td>
                        <?php echo htmlspecialchars($row["full_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["email"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($row["phone"]); ?>
                    </td>

                </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="4">No Negative Patient Found</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="healthofficerdashboard.php" class="back-btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>
