<?php

require_once "config.php";

// Remove all session variables

$_SESSION = [];

// Remove session cookie

if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 3600,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );

}

// Destroy session

session_destroy();

// Remove Remember Me cookie

setcookie("admin_username", "", [
    "expires" => time() - 3600,
    "path" => "/",
    "secure" => false,
    "httponly" => true,
    "samesite" => "Lax"
]);

// Redirect to login page

header("Location: adminLogin.php");
exit();

?>
