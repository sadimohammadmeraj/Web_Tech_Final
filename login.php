
<?php
session_start();

$email = $_COOKIE["remember_email"] ?? "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    require_once "db_connect.php";

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Remember email
    if (isset($_POST["rememberEmail"])) {

        setcookie(
            "remember_email",
            $email,
            time() + (86400 * 30),
            "/",
            "",
            false,
            true
        );

    } else {

        setcookie("remember_email", "", time() - 3600, "/");
    }

    // Validate fields
    if (empty($email) || empty($password)) {

        $error = "Please enter your email and password.";

    } else {

        // Find user
        $sql = "SELECT UserID, FullName, Email, Password,
                Gender, `Group`
                FROM Users
                WHERE Email = ?";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {

                $user = $result->fetch_assoc();

                // Verify password
                if (password_verify($password, $user["Password"])) {

                    session_regenerate_id(true);

                    $_SESSION["UserID"] = $user["UserID"];
                    $_SESSION["FullName"] = $user["FullName"];
                    $_SESSION["Email"] = $user["Email"];
                    $_SESSION["Gender"] = $user["Gender"];
                    $_SESSION["Group"] = $user["Group"];

                    $stmt->close();
                    $conn->close();

                    header("Location: choose.html");
                    exit();

                } else {

                    $error = "Incorrect email or password.";

                }

            } else {

                $error = "Incorrect email or password.";

            }

            $stmt->close();

        } else {

            $error = "Database query failed: " . $conn->error;

        }

        $conn->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Page</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>

<div class="container">

    <h1>Login</h1>

    <!-- Password Change Success -->
    <?php if (isset($_GET["changed"]) && $_GET["changed"] === "success") { ?>

        <p style="color: green; text-align: center;">
            Password changed successfully!
            Please login with your new password.
        </p>

    <?php } ?>

    <!-- Login Error -->
    <?php if (!empty($error)) { ?>

        <p style="color: red; text-align: center;">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php } ?>

    <form id="loginForm" method="POST" action="login.php" novalidate>

        <div class="form-group">

            <label for="email">Email:</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                value="<?php echo htmlspecialchars($email); ?>"
            >

            <span class="error" id="emailError"></span>

        </div>

        <div class="form-group">

            <label for="password">Password:</label>

            <input
                type="password"
                id="password"
                name="password"
                placeholder="Enter your password"
            >

            <span class="error" id="passwordError"></span>

        </div>

        <div class="remember-box">

            <input
                type="checkbox"
                id="rememberEmail"
                name="rememberEmail"
                <?php echo isset($_COOKIE["remember_email"]) ? "checked" : ""; ?>
            >

            <label for="rememberEmail">Remember My Email</label>

        </div>

        <button type="submit">Login</button>

        <button type="button" id="forgotBtn" class="secondary">
            Forgot Password
        </button>

        <!-- Change Password Navigation -->
        <a href="changePassword.php" class="secondary">
            Change Password
        </a>

        <a href="registration.php" class="back-button">
            Back to Sign Up
        </a>

        <a href="next.html" class="back-button">
            Back
        </a>

    </form>

</div>

<script src="login.js"></script>

</body>
</html>
