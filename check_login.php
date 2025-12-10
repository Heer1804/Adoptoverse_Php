<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If user not logged in, redirect to login page
if (!isset($_SESSION['username'])) {
    // Save the current page user was trying to visit
    $redirect = basename($_SERVER['PHP_SELF']);
    if (!empty($_SERVER['QUERY_STRING'])) {
        $redirect .= '?' . $_SERVER['QUERY_STRING'];
    }
    
    header("Location: ../login.php?redirect=" . urlencode($redirect));
    exit();
}
?>
