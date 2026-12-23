<!DOCTYPE html>
<html>

<head>

    <title>Health Officer Dashboard - DengueCare</title>

    <link rel="stylesheet" href="../views/healthofficerdashboard.css">

</head>

<body>

<div class="header">

    <div class="header-title">

        <h1>DengueCare</h1>

        <div class="line"></div>

        <h2>Health Officer Dashboard</h2>

    </div>

    <div class="officer-info">

        <p>Health Officer:</p>

        <h3><?php echo htmlspecialchars($officer_name); ?></h3>

    </div>

</div>


<div class="dashboard-container">

    <div class="dashboard-cards">

       <a href="healthofficer-patients.php"
   class="card all-patient">

    <h2>All Patient</h2>

</a>


       <a href="healthofficer-positive.php" class="card positive">
    <h2>Positive</h2>
</a>


       <a href="healthofficer-negative.php" class="card negative">

    <h2>Negative</h2>

</a>

    </div>

</div>

</body>

</html>
