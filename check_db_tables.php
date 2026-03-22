<?php
// Database connection details
$server = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

// Create database connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

echo "<h2>Database Table Check</h2>";

// Function to check if a table exists
function tableExists($conn, $tableName) {
    $result = mysqli_query($conn, "SHOW TABLES LIKE '$tableName'");
    return mysqli_num_rows($result) > 0;
}

// Function to get table structure
function getTableStructure($conn, $tableName) {
    $result = mysqli_query($conn, "DESCRIBE $tableName");
    $structure = [];
    
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $structure[] = $row;
        }
    }
    
    return $structure;
}

// Array of tables to check
$tables = [
    'orders',
    'order_items',
    'payment_logs',
    'razorpay_webhook_events'
];

// Check each table
foreach ($tables as $table) {
    echo "<h3>Table: $table</h3>";
    
    if (tableExists($conn, $table)) {
        echo "<p style='color: green;'>✓ Table exists</p>";
        
        // Get and display table structure
        $structure = getTableStructure($conn, $table);
        
        if (!empty($structure)) {
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
            
            foreach ($structure as $column) {
                echo "<tr>";
                echo "<td>{$column['Field']}</td>";
                echo "<td>{$column['Type']}</td>";
                echo "<td>{$column['Null']}</td>";
                echo "<td>{$column['Key']}</td>";
                echo "<td>{$column['Default']}</td>";
                echo "<td>{$column['Extra']}</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p style='color: red;'>Error retrieving table structure</p>";
        }
    } else {
        echo "<p style='color: red;'>✗ Table does not exist</p>";
    }
}

// Count records in tables
echo "<h3>Record Counts</h3>";
echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
echo "<tr><th>Table</th><th>Record Count</th></tr>";

foreach ($tables as $table) {
    if (tableExists($conn, $table)) {
        $countResult = mysqli_query($conn, "SELECT COUNT(*) as count FROM $table");
        $count = 0;
        
        if ($countResult) {
            $countRow = mysqli_fetch_assoc($countResult);
            $count = $countRow['count'];
        }
        
        echo "<tr><td>$table</td><td>$count</td></tr>";
    } else {
        echo "<tr><td>$table</td><td>Table does not exist</td></tr>";
    }
}

echo "</table>";

// Check database version and settings
echo "<h3>Database Information</h3>";
$versionResult = mysqli_query($conn, "SELECT VERSION() as version");
$version = mysqli_fetch_assoc($versionResult)['version'];
echo "<p>MySQL Version: $version</p>";

// Character set and collation
$charsetResult = mysqli_query($conn, "SELECT @@character_set_database, @@collation_database");
$charsetInfo = mysqli_fetch_assoc($charsetResult);
echo "<p>Character Set: {$charsetInfo['@@character_set_database']}, Collation: {$charsetInfo['@@collation_database']}</p>";

// Get errors from error log if available
echo "<h3>Last 10 SQL Errors</h3>";
$errorLogQuery = "SHOW VARIABLES LIKE 'log_error'";
$errorLogResult = mysqli_query($conn, $errorLogQuery);

if ($errorLogResult && mysqli_num_rows($errorLogResult) > 0) {
    $errorLogPath = mysqli_fetch_assoc($errorLogResult)['Value'];
    echo "<p>Error log path: $errorLogPath</p>";
    
    if (file_exists($errorLogPath) && is_readable($errorLogPath)) {
        $errorLog = file($errorLogPath);
        $errorLog = array_slice($errorLog, -10);
        
        echo "<pre>";
        foreach ($errorLog as $line) {
            echo htmlspecialchars($line);
        }
        echo "</pre>";
    } else {
        echo "<p>Error log not accessible</p>";
    }
} else {
    echo "<p>Error log path not found</p>";
}

// Close database connection
mysqli_close($conn);
?> 