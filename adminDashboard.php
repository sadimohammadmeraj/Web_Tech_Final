<?php

require_once "config.php";

// Check admin login

if (!isset($_SESSION["admin_logged_in"])) {

    header("Location: adminLogin.php");
    exit();

}

if ($_SESSION["admin_logged_in"] != true) {

    header("Location: adminLogin.php");
    exit();

}

// Get admin username

$admin_username = $_SESSION["admin_username"];

?>

<!DOCTYPE html>
<html>
<head>

    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="adminDashboard.css">

</head>

<body>

    <h2>Admin Dashboard</h2>

    <h3>
        Welcome,
        <?php echo htmlspecialchars($admin_username); ?>
    </h3>

    <hr>

    <h3>ADMIN PANEL</h3>

    <ul>

        <li><a href="adminDashboard.php">Dashboard</a></li>

        <li><a href="manageUsers.html">Manage Users</a></li>

        <li><a href="modifyUniversity.html">Modify</a></li>

        <li><a href="notifications.html">Notifications</a></li>

        <li><a href="settings.html">Settings</a></li>

        <li><a href="profile.html">Profile</a></li>

        <li><a href="reports.html">Reports</a></li>

        <li><a href="logout.php">Logout</a></li>

    </ul>

    <hr>

    <h3>Dashboard Overview</h3>

    <p>Total Users: 0</p>

    <p>Total Notifications: 0</p>

    <p>Recent Activities</p>

</body>
</html>
