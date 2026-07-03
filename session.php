<?php
session_start();

// Session Timeout Duration (in seconds)
$timeout_duration = 900; // 15 minutes = 900 seconds

// Check if user is logged in
if (!isset($_SESSION['userid'])) {
    header("Location: login-register.php");
    exit();
}

// Session timeout check
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
    // Last request was more than 15 minutes ago
    session_unset();     // Unset $_SESSION
    session_destroy();   // Destroy session data
    header("Location: login-register.php?timeout=1"); // Redirect with timeout flag
    exit();
}

// Update last activity time stamp
$_SESSION['LAST_ACTIVITY'] = time();
?>