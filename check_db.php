<?php
// Database connection check file
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>MySQL Connection Test</h2>";

// Database credentials
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tummytreat2";

echo "<h3>Connection Details:</h3>";
echo "<p>Hostname: " . $hostname . "</p>";
echo "<p>Username: " . $username . "</p>";
echo "<p>Database: " . $database . "</p>";

// Test connection without database
echo "<h3>Testing connection to MySQL server:</h3>";
try {
    $conn = new mysqli($hostname, $username, $password);
    
    if ($conn->connect_error) {
        echo "<p style='color:red'>Failed to connect to MySQL server: " . $conn->connect_error . "</p>";
        echo "<p>This suggests that the MySQL server is not running or not accessible at the specified hostname.</p>";
        echo "<h3>Troubleshooting Steps:</h3>";
        echo "<ol>";
        echo "<li>Make sure XAMPP is running by checking the XAMPP Control Panel</li>";
        echo "<li>Ensure MySQL service is started in the XAMPP Control Panel (should be green)</li>";
        echo "<li>If MySQL won't start, check the error logs in XAMPP Control Panel</li>";
        echo "<li>Restart XAMPP or your entire system if needed</li>";
        echo "</ol>";
    } else {
        echo "<p style='color:green'>Successfully connected to MySQL server!</p>";
        
        // Test if database exists
        echo "<h3>Testing if database '$database' exists:</h3>";
        $db_select = mysqli_select_db($conn, $database);
        
        if (!$db_select) {
            echo "<p style='color:red'>Database '$database' does not exist!</p>";
            echo "<h3>Troubleshooting Steps:</h3>";
            echo "<ol>";
            echo "<li>Create the database using phpMyAdmin: http://localhost/phpmyadmin/</li>";
            echo "<li>Import your SQL file in phpMyAdmin</li>";
            echo "<li>Check that the database name in your application matches the actual database name</li>";
            echo "</ol>";
        } else {
            echo "<p style='color:green'>Database '$database' exists and is accessible!</p>";
            
            // Test if important tables exist
            $tables_to_check = ['registration', 'admin', 'orders', 'order_items'];
            echo "<h3>Checking important tables:</h3>";
            echo "<ul>";
            
            foreach ($tables_to_check as $table) {
                $result = $conn->query("SHOW TABLES LIKE '$table'");
                if ($result->num_rows > 0) {
                    echo "<li style='color:green'>Table '$table' exists!</li>";
                } else {
                    echo "<li style='color:red'>Table '$table' does not exist!</li>";
                }
            }
            
            echo "</ul>";
        }
        
        $conn->close();
    }
} catch (Exception $e) {
    echo "<p style='color:red'>Exception: " . $e->getMessage() . "</p>";
}
?>

<h3>Next Steps:</h3>
<ol>
    <li>If MySQL is not running, start it using XAMPP Control Panel</li>
    <li>If the database doesn't exist, create it and import your SQL file</li>
    <li>If tables don't exist, run your setup scripts or import the SQL file</li>
    <li>Once issues are fixed, try your application again</li>
</ol> 