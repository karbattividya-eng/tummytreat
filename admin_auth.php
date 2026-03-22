<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkAdminAuth() {
    // Check if admin is not logged in
    if (!isset($_SESSION['admin_id'])) {
        header("Location: admin_login.php");
        exit();
    }
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

function adminLogout() {
    // Unset all session variables
    $_SESSION = array();
    
    // Destroy the session
    session_destroy();
    
    // Redirect to admin login
    header("Location: admin_login.php");
    exit();
}
?> 