<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

echo "<h2>Setting up contact_us table</h2>";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p style='color:red'>❌ Connection failed: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color:green'>✅ Connected to database successfully!</p>";
}

// Check if contact_us table exists
$result = $conn->query("SHOW TABLES LIKE 'contact_us'");
if ($result->num_rows > 0) {
    echo "<p style='color:green'>✅ Table 'contact_us' already exists</p>";
    
    // Check for is_read column
    $structure = $conn->query("DESCRIBE contact_us");
    $has_is_read = false;
    
    while ($row = $structure->fetch_assoc()) {
        if ($row['Field'] == 'is_read') {
            $has_is_read = true;
            break;
        }
    }
    
    if (!$has_is_read) {
        echo "<p style='color:orange'>⚠️ Adding 'is_read' column to 'contact_us' table...</p>";
        $add_column = $conn->query("ALTER TABLE contact_us ADD COLUMN is_read TINYINT(1) NOT NULL DEFAULT 0");
        
        if ($add_column) {
            echo "<p style='color:green'>✅ Successfully added 'is_read' column!</p>";
        } else {
            echo "<p style='color:red'>❌ Failed to add 'is_read' column: " . $conn->error . "</p>";
        }
    } else {
        echo "<p style='color:green'>✅ The 'is_read' column already exists</p>";
    }
} else {
    echo "<p style='color:orange'>⚠️ Table 'contact_us' does not exist - creating it now...</p>";
    
    // Create contact_us table
    $create_sql = "CREATE TABLE `contact_us` (
        `id` int(30) NOT NULL AUTO_INCREMENT,
        `full_name` varchar(30) NOT NULL,
        `mobile_no` varchar(15) NOT NULL,
        `address` text NOT NULL,
        `msg` text NOT NULL,
        `date` date NOT NULL DEFAULT current_timestamp(),
        `time` time NOT NULL DEFAULT current_timestamp(),
        `is_read` tinyint(1) NOT NULL DEFAULT 0,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
    
    if ($conn->query($create_sql) === TRUE) {
        echo "<p style='color:green'>✅ Successfully created 'contact_us' table!</p>";
    } else {
        echo "<p style='color:red'>❌ Failed to create 'contact_us' table: " . $conn->error . "</p>";
    }
}

// Count current records
$count = $conn->query("SELECT COUNT(*) as count FROM contact_us");
$count_result = $count->fetch_assoc();
echo "<p>Current records in contact_us table: <strong>{$count_result['count']}</strong></p>";

echo "<p>Setup complete! <a href='admin_messages.php'>View messages in admin panel</a> or <a href='contact_us.php'>try the contact form</a>.</p>";

$conn->close();
?> 