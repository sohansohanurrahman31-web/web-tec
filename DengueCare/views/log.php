<!DOCTYPE html>
<html>

<head>
    <title>Patient Details</title>
    <link rel="stylesheet" href="../views/dashboard.css">
</head>

<body>

<div class="sidebar">

    <h2>Patient Details</h2>

    <hr>

    <a href="log.php" class="active">Home</a>

    <a href="dengue-test.php">Dengue Test</a>

    <a href="red-alert.php">Red Alert Area</a>

    <a href="my-location.php">My Location</a>

    <a href="dengue-status.php">My Dengue Status</a>

    <hr>

    <a href="logout.php">Logout</a>

</div>

<div class="main">

    <div class="topbar">
        <h3>Welcome, <?php echo htmlspecialchars($username); ?></h3>
    </div>

    <div class="welcome">

        <h1>Welcome!</h1>

        <p>Stay Safe, Stay Healthy. Prevent Dengue.</p>

    </div>

    <div class="dashboard">

        <div class="card blue">

            <h2>Dengue Test</h2>

            <p>Know about Dengue test and its details.</p>

            <a href="dengue-test.php">View Details</a>

        </div>

        <div class="card red">

            <h2>Red Alert Area</h2>

            <p>Check high-risk areas for Dengue.</p>

            <a href="red-alert.php">View Areas</a>

        </div>

        <div class="card green">

            <h2>My Location</h2>

            <p>See Dengue situation in your area.</p>

            <a href="my-location.php">Check Now</a>

        </div>

        <div class="card purple">

            <h2>My Dengue Status</h2>

            <p>View your personal Dengue information.</p>

            <a href="dengue-status.php">View Status</a>

        </div>

    </div>

    <div class="notice">

        <h2>Prevent Dengue!</h2>

        <p>
            Remove stagnant water, use mosquito protection
            and keep your surroundings clean.
        </p>

    </div>

    <div class="footer">
        Copyright &copy; <?php echo date("Y"); ?>
    </div>

</div>

</body>
</html>
