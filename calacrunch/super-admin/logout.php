<?php
session_start();

// Clear all session variables
$_SESSION = array();

// Destroy the session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Destroy the session
session_destroy();

// Check if the user was an admin or regular user and redirect appropriately
// Since session is destroyed, we'll redirect to the main page for all users
// Admin can log back in through the main page if needed
header("Location: ../index.php?logout=success");
exit;
?>