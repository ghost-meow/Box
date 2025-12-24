<?php
/**
 * Logout Controller
 * Securely terminates the user session and clears browser cookies.
 */

session_start();

// 1. Clear all session variables in memory
$_SESSION = array();

// 2. Terminate the session cookie on the browser
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), 
        '', 
        time() - 42000,
        $params["path"], 
        $params["domain"],
        $params["secure"], 
        $params["httponly"]
    );
}

// 3. Destroy the session on the server
session_destroy();

// 4. Redirect to login with a logout flag for the UI
header("Location: login.php?status=logged_out");
exit;
