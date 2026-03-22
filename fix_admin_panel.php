<?php
require_once 'functions.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to check if table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return $result && $result->num_rows > 0;
}

// Connect to database
$conn = connectDB();

// Debug information
$debug_info = '';
$success = true;
$error_message = '';

// Check if admin table exists
$adminTableExists = tableExists($conn, 'admin');
$debug_info .= "Admin table exists: " . ($adminTableExists ? "Yes" : "No") . "\n\n";

// Create admin table if it doesn't exist
if (!$adminTableExists) {
    $debug_info .= "Creating admin table...\n";
    
    $createAdminTable = "CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        last_login TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($createAdminTable)) {
        $debug_info .= "Admin table created successfully.\n";
    } else {
        $success = false;
        $error_message .= "Error creating admin table: " . $conn->error . "\n";
        $debug_info .= "Failed to create admin table: " . $conn->error . "\n";
    }
}

// Check if any admin user exists
$adminExists = false;
if ($adminTableExists || $success) {
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    if ($result) {
        $adminCount = $result->fetch_assoc()['count'];
        $adminExists = $adminCount > 0;
        $debug_info .= "Admin users found: $adminCount\n\n";
    } else {
        $debug_info .= "Error checking admin count: " . $conn->error . "\n";
    }
}

// Create default admin user if none exists
if (($adminTableExists || $success) && !$adminExists) {
    $debug_info .= "Creating default admin user...\n";
    
    // Default admin credentials
    $username = "admin";
    $email = "admin@tummytreat.com";
    $password = "admin123"; // This will be hashed
    
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert admin user
    $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        $debug_info .= "Default admin user created successfully.\n";
        $debug_info .= "Username: $username\n";
        $debug_info .= "Email: $email\n";
        $debug_info .= "Password: $password\n";
        $debug_info .= "\nIMPORTANT: Please change the default password after logging in!\n";
    } else {
        $success = false;
        $error_message .= "Error creating default admin user: " . $stmt->error . "\n";
        $debug_info .= "Failed to create default admin user: " . $stmt->error . "\n";
    }
    
    $stmt->close();
}

// Check if the required tables for admin panel exist
$requiredTables = ['categories', 'menu_items', 'feedback', 'orders', 'order_items', 'registration'];
$missingTables = [];

foreach ($requiredTables as $table) {
    if (!tableExists($conn, $table)) {
        $missingTables[] = $table;
    }
}

if (!empty($missingTables)) {
    $debug_info .= "\nSome required tables are missing:\n";
    foreach ($missingTables as $table) {
        $debug_info .= "- $table\n";
    }
    $debug_info .= "\nPlease run the appropriate setup scripts first.\n";
}

// Check admin pages
$adminPages = [
    'admin_login.php',
    'admin_dashboard.php',
    'admin_orders.php',
    'admin_users.php',
    'admin_menu.php',
    'admin_categories.php',
    'admin_feedback.php',
    'admin_settings.php',
    'admin_auth.php',
    'admin_logout.php'
];

$missingPages = [];
foreach ($adminPages as $page) {
    if (!file_exists($page)) {
        $missingPages[] = $page;
    }
}

if (!empty($missingPages)) {
    $debug_info .= "\nSome admin pages are missing:\n";
    foreach ($missingPages as $page) {
        $debug_info .= "- $page\n";
    }
}

// Check for SQL JOIN errors in admin dashboard
$debug_info .= "\nTesting SQL queries in admin_dashboard.php...\n";
try {
    $testQuery = "
        SELECT o.*, r.full_name as customer_name 
        FROM orders o 
        LEFT JOIN registration r ON o.user_id = r.id 
        ORDER BY o.created_at DESC 
        LIMIT 5
    ";
    $result = $conn->query($testQuery);
    if ($result === false) {
        $debug_info .= "Error in order query: " . $conn->error . "\n";
        
        // Check if 'user_id' column exists in 'orders' table
        $orderColumns = $conn->query("DESCRIBE orders");
        $hasUserIdColumn = false;
        
        if ($orderColumns) {
            while ($col = $orderColumns->fetch_assoc()) {
                if ($col['Field'] == 'user_id') {
                    $hasUserIdColumn = true;
                    break;
                }
            }
        }
        
        if (!$hasUserIdColumn) {
            $debug_info .= "The 'user_id' column is missing in the 'orders' table.\n";
            $debug_info .= "Adding 'user_id' column to 'orders' table...\n";
            
            $addUserIdColumn = "ALTER TABLE orders ADD COLUMN user_id INT NULL AFTER id, 
                                ADD FOREIGN KEY (user_id) REFERENCES registration(id) ON DELETE SET NULL";
            
            if ($conn->query($addUserIdColumn)) {
                $debug_info .= "Added 'user_id' column successfully.\n";
            } else {
                $debug_info .= "Failed to add 'user_id' column: " . $conn->error . "\n";
            }
        }
    } else {
        $debug_info .= "Order query executed successfully.\n";
    }
} catch (Exception $e) {
    $debug_info .= "Exception in SQL test: " . $e->getMessage() . "\n";
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fix Admin Panel - TummyTreat</title>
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
                <h2>TummyTreat Admin Panel Fix</h2>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Admin Panel Fixed Successfully!</h4>
                        <p>The admin panel has been set up and is ready to use.</p>
                        <hr>
                        <p class="mb-0">You can now <a href="admin_login.php" class="alert-link">login to the admin panel</a>.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Some Issues Were Found!</h4>
                        <p>There were errors during the fix process:</p>
                        <pre><?php echo htmlspecialchars($error_message); ?></pre>
                    </div>
                <?php endif; ?>

                <div class="next-steps mt-4">
                    <h4>Next Steps:</h4>
                    <ol>
                        <li>If there are missing tables, run the <a href="master_setup.php">master_setup.php</a> script first.</li>
                        <li>If there are missing admin pages, ensure all PHP files are in the correct location.</li>
                        <li>Log in to the admin panel using the default credentials provided in the debug information (if a new admin was created).</li>
                        <li><strong>Change the default admin password immediately after logging in!</strong></li>
                        <li>Check each section of the admin panel to ensure it's working correctly.</li>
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