<!DOCTYPE html>
<html>

<head>

    <title>Positive Patients - DengueCare</title>

    <link rel="stylesheet" href="../views/healthofficer-positive.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>Positive Patient Information</p>

</div>

<div class="container">

    <h2>Positive Patients</h2>

    <?php if(!empty($message)) { ?>

        <div class="<?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>

    <?php } ?>

    <div class="table-container">

        <table>

            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Health Officer Message</th>
            </tr>

            <?php if(count($patients) > 0) { ?>

                <?php foreach($patients as $row) { ?>

                    <tr>

                        <td>
                            <?php echo htmlspecialchars($row["id"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["full_name"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["email"]); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row["phone"]); ?>
                        </td>

                        <td>

                            <form method="POST" action="healthofficer-positive.php">

                                <input
                                    type="hidden"
                                    name="patient_id"
                                    value="<?php echo htmlspecialchars($row["id"]); ?>"
                                >

                                <textarea
                                    name="officer_message"
                                    placeholder="Write message for patient..."
                                    required
                                ><?php echo htmlspecialchars($row["officer_message"] ?? ""); ?></textarea>

                                <button type="submit">
                                    Send Message
                                </button>

                            </form>

                        </td>

                    </tr>

                <?php } ?>

            <?php } else { ?>

                <tr>
                    <td colspan="5">No Positive Patient Found.</td>
                </tr>

            <?php } ?>

        </table>

    </div>

    <a href="healthofficerdashboard.php" class="back">
        Back to Dashboard
    </a>

</div>

<div class="footer">

    <p>DengueCare - Dengue Awareness & Prevention Platform</p>

</div>

</body>
</html>
