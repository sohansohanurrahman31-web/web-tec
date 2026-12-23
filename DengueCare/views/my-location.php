<!DOCTYPE html>
<html>

<head>

    <title>My Location - DengueCare</title>

    <link rel="stylesheet" href="../views/my-location.css">

</head>

<body>

<div class="header">

    <h1>DengueCare</h1>

    <p>My Location Details</p>

</div>


<div class="container">

    <h2>Patient Information</h2>

    <div class="details">

        <div class="detail-row">

            <span>Patient Name</span>

            <strong>
                <?php echo htmlspecialchars($patient["full_name"]); ?>
            </strong>

        </div>


        <div class="detail-row">

            <span>Phone Number</span>

            <strong>
                <?php echo htmlspecialchars($patient["phone"]); ?>
            </strong>

        </div>


        <div class="detail-row">

            <span>District</span>

            <strong>
                <?php echo htmlspecialchars($patient["district"]); ?>
            </strong>

        </div>


        <div class="detail-row">

            <span>Dengue Status</span>

            <strong>
                <?php echo htmlspecialchars($patient["dengue_status"] ?? "Not Checked"); ?>
            </strong>

        </div>

    </div>


    <h2>Location Information</h2>


    <?php if($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>


    <form method="POST" action="my-location.php">

        <label>Division</label>

        <input
            type="text"
            name="division"
            placeholder="Enter Division"
            required
        >


        <label>Upazila / Thana</label>

        <input
            type="text"
            name="upazila"
            placeholder="Enter Upazila or Thana"
            required
        >


        <label>Area</label>

        <input
            type="text"
            name="area"
            placeholder="Enter Area"
            required
        >


        <label>Road / Street</label>

        <input
            type="text"
            name="road"
            placeholder="Enter Road or Street"
        >


        <label>Postal Code</label>

        <input
            type="text"
            name="postal_code"
            placeholder="Enter Postal Code"
        >


        <button type="submit">
            Save Location Details
        </button>

    </form>


    <a href="log.php" class="back">
        Back to Dashboard
    </a>

</div>


<div class="footer">

    <p>DengueCare - Dengue Awareness & Prevention Platform</p>

</div>

</body>
</html>
