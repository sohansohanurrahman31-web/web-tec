<!DOCTYPE html>
<html>

<head>

    <title>Admin Panel - DengueCare</title>

    <link rel="stylesheet" href="../views/admin.css">

</head>

<body>

<div class="sidebar">

    <h2>DengueCare</h2>

    <p class="admin-title">ADMIN PANEL</p>

    <a href="admindashboard.php?page=dashboard">
        Dashboard
    </a>

    <a href="admindashboard.php?page=patients">
        View All Patients
    </a>

    <a href="admindashboard.php?page=locations">
        View All Patient Locations
    </a>

    <a href="admindashboard.php?page=search">
        Search Patient
    </a>

    <a href="admindashboard.php?page=delete">
        Delete Patient
    </a>

    <a href="adminpanel.php" class="active">
        Admin Panel
    </a>

    <div class="sidebar-bottom">

        <a href="logout.php" class="logout">
            Logout
        </a>

    </div>

</div>


<div class="main-content">

    <h1>Admin Panel</h1>

    <p class="subtitle">Manage Admin Accounts</p>

    <div class="cards">

       <a href="addadmin.php" class="admin-card">
    <h2>+ Add Admin</h2>
    <p>Create a new admin account</p>
</a>


        <a href="delete-admin.php" class="admin-card">

            <h2>Delete Admin</h2>

            <p>Remove an admin account</p>

        </a>


        <a href="search-admin.php" class="admin-card">

            <h2>Search Admin</h2>

            <p>Find an admin account</p>

        </a>


        <a href="change-admin-password.php" class="admin-card">

            <h2>Change Password</h2>

            <p>Update admin password</p>

        </a>

    </div>

</div>

</body>

</html>
