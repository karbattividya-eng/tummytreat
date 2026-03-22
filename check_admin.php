<?php
require_once 'functions.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Admin Table Check</h2>";

try {
    $conn = connectDB();
    
    // Check if admin table exists
    $table_check = $conn->query("SHOW TABLES LIKE 'admin'");
    if ($table_check->num_rows > 0) {
        echo "✓ Admin table exists<br>";
        
        // Check table structure
        $structure = $conn->query("DESCRIBE admin");
        echo "<h3>Table Structure:</h3>";
        echo "<pre>";
        while ($row = $structure->fetch_assoc()) {
            print_r($row);
        }
        echo "</pre>";
        
        // Check existing admin accounts
        $admins = $conn->query("SELECT id, username, email, password FROM admin");
        echo "<h3>Existing Admin Accounts:</h3>";
        if ($admins->num_rows > 0) {
            while ($admin = $admins->fetch_assoc()) {
                echo "ID: " . $admin['id'] . "<br>";
                echo "Username: " . $admin['username'] . "<br>";
                echo "Email: " . $admin['email'] . "<br>";
                echo "Password Hash: " . $admin['password'] . "<br><br>";
            }
        } else {
            echo "No admin accounts found.<br>";
            
            // Create new admin account
            echo "<h3>Creating new admin account...</h3>";
            $result = createAdmin('admin', 'admin@tummytreat.com', 'admin123');
            if ($result) {
                echo "✓ Admin account created successfully!<br>";
                
                // Verify the new account
                $verify = $conn->query("SELECT * FROM admin WHERE email = 'admin@tummytreat.com'");
                $new_admin = $verify->fetch_assoc();
                echo "<br>New Admin Account Details:<br>";
                echo "ID: " . $new_admin['id'] . "<br>";
                echo "Username: " . $new_admin['username'] . "<br>";
                echo "Email: " . $new_admin['email'] . "<br>";
                echo "Password Hash: " . $new_admin['password'] . "<br>";
            } else {
                echo "✗ Failed to create admin account<br>";
            }
        }
    } else {
        echo "✗ Admin table does not exist<br>";
        
        // Create the admin table
        echo "<h3>Creating admin table...</h3>";
        $create_table = "CREATE TABLE admin (
            id INT(11) NOT NULL AUTO_INCREMENT,
            username VARCHAR(50) NOT NULL,
            email VARCHAR(100) NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            UNIQUE KEY username (username),
            UNIQUE KEY email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
        
        if ($conn->query($create_table)) {
            echo "✓ Admin table created successfully!<br>";
            
            // Create default admin account
            echo "<h3>Creating default admin account...</h3>";
            $result = createAdmin('admin', 'admin@tummytreat.com', 'admin123');
            if ($result) {
                echo "✓ Admin account created successfully!<br>";
            } else {
                echo "✗ Failed to create admin account<br>";
            }
        } else {
            echo "✗ Failed to create admin table: " . $conn->error . "<br>";
        }
    }
    
    // Test password verification
    echo "<h3>Testing Password Verification:</h3>";
    $test_result = validateAdminLogin('admin@tummytreat.com', 'admin123');
    if ($test_result) {
        echo "✓ Password verification successful!<br>";
    } else {
        echo "✗ Password verification failed<br>";
    }
    
    $conn->close();
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
?> 