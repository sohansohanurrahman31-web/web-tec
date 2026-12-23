<!DOCTYPE html>
<html>

<head>

    <title>DengueCare Admin Dashboard</title>

    <link rel="stylesheet" href="../views/admin.css">

</head>

<body>

<!-- Sidebar -->

<div class="sidebar">

    <h2>DengueCare</h2>

    <p class="admin-title">ADMIN DASHBOARD</p>

    <a href="admindashboard.php?page=dashboard"
       class="<?php echo $page == 'dashboard' ? 'active' : ''; ?>">
       Dashboard
    </a>

    <a href="admindashboard.php?page=patients"
       class="<?php echo $page == 'patients' ? 'active' : ''; ?>">
       View All Patients
    </a>

    <a href="admindashboard.php?page=locations"
       class="<?php echo $page == 'locations' ? 'active' : ''; ?>">
       View All Patient Locations
    </a>

    <a href="admindashboard.php?page=search"
       class="<?php echo $page == 'search' ? 'active' : ''; ?>">
       Search Patient
    </a>

    <a href="admindashboard.php?page=delete"
       class="<?php echo $page == 'delete' ? 'active' : ''; ?>">
       Delete Patient
    </a>

    <div class="sidebar-bottom">

        <a href="adminpanel.php">
            Admin Panel
        </a>

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</div>


<!-- Main Content -->

<div class="main-content">


<?php if($page == "dashboard") { ?>

    <h1>Dashboard</h1>

    <p class="subtitle">Welcome to DengueCare Admin Dashboard</p>

    <div class="cards">

        <div class="card">
            <h3>Total Patients</h3>
            <h1><?php echo $total_patients; ?></h1>
        </div>

        <div class="card">
            <h3>Positive Patients</h3>
            <h1><?php echo $positive; ?></h1>
        </div>

        <div class="card">
            <h3>Negative Patients</h3>
            <h1><?php echo $negative; ?></h1>
        </div>

        <div class="card">
            <h3>Total Locations</h3>
            <h1><?php echo $total_locations; ?></h1>
        </div>

    </div>


<?php } elseif($page == "patients") { ?>

    <h1>View All Patients</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>District</th>
                <th>Dengue Status</th>
            </tr>

            <?php

            foreach($patients as $row)
            {

            ?>

            <tr>

                <td><?php echo $row["id"]; ?></td>

                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($row["email"]); ?></td>

                <td><?php echo htmlspecialchars($row["phone"]); ?></td>

                <td><?php echo htmlspecialchars($row["district"]); ?></td>

                <td><?php echo htmlspecialchars($row["dengue_status"] ?? "Not Checked"); ?></td>

            </tr>

            <?php } ?>

        </table>

    </div>


<?php } elseif($page == "locations") { ?>

    <h1>View All Patient Locations</h1>

    <div class="table-box">

        <table>

            <tr>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>District</th>
                <th>Division</th>
                <th>Upazila</th>
                <th>Area</th>
                <th>Road</th>
                <th>Postal Code</th>
            </tr>

            <?php

            foreach($patients as $row)
            {

            ?>

            <tr>

                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($row["phone"]); ?></td>

                <td><?php echo htmlspecialchars($row["district"]); ?></td>

                <td><?php echo htmlspecialchars($row["division"] ?? "Not Added"); ?></td>

                <td><?php echo htmlspecialchars($row["upazila"] ?? "Not Added"); ?></td>

                <td><?php echo htmlspecialchars($row["area"] ?? "Not Added"); ?></td>

                <td><?php echo htmlspecialchars($row["road"] ?? "Not Added"); ?></td>

                <td><?php echo htmlspecialchars($row["postal_code"] ?? "Not Added"); ?></td>

            </tr>

            <?php } ?>

        </table>

    </div>


<?php } elseif($page == "search") { ?>

    <h1>Search Patient</h1>

    <form method="GET" action="admindashboard.php" class="search-form">

        <input type="hidden" name="page" value="search">

        <input type="text"
               name="keyword"
               placeholder="Enter Patient Name, Email or Phone"
               value="<?php echo htmlspecialchars($_GET["keyword"] ?? ""); ?>">

        <button type="submit">Search</button>

    </form>

    <?php

    if($searched)
    {

    ?>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>District</th>
                <th>Status</th>
            </tr>

            <?php foreach($patients as $row) { ?>

            <tr>

                <td><?php echo $row["id"]; ?></td>

                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($row["email"]); ?></td>

                <td><?php echo htmlspecialchars($row["phone"]); ?></td>

                <td><?php echo htmlspecialchars($row["district"]); ?></td>

                <td><?php echo htmlspecialchars($row["dengue_status"] ?? "Not Checked"); ?></td>

            </tr>

            <?php } ?>

        </table>

    </div>

    <?php

    }

    ?>


<?php } elseif($page == "delete") { ?>

    <h1>Delete Patient</h1>

    <p class="subtitle">Enter Patient ID to Delete</p>

    <?php if($message != "") { ?>

        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <!-- Delete Form -->

    <form method="POST"
          action="admindashboard.php?page=delete"
          class="delete-form"
          onsubmit="return confirm('Are you sure you want to delete this patient?');">

        <label>Patient ID</label>

        <input type="number"
               name="patient_id"
               placeholder="Enter Patient ID"
               min="1"
               required>

        <button type="submit" name="delete_patient" class="delete-btn">
            Delete Patient
        </button>

    </form>


    <!-- All Patient List -->

    <h2>All Patient List</h2>

    <div class="table-box">

        <table>

            <tr>
                <th>ID</th>
                <th>Patient Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>District</th>
                <th>Dengue Status</th>
            </tr>

            <?php

            if(count($patients) > 0)
            {

                foreach($patients as $row)
                {

            ?>

            <tr>

                <td><?php echo $row["id"]; ?></td>

                <td><?php echo htmlspecialchars($row["full_name"]); ?></td>

                <td><?php echo htmlspecialchars($row["email"]); ?></td>

                <td><?php echo htmlspecialchars($row["phone"]); ?></td>

                <td><?php echo htmlspecialchars($row["district"]); ?></td>

                <td><?php echo htmlspecialchars($row["dengue_status"] ?? "Not Checked"); ?></td>

            </tr>

            <?php

                }

            }
            else
            {

            ?>

            <tr>
                <td colspan="6">No Patient Found</td>
            </tr>

            <?php } ?>

        </table>

    </div>

<?php } ?>


</div>

</body>
</html>
