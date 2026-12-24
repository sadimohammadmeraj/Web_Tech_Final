<?php

require_once "config.php";

// Only accept POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: adminLogin.php");
    exit();
}

// Get login information
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Demo credentials (replace with database authentication later)
$adminUsername = "admin";
$adminEmail = "admin123@gmail.com";
$adminPassword = "admin123";

// Validate login information
if (
    $username === $adminUsername &&
    $email === $adminEmail &&
    hash_equals($adminPassword, $password)
) {

    // Regenerate session ID after successful login
    session_regenerate_id(true);

    // Store admin information in session
    $_SESSION["admin_logged_in"] = true;
    $_SESSION["admin_username"] = $username;
    $_SESSION["admin_email"] = $email;

    // Remember username using cookie
    if (isset($_POST["remember"])) {

        setcookie("admin_username", $username, [
            "expires" => time() + (30 * 24 * 60 * 60),
            "path" => "/",
            "secure" => false,
            "httponly" => true,
            "samesite" => "Lax"
        ]);

    } else {

        // Remove existing username cookie
        setcookie("admin_username", "", [
            "expires" => time() - 3600,
            "path" => "/",
            "secure" => false,
            "httponly" => true,
            "samesite" => "Lax"
        ]);

    }

    // Redirect to dashboard
    header("Location: adminDashboard.php");
    exit();

} else {

    // Login failed
    $_SESSION["login_error"] = "Invalid username, email or password.";

    header("Location: adminLogin.php");
    exit();

}

?>
