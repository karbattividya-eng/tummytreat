<?php
require_once 'functions.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to database
$conn = connectDB();

// Debug information
$debug_info = '';
$success = false;

// Check current admin account status
$result = $conn->query("SELECT id, username, email, password FROM admin");
$admin_accounts = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $admin_accounts[] = $row;
    }
    
    $debug_info .= "Found " . count($admin_accounts) . " admin account(s).\n\n";
    
    // Check each admin account
    foreach ($admin_accounts as $account) {
        $debug_info .= "Account ID: " . $account['id'] . "\n";
        $debug_info .= "Username: " . $account['username'] . "\n";
        $debug_info .= "Email: " . $account['email'] . "\n";
        $debug_info .= "Current password hash: " . $account['password'] . "\n";
        
        // Check if password hash is invalid
        if ($account['password'] === '0' || strlen($account['password']) < 20) {
            $debug_info .= "Password hash is invalid. Updating...\n";
            
            // Create new password hash
            $default_password = "admin123";
            $new_hash = password_hash($default_password, PASSWORD_DEFAULT);
            
            // Update admin password
            $stmt = $conn->prepare("UPDATE admin SET password = ? WHERE id = ?");
            $stmt->bind_param("si", $new_hash, $account['id']);
            
            if ($stmt->execute()) {
                $debug_info .= "Password reset successfully.\n";
                $debug_info .= "New credentials:\n";
                $debug_info .= "Email: " . $account['email'] . "\n";
                $debug_info .= "Password: " . $default_password . "\n";
                $success = true;
            } else {
                $debug_info .= "Failed to update password: " . $stmt->error . "\n";
            }
            
            $stmt->close();
        } else {
            $debug_info .= "Password hash appears valid.\n";
        }
        
        $debug_info .= "\n";
    }
} else {
    $debug_info .= "No admin accounts found. Please run fix_admin_panel.php first.\n";
}

// Close database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Admin Password - TummyTreat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .next-steps {
            background-color: #f0f8ff;
            padding: 15px;
            border-radius: 5px;
            border-left: 5px solid #0d6efd;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h2>TummyTreat Admin Password Fix</h2>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Admin Password Reset Successfully!</h4>
                        <p>The admin password has been reset. You can now login with the default password.</p>
                        <hr>
                        <p class="mb-0">You can now <a href="admin_login.php" class="alert-link">login to the admin panel</a> using the updated credentials shown in the debug information below.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning">
                        <h4 class="alert-heading">No Changes Made</h4>
                        <p>Either no admin accounts were found or all existing accounts have valid password hashes.</p>
                        <hr>
                        <p class="mb-0">Please check the debug information below for details.</p>
                    </div>
                <?php endif; ?>

                <div class="next-steps mt-4">
                    <h4>Next Steps:</h4>
                    <ol>
                        <li>If the password was reset, try logging in to the admin panel using the updated credentials.</li>
                        <li>After logging in, immediately change your password to something secure through the admin settings.</li>
                        <li>If you still can't log in, try running <a href="fix_admin_panel.php">fix_admin_panel.php</a> to recreate the admin account.</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Debug Information</h5>
            </div>
            <div class="card-body">
                <pre><?php echo htmlspecialchars($debug_info); ?></pre>
            </div>
        </div>
    </div>
</body>
</html> 