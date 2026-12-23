<!DOCTYPE html>
<html>

<head>

    <title>Dengue Status - DengueCare</title>

    <link rel="stylesheet" href="../views/dengue-status.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Patient Dengue Information</p>

</div>

<div class="container">

    <h2>My Dengue Status</h2>

    <table>

        <tr>
            <th colspan="2">Patient Information</th>
        </tr>

        <tr>
            <td>Patient Name</td>
            <td>
                <?php echo htmlspecialchars($patient["full_name"]); ?>
            </td>
        </tr>

        <tr>
            <td>Phone Number</td>
            <td>
                <?php echo htmlspecialchars($patient["phone"]); ?>
            </td>
        </tr>

        <tr>
            <td>District</td>
            <td>
                <?php echo htmlspecialchars($patient["district"]); ?>
            </td>
        </tr>

        <tr>
            <td>Dengue Status</td>
            <td>
                <?php echo htmlspecialchars($patient["dengue_status"] ?? "Not Checked"); ?>
            </td>
        </tr>

        <tr>
            <th colspan="2">Location Information</th>
        </tr>

        <tr>
            <td>Division</td>
            <td>
                <?php echo htmlspecialchars($patient["division"] ?? "Not Added"); ?>
            </td>
        </tr>

        <tr>
            <td>Upazila / Thana</td>
            <td>
                <?php echo htmlspecialchars($patient["upazila"] ?? "Not Added"); ?>
            </td>
        </tr>

        <tr>
            <td>Area</td>
            <td>
                <?php echo htmlspecialchars($patient["area"] ?? "Not Added"); ?>
            </td>
        </tr>

        <tr>
            <td>Road / Street</td>
            <td>
                <?php echo htmlspecialchars($patient["road"] ?? "Not Added"); ?>
            </td>
        </tr>

        <tr>
            <td>Postal Code</td>
            <td>
                <?php echo htmlspecialchars($patient["postal_code"] ?? "Not Added"); ?>
            </td>
        </tr>

    </table>

    <?php if($patient["dengue_status"] == "Positive") { ?>

        <div class="officer-message">

            <h2>Health Officer Message</h2>

            <?php if(!empty($patient["officer_message"])) { ?>

                <p>
                    <?php echo nl2br(htmlspecialchars($patient["officer_message"])); ?>
                </p>

            <?php } else { ?>

                <p>No message from Health Officer yet.</p>

            <?php } ?>

        </div>

    <?php } ?>

    <a href="log.php" class="back">Back to Dashboard</a>

</div>

<div class="footer">

    <p>DengueCare - Dengue Awareness & Prevention Platform</p>

</div>

</body>
</html>
