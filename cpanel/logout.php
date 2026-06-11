<?php
// Start session securely
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_secure' => true,    // Only send cookies over HTTPS
        'cookie_httponly' => true,  // Make cookies inaccessible to JavaScript
        'use_strict_mode' => true   // Prevent session fixation
    ]);
}

// Regenerate session ID to prevent session fixation
session_regenerate_id(true);

// Unset all session variables
$_SESSION = [];

// Expire session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(
        session_name(), 
        '', 
        time() - 3600, 
        '/', 
        $_SERVER['HTTP_HOST'], 
        isset($_SERVER['HTTPS']), 
        true
    );
}

// Destroy session
session_destroy();

// Clear any remaining session data
if (function_exists('session_reset')) {
    session_reset();
}

// Additional security headers (optional)
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Redirect to login page with a timestamp to prevent caching
header("Location: login.php?logout=" . time());
exit();
?>