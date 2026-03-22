<?php
// Master Database Setup Script for TummyTreat
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>TummyTreat Master Setup</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        h1, h2, h3, h4 {
            color: #6200ea;
        }
        .success {
            color: #00c853;
            font-weight: bold;
        }
        .warning {
            color: #ff9100;
            font-weight: bold;
        }
        .error {
            color: #d50000;
            font-weight: bold;
        }
        .panel {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            background: #6200ea;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            text-decoration: none;
            margin-top: 10px;
        }
        .btn:hover {
            background: #7c4dff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
    <h1>TummyTreat Master Database Setup</h1>
";

// Database credentials
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tummytreat2";

echo "<div class='panel'>";
echo "<h2>Step 1: Database Connection</h2>";

try {
    // Connect without database selection first
    $conn = new mysqli($hostname, $username, $password);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ MySQL Connection Failed: " . $conn->connect_error . "</p>";
        echo "<div style='background-color:#ffe6e6; padding:15px; border-radius:8px; margin:15px 0;'>";
        echo "<h4>Troubleshooting MySQL Connection:</h4>";
        echo "<ol>";
        echo "<li>Open XAMPP Control Panel</li>";
        echo "<li>If MySQL is not running (not green), click the 'Start' button next to MySQL</li>";
        echo "<li>If MySQL won't start, check the logs by clicking the 'Logs' button</li>";
        echo "<li>Common issues include port conflicts (something else using port 3306) or corrupted data files</li>";
        echo "</ol>";
        echo "</div>";
        exit("</div></body></html>");
    } else {
        echo "<p class='success'>✅ Successfully connected to MySQL server!</p>";
        
        echo "<h3>Creating/Verifying Database</h3>";
        
        // Try to create the database if it doesn't exist
        if ($conn->query("CREATE DATABASE IF NOT EXISTS `$database`")) {
            echo "<p class='success'>✅ Database '$database' is ready!</p>";
            $conn->select_db($database);
        } else {
            echo "<p class='error'>❌ Failed to create database: " . $conn->error . "</p>";
            exit("</div></body></html>");
        }
    }
    
    // Close initial connection
    $conn->close();
    
    // Connect to the specific database
    $conn = new mysqli($hostname, $username, $password, $database);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Failed to connect to '$database' database: " . $conn->connect_error . "</p>";
        exit("</div></body></html>");
    }
    
    echo "</div>"; // Close first panel
    
    // Array of tables and their creation SQL
    $tables = [
        "registration" => [
            "sql" => "CREATE TABLE `registration` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `full_name` varchar(100) NOT NULL,
                `mob_no` varchar(15) NOT NULL,
                `email_id` varchar(100) NOT NULL,
                `pwd` varchar(255) NOT NULL,
                `city` varchar(25) NOT NULL,
                `date` date NOT NULL DEFAULT current_timestamp(),
                `time` time NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores user registration data"
        ],
        "admin" => [
            "sql" => "CREATE TABLE `admin` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `username` varchar(50) NOT NULL,
                `email` varchar(100) NOT NULL,
                `password` varchar(255) NOT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `email` (`email`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores admin user accounts",
            "default_data" => [
                "sql" => "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)",
                "params" => ["admin", "admin@tummytreat.com", password_hash("admin123", PASSWORD_DEFAULT)],
                "message" => "Created default admin user (admin@tummytreat.com / admin123)"
            ]
        ],
        "contact_us" => [
            "sql" => "CREATE TABLE `contact_us` (
                `id` int(30) NOT NULL AUTO_INCREMENT,
                `full_name` varchar(30) NOT NULL,
                `mobile_no` varchar(15) NOT NULL,
                `address` text NOT NULL,
                `msg` text NOT NULL,
                `date` date NOT NULL DEFAULT current_timestamp(),
                `time` time NOT NULL DEFAULT current_timestamp(),
                `is_read` tinyint(1) NOT NULL DEFAULT 0,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores contact form submissions"
        ],
        "orders" => [
            "sql" => "CREATE TABLE `orders` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `user_id` int(11) DEFAULT NULL,
                `first_name` varchar(100) NOT NULL,
                `last_name` varchar(100) NOT NULL,
                `email` varchar(100) NOT NULL,
                `phone` varchar(20) NOT NULL,
                `address` text NOT NULL,
                `city` varchar(100) NOT NULL,
                `state` varchar(100) NOT NULL,
                `postcode` varchar(20) NOT NULL,
                `notes` text DEFAULT NULL,
                `payment_method` varchar(50) NOT NULL,
                `payment_id` varchar(100) DEFAULT NULL,
                `payment_status` varchar(50) DEFAULT 'Pending',
                `total_amount` decimal(10,2) NOT NULL,
                `order_status` varchar(50) DEFAULT 'Pending',
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `user_id` (`user_id`),
                CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `registration` (`id`) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores customer orders"
        ],
        "order_items" => [
            "sql" => "CREATE TABLE `order_items` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `order_id` int(11) NOT NULL,
                `item_name` varchar(255) NOT NULL,
                `price` decimal(10,2) NOT NULL,
                `quantity` int(11) NOT NULL,
                PRIMARY KEY (`id`),
                KEY `order_id` (`order_id`),
                CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores individual items in each order"
        ],
        "payment_logs" => [
            "sql" => "CREATE TABLE `payment_logs` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `order_id` int(11) NOT NULL,
                `payment_id` varchar(100) NOT NULL,
                `amount` decimal(10,2) NOT NULL,
                `status` varchar(50) NOT NULL,
                `transaction_data` text NOT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                KEY `order_id` (`order_id`),
                KEY `payment_id` (`payment_id`),
                CONSTRAINT `payment_logs_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores payment transaction logs"
        ],
        "razorpay_webhook_events" => [
            "sql" => "CREATE TABLE `razorpay_webhook_events` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `event_id` varchar(100) NOT NULL,
                `event_type` varchar(100) NOT NULL,
                `payment_id` varchar(100) DEFAULT NULL,
                `order_id` int(11) DEFAULT NULL,
                `status` varchar(50) NOT NULL,
                `event_data` text NOT NULL,
                `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
                PRIMARY KEY (`id`),
                UNIQUE KEY `event_id` (`event_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci",
            "description" => "Stores Razorpay webhook events"
        ]
    ];
    
    // Process each table
    echo "<div class='panel'>";
    echo "<h2>Step 2: Setting Up Tables</h2>";
    
    echo "<table>";
    echo "<tr><th>Table</th><th>Description</th><th>Status</th></tr>";
    
    foreach ($tables as $table => $info) {
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        
        if ($result->num_rows > 0) {
            echo "<tr><td>$table</td><td>{$info['description']}</td><td class='success'>✅ Already exists</td></tr>";
        } else {
            // Table doesn't exist, create it
            if ($conn->query($info['sql'])) {
                echo "<tr><td>$table</td><td>{$info['description']}</td><td class='success'>✅ Created</td></tr>";
                
                // Insert default data if specified
                if (isset($info['default_data'])) {
                    $stmt = $conn->prepare($info['default_data']['sql']);
                    $stmt->bind_param(str_repeat('s', count($info['default_data']['params'])), ...$info['default_data']['params']);
                    
                    if ($stmt->execute()) {
                        echo "<tr><td colspan='2'>{$info['default_data']['message']}</td><td class='success'>✅ Success</td></tr>";
                    } else {
                        echo "<tr><td colspan='2'>{$info['default_data']['message']}</td><td class='error'>❌ Failed: {$stmt->error}</td></tr>";
                    }
                    $stmt->close();
                }
            } else {
                echo "<tr><td>$table</td><td>{$info['description']}</td><td class='error'>❌ Failed: {$conn->error}</td></tr>";
            }
        }
    }
    echo "</table>";
    echo "</div>";
    
    // Database information
    echo "<div class='panel'>";
    echo "<h2>Step 3: Database Information</h2>";
    
    // MySQL version
    $versionResult = $conn->query("SELECT VERSION() as version");
    $version = $versionResult->fetch_assoc()['version'];
    echo "<p><strong>MySQL Version:</strong> $version</p>";
    
    // Character set and collation
    $charsetResult = $conn->query("SELECT @@character_set_database, @@collation_database");
    $charsetInfo = $charsetResult->fetch_assoc();
    echo "<p><strong>Character Set:</strong> {$charsetInfo['@@character_set_database']}, <strong>Collation:</strong> {$charsetInfo['@@collation_database']}</p>";
    
    // Table counts
    echo "<h3>Record Counts:</h3>";
    echo "<table>";
    echo "<tr><th>Table</th><th>Records</th></tr>";
    
    foreach ($tables as $table => $info) {
        $countResult = $conn->query("SELECT COUNT(*) as count FROM `$table`");
        if ($countResult) {
            $count = $countResult->fetch_assoc()['count'];
            echo "<tr><td>$table</td><td>$count</td></tr>";
        } else {
            echo "<tr><td>$table</td><td class='error'>Error</td></tr>";
        }
    }
    
    echo "</table>";
    echo "</div>";
    
    // Close connection
    $conn->close();
    
    // Final message
    echo "<div class='panel'>";
    echo "<h2>Setup Complete!</h2>";
    echo "<p>Your TummyTreat database has been set up successfully. You can now use the application.</p>";
    echo "<a href='home.php' class='btn'>Go to Homepage</a>";
    echo "</div>";
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</body></html>";
?> 