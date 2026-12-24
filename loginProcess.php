<?php

require_once "config.php";

// Check form submission

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $errors = [];

    // Admin login information

    $admin_username = "admin";
    $admin_email = "admin123@gmail.com";
    $admin_password = "admin123";

    // Validation

    if (empty($username)) {
        $errors[] = "Username is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    }

    // Check login information

    if (count($errors) == 0) {

        if (
            $username == $admin_username &&
            $email == $admin_email &&
            $password == $admin_password
        ) {

            // Regenerate session ID

            session_regenerate_id(true);

            // Store admin information

            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_username"] = $username;
            $_SESSION["admin_email"] = $email;

            // Remember Me cookie

            if (isset($_POST["remember"])) {

                setcookie("admin_username", $username, [
                    "expires" => time() + (30 * 24 * 60 * 60),
                    "path" => "/",
                    "secure" => false,
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

            } else {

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

            $_SESSION["login_error"] =
                "Invalid username, email or password.";

            header("Location: adminLogin.php");
            exit();

        }

    } else {

        $_SESSION["login_error"] = implode("<br>", $errors);

        header("Location: adminLogin.php");
        exit();

    }

} else {

    header("Location: adminLogin.php");
    exit();

}

?>
