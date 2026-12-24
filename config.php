<?php

// Session security settings
ini_set('session.use_strict_mode', 1);
ini_set('session.use_only_cookies', 1);

// Session cookie configuration
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => false,
    'httponly' => true,
    'samesite' => 'Lax'
]);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>
