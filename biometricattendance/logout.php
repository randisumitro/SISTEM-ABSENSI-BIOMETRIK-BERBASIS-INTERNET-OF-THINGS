<?php
session_start();

// Log logout activity before destroying session
include 'functions.php';
$username = $_SESSION['username'] ?? 'Unknown';
logActivity('LOGOUT', "User $username logout", null);

// Clear all session data
$_SESSION = array();

// Destroy session cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
