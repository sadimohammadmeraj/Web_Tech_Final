<?php

require_once "config.php";

// Already logged in? Go to dashboard
if (isset($_SESSION["admin_logged_in"]) &&
    $_SESSION["admin_logged_in"] === true) {

    header("Location: adminDashboard.php");
    exit();
}

// Get remembered username
$rememberedUsername = $_COOKIE["admin_username"] ?? "";

// Get login error
$error = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login Page</title>

    <link rel="stylesheet" href="adminLogin.css">
</head>

<body>

    <div class="container">

        <!-- Left Side: Login Form -->
        <div class="login-section">

            <h1>Admin Login</h1>

            <p class="subtitle">
                Welcome back! Please login to Admin account.
            </p>

            <form id="adminForm" action="loginProcess.php" method="POST">

                <div class="adminLogin-group">

                    <label for="username">User Name</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter your name"
                        value="<?php echo htmlspecialchars($rememberedUsername); ?>"
                        required
                    >

                </div>

                <div class="adminLogin-group">

                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        required
                    >

                </div>

                <div class="adminLogin-group">

                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >

                    <div class="forgot-password">
                        <a href="forgetPassword.html">
                            Forgot Password?
                        </a>
                    </div>

                </div>

                <!-- Remember Me Cookie -->
                <div class="adminLogin-group">

                    <label>
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            <?php echo $rememberedUsername !== "" ? "checked" : ""; ?>
                            style="width: auto;"
                        >
                        Remember Me
                    </label>

                </div>

                <!-- Error Message -->
                <?php if ($error !== ""): ?>

                    <p style="color: red; margin-bottom: 15px;">
                        <?php echo htmlspecialchars($error); ?>
                    </p>

                <?php endif; ?>

                <div class="button-group">

                    <button type="submit">Login</button>

                    <button type="reset" class="clear-btn">
                        Clear
                    </button>

                </div>

            </form>

        </div>

        <!-- Right Side: Image -->
        <div class="image-section">

            <img src="admin.jpg" alt="Admin Illustration">

            <h2>Admin LogIn</h2>

            <p>Manage Admission Orbit Website.</p>

        </div>

    </div>

</body>
</html>
