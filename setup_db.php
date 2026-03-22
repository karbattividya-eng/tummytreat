<?php
// Database setup script
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>TummyTreat Database Setup</h2>";

// Database credentials
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tummytreat2";

echo "<h3>Step 1: Testing MySQL Connection</h3>";
try {
    // Connect without database selection
    $conn = @new mysqli($hostname, $username, $password);
    
    if ($conn->connect_error) {
        echo "<p style='color:red'>❌ MySQL Connection Failed: " . $conn->connect_error . "</p>";
        echo "<div style='background-color:#ffeeee; padding:15px; border-radius:8px; margin:15px 0;'>";
        echo "<h4>Troubleshooting MySQL Connection:</h4>";
        echo "<ol>";
        echo "<li>Open XAMPP Control Panel</li>";
        echo "<li>If MySQL is not running (not green), click the 'Start' button next to MySQL</li>";
        echo "<li>If MySQL won't start, check the logs by clicking the 'Logs' button</li>";
        echo "<li>Common issues include port conflicts (something else using port 3306) or corrupted data files</li>";
        echo "</ol>";
        echo "</div>";
        die("Please fix the MySQL connection issues before continuing.");
    } else {
        echo "<p style='color:green'>✅ Successfully connected to MySQL server!</p>";
        
        echo "<h3>Step 2: Creating/Checking Database</h3>";
        // Try to create the database if it doesn't exist
        if ($conn->query("CREATE DATABASE IF NOT EXISTS `$database`")) {
            echo "<p style='color:green'>✅ Database '$database' is ready!</p>";
            
            // Select the database
            if ($conn->select_db($database)) {
                echo "<h3>Step 3: Database Tables</h3>";
                
                // Check for important tables
                $tables = array(
                    "registration" => "CREATE TABLE `registration` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `full_name` varchar(100) NOT NULL,
                        `mob_no` varchar(10) NOT NULL,
                        `email_id` varchar(100) NOT NULL,
                        `pwd` varchar(255) NOT NULL,
                        `city` varchar(25) NOT NULL,
                        `date` date NOT NULL DEFAULT current_timestamp(),
                        `time` time NOT NULL DEFAULT current_timestamp(),
                        PRIMARY KEY (`id`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
                    
                    "admin" => "CREATE TABLE `admin` (
                        `id` int(11) NOT NULL AUTO_INCREMENT,
                        `username` varchar(50) NOT NULL,
                        `email` varchar(100) NOT NULL,
                        `password` varchar(255) NOT NULL,
                        `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                        PRIMARY KEY (`id`),
                        UNIQUE KEY `email` (`email`)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
                );
                
                echo "<ul>";
                foreach ($tables as $table => $create_sql) {
                    $result = $conn->query("SHOW TABLES LIKE '$table'");
                    if ($result->num_rows > 0) {
                        echo "<li style='color:green'>✅ Table '$table' exists</li>";
                    } else {
                        echo "<li style='color:orange'>⚠️ Table '$table' does not exist - attempting to create...</li>";
                        if ($conn->query($create_sql)) {
                            echo "<li style='color:green'>✅ Created table '$table' successfully!</li>";
                            
                            // If we created admin table, create a default admin user
                            if ($table == "admin") {
                                $admin_username = "admin";
                                $admin_email = "admin@tummytreat.com";
                                $admin_password = password_hash("admin123", PASSWORD_DEFAULT);
                                
                                $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
                                $stmt->bind_param("sss", $admin_username, $admin_email, $admin_password);
                                
                                if ($stmt->execute()) {
                                    echo "<li style='color:green'>✅ Created default admin user (admin@tummytreat.com / admin123)</li>";
                                } else {
                                    echo "<li style='color:red'>❌ Failed to create admin user: " . $stmt->error . "</li>";
                                }
                                $stmt->close();
                            }
                        } else {
                            echo "<li style='color:red'>❌ Failed to create table '$table': " . $conn->error . "</li>";
                        }
                    }
                }
                echo "</ul>";
                
                echo "<h3>Setup Complete!</h3>";
                echo "<p>You can now try to <a href='login.php'>log in</a> to your application.</p>";
            } else {
                echo "<p style='color:red'>❌ Could not select database: " . $conn->error . "</p>";
            }
        } else {
            echo "<p style='color:red'>❌ Failed to create database: " . $conn->error . "</p>";
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Exception: " . $e->getMessage() . "</p>";
}
?> 