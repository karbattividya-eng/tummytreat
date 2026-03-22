<?php
require_once 'admin_auth.php';

// Update last login time
if (isset($_SESSION['admin_id'])) {
    // Connect to database and update last login time
    require_once 'functions.php';
    $conn = connectDB();
    
    // Record logout time as last login
    $stmt = $conn->prepare("UPDATE admin SET last_login = NOW() WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    
    $conn->close();
}

// Log the admin out
adminLogout();

// This code will not be executed because adminLogout() includes an exit() statement
// But just in case that function changes in the future:
header("Location: admin_login.php");
exit;
?> 