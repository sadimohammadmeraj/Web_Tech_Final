<?php

require_once "config.php";

// Remove all session variables
$_SESSION = [];

// Destroy session cookie
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(session_name(), "", [
        "expires" => time() - 3600,
        "path" => $params["path"],
        "domain" => $params["domain"],
        "secure" => $params["secure"],
        "httponly" => $params["httponly"],
        "samesite" => $params["samesite"]
    ]);

}

// Destroy PHP session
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
