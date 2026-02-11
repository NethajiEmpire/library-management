<?php
// session_start();
// session_destroy();
// header("Location: login.php");

session_start();

$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Delete remember me cookie
setcookie("remember_user", "", time() - 3600, "/");

// Redirect to login page with logout message
header("Location: login.php?loggedout=" . urlencode("You have been successfully logged out."));
exit();