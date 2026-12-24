<?php

require_once "config.php";

// If admin is already logged in

if (isset($_SESSION["admin_logged_in"])) {

    if ($_SESSION["admin_logged_in"] == true) {

        header("Location: adminDashboard.php");
        exit();

    }

}

// Remember username using cookie

$remembered_username = "";

if (isset($_COOKIE["admin_username"])) {

    $remembered_username = $_COOKIE["admin_username"];

}

// Login error message

$error = "";

if (isset($_SESSION["login_error"])) {

    $error = $_SESSION["login_error"];

    unset($_SESSION["login_error"]);

}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link rel="stylesheet" href="adminLogin.css">
</head>

<body>

    <h2>Admin Login</h2>

    <?php

    if (!empty($error)) {

        echo "<p style='color:red;'>$error</p>";

    }

    ?>

    <form action="loginProcess.php" method="POST">

        <label>Username:</label>
        <input
            type="text"
            name="username"
            value="<?php echo htmlspecialchars($remembered_username); ?>"
            required
        >

        <br><br>

        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Password:</label>
        <input type="password" name="password" required>

        <br><br>

        <input type="checkbox" name="remember" value="yes">
        Remember Me

        <br><br>

        <input type="submit" value="Login">

    </form>

</body>
</html>
