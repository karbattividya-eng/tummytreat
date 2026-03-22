<?php
require_once 'functions.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Create admin table if it doesn't exist
    $conn = connectDB();
    
    echo "Database connection successful!<br>";

    $create_table_sql = "CREATE TABLE IF NOT EXISTS admin (
        id INT(11) NOT NULL AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        UNIQUE KEY username (username),
        UNIQUE KEY email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";

    if ($conn->query($create_table_sql) === TRUE) {
        echo "Admin table created successfully<br>";
    } else {
        echo "Error creating admin table: " . $conn->error . "<br>";
    }

    // Check if admin account already exists
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    $row = $result->fetch_assoc();
    echo "Current admin count: " . $row['count'] . "<br>";

    if ($row['count'] == 0) {
        // Create default admin account
        $default_admin = array(
            'username' => 'admin',
            'email' => 'admin@tummytreat.com',
            'password' => 'admin123'
        );

        // First, let's verify the password hashing
        $hashed_password = password_hash($default_admin['password'], PASSWORD_DEFAULT);
        echo "Password hash generated: " . $hashed_password . "<br>";

        if (createAdmin($default_admin['username'], $default_admin['email'], $default_admin['password'])) {
            echo "Default admin account created successfully<br>";
            echo "Email: " . $default_admin['email'] . "<br>";
            echo "Password: " . $default_admin['password'] . "<br>";
            
            // Verify the inserted data
            $verify_sql = "SELECT * FROM admin WHERE email = ?";
            $stmt = $conn->prepare($verify_sql);
            $stmt->bind_param("s", $default_admin['email']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($row = $result->fetch_assoc()) {
                echo "Admin account verification:<br>";
                echo "ID: " . $row['id'] . "<br>";
                echo "Username: " . $row['username'] . "<br>";
                echo "Email: " . $row['email'] . "<br>";
                echo "Stored Password Hash: " . $row['password'] . "<br>";
            } else {
                echo "Error: Could not verify admin account creation<br>";
            }
            $stmt->close();
        } else {
            echo "Error creating default admin account<br>";
        }
    } else {
        // Let's see what admin accounts exist
        $result = $conn->query("SELECT id, username, email FROM admin");
        echo "Existing admin accounts:<br>";
        while ($row = $result->fetch_assoc()) {
            echo "ID: " . $row['id'] . ", Username: " . $row['username'] . ", Email: " . $row['email'] . "<br>";
        }
    }

    $conn->close();
    
} catch (Exception $e) {
    echo "An error occurred: " . $e->getMessage() . "<br>";
}
?> 