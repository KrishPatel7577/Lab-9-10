<?php
session_start();

// 1. Clear the $_SESSION array [cite: 135]
$_SESSION = array();

// 2. Remove the session cookie 
// This ensures the browser forgets the session ID
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Destroy the session [cite: 142]
session_destroy();

// 4. Redirect to home page
header("Location: index.php");
exit();
?>