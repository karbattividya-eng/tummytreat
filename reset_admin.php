<?php
require_once 'functions.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $conn = connectDB();
    
    // Drop existing admin account
    $conn->query("DELETE FROM admin WHERE email = 'admin@tummytreat.com'");
    echo "Deleted existing admin account<br>";
    
    // Create new password hash directly
    $password = 'admin123';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert new admin account with direct query to ensure proper hash storage
    $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
    $username = 'admin';
    $email = 'admin@tummytreat.com';
    
    $stmt->bind_param("sss", $username, $email, $hash);
    
    if ($stmt->execute()) {
        echo "✓ New admin account created successfully!<br>";
        echo "Username: " . $username . "<br>";
        echo "Email: " . $email . "<br>";
        echo "Password Hash: " . $hash . "<br>";
        
        // Verify the hash
        if (password_verify($password, $hash)) {
            echo "✓ Password hash verification successful<br>";
        } else {
            echo "✗ Password hash verification failed<br>";
        }
        
        // Check the stored data
        $verify = $conn->query("SELECT * FROM admin WHERE email = 'admin@tummytreat.com'");
        if ($verify->num_rows > 0) {
            $admin = $verify->fetch_assoc();
            echo "<br>Stored Admin Account Details:<br>";
            echo "ID: " . $admin['id'] . "<br>";
            echo "Username: " . $admin['username'] . "<br>";
            echo "Email: " . $admin['email'] . "<br>";
            echo "Stored Password Hash: " . $admin['password'] . "<br>";
            
            // Verify the stored hash
            if (password_verify($password, $admin['password'])) {
                echo "✓ Stored password hash verification successful<br>";
            } else {
                echo "✗ Stored password hash verification failed<br>";
            }
        }
    } else {
        echo "✗ Failed to create admin account: " . $stmt->error . "<br>";
    }
    
    $stmt->close();
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?> 