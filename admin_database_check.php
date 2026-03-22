<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Required tables and their structure
$requiredTables = [
    'orders' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'user_id' => 'INT NULL',
        'full_name' => 'VARCHAR(100)',
        'email' => 'VARCHAR(100)',
        'phone' => 'VARCHAR(20)',
        'address' => 'VARCHAR(255)',
        'city' => 'VARCHAR(100)',
        'payment_method' => 'VARCHAR(50)',
        'order_status' => 'VARCHAR(20) DEFAULT "Pending"',
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP',
        'payment_id' => 'VARCHAR(100) NULL',
        'payment_status' => 'VARCHAR(50) NULL',
        'payment_amount' => 'DECIMAL(10,2) DEFAULT 0.00'
    ],
    'order_items' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'order_id' => 'INT',
        'menu_item_id' => 'INT',
        'item_name' => 'VARCHAR(100)',
        'quantity' => 'INT',
        'price' => 'DECIMAL(10,2)'
    ],
    'menu_items' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'category_id' => 'INT',
        'name' => 'VARCHAR(100)',
        'description' => 'TEXT',
        'price' => 'DECIMAL(10,2)',
        'image' => 'VARCHAR(255)',
        'is_available' => 'TINYINT(1) DEFAULT 1'
    ],
    'categories' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'name' => 'VARCHAR(50)',
        'description' => 'TEXT',
        'image' => 'VARCHAR(255)'
    ],
    'admin' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'username' => 'VARCHAR(50)',
        'email' => 'VARCHAR(100)',
        'password' => 'VARCHAR(255)',
        'last_login' => 'TIMESTAMP NULL',
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ],
    'registration' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'full_name' => 'VARCHAR(100)',
        'email_id' => 'VARCHAR(100)',
        'mob_no' => 'VARCHAR(20)',
        'password' => 'VARCHAR(255)',
        'var_address' => 'VARCHAR(255)',
        'var_city' => 'VARCHAR(100)',
        'reg_date' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ]
];

// Function to check if a table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return ($result && $result->num_rows > 0);
}

// Function to get current table structure
function getTableStructure($conn, $tableName) {
    $structure = [];
    $result = $conn->query("DESCRIBE $tableName");
    
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $fieldType = $row['Type'];
            if ($row['Null'] === 'NO') {
                $fieldType .= ' NOT NULL';
            } else {
                $fieldType .= ' NULL';
            }
            
            if ($row['Default'] !== NULL) {
                $fieldType .= " DEFAULT '" . $row['Default'] . "'";
            }
            
            if ($row['Extra'] === 'auto_increment') {
                $fieldType .= ' AUTO_INCREMENT';
            }
            
            $structure[$row['Field']] = $fieldType;
        }
    }
    
    return $structure;
}

// Function to create or alter a table
function createOrAlterTable($conn, $tableName, $requiredColumns) {
    $messages = [];
    
    if (!tableExists($conn, $tableName)) {
        // Create table
        $sql = "CREATE TABLE $tableName (";
        $columnDefs = [];
        
        foreach ($requiredColumns as $column => $definition) {
            $columnDefs[] = "$column $definition";
        }
        
        $sql .= implode(', ', $columnDefs);
        $sql .= ")";
        
        if ($conn->query($sql) === TRUE) {
            $messages[] = "<p class='text-success'>Table <strong>$tableName</strong> created successfully.</p>";
        } else {
            $messages[] = "<p class='text-danger'>Error creating table $tableName: " . $conn->error . "</p>";
        }
    } else {
        // Alter table if needed
        $currentStructure = getTableStructure($conn, $tableName);
        
        foreach ($requiredColumns as $column => $definition) {
            if (!array_key_exists($column, $currentStructure)) {
                // Add missing column
                $sql = "ALTER TABLE $tableName ADD COLUMN $column $definition";
                
                if ($conn->query($sql) === TRUE) {
                    $messages[] = "<p class='text-success'>Column <strong>$column</strong> added to table <strong>$tableName</strong>.</p>";
                } else {
                    $messages[] = "<p class='text-danger'>Error adding column $column to table $tableName: " . $conn->error . "</p>";
                }
            }
        }
        
        // Special case for order status column (may need to update column name)
        if ($tableName === 'orders' && array_key_exists('status', $currentStructure) && !array_key_exists('order_status', $currentStructure)) {
            $sql = "ALTER TABLE orders CHANGE status order_status VARCHAR(20) DEFAULT 'Pending'";
            
            if ($conn->query($sql) === TRUE) {
                $messages[] = "<p class='text-success'>Column <strong>status</strong> renamed to <strong>order_status</strong> in table <strong>orders</strong>.</p>";
            } else {
                $messages[] = "<p class='text-danger'>Error renaming column status to order_status in table orders: " . $conn->error . "</p>";
            }
        }
    }
    
    return $messages;
}

// Connect to database
function connectDB() {
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "tummytreat2";
    
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Function to check if admin user exists
function adminUserExists($conn) {
    $result = $conn->query("SELECT COUNT(*) as count FROM admin");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['count'] > 0;
    }
    
    return false;
}

// Function to create admin user
function createAdminUser($conn) {
    $username = "admin";
    $email = "admin@tummytreat.com";
    $password = password_hash("admin123", PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO admin (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("sss", $username, $email, $password);
        $result = $stmt->execute();
        $stmt->close();
        
        if ($result) {
            return "<p class='text-success'>Admin user created successfully. Username: <strong>admin</strong>, Password: <strong>admin123</strong></p>";
        } else {
            return "<p class='text-danger'>Error creating admin user: " . $conn->error . "</p>";
        }
    } else {
        return "<p class='text-danger'>Error preparing statement: " . $conn->error . "</p>";
    }
}

// Function to fix password hash if it's invalid
function fixAdminPasswordHash($conn) {
    $result = $conn->query("SELECT id, password FROM admin");
    $messages = [];
    
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Check if password hash is valid
            if ($row['password'] === "0" || strlen($row['password']) < 20) {
                $newPassword = password_hash("admin123", PASSWORD_DEFAULT);
                $sql = "UPDATE admin SET password = ? WHERE id = ?";
                $stmt = $conn->prepare($sql);
                
                if ($stmt) {
                    $stmt->bind_param("si", $newPassword, $row['id']);
                    $updateResult = $stmt->execute();
                    $stmt->close();
                    
                    if ($updateResult) {
                        $messages[] = "<p class='text-success'>Fixed invalid password hash for admin ID {$row['id']}. New password: <strong>admin123</strong></p>";
                    } else {
                        $messages[] = "<p class='text-danger'>Error updating password hash for admin ID {$row['id']}: " . $conn->error . "</p>";
                    }
                }
            }
        }
    }
    
    return $messages;
}

$conn = connectDB();
$allMessages = [];

// Process actions
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action === 'fix_all') {
    // Fix all tables
    foreach ($requiredTables as $tableName => $columns) {
        $allMessages = array_merge($allMessages, createOrAlterTable($conn, $tableName, $columns));
    }
    
    // Ensure admin user exists
    if (!adminUserExists($conn)) {
        $allMessages[] = createAdminUser($conn);
    }
    
    // Fix admin password if needed
    $allMessages = array_merge($allMessages, fixAdminPasswordHash($conn));
    
    $allMessages[] = "<p class='text-success'>Database check and fix completed!</p>";
}

// Check table status
$tableStatus = [];
foreach ($requiredTables as $tableName => $columns) {
    $exists = tableExists($conn, $tableName);
    
    if ($exists) {
        $currentStructure = getTableStructure($conn, $tableName);
        $missingColumns = [];
        
        foreach ($columns as $column => $definition) {
            if (!array_key_exists($column, $currentStructure)) {
                $missingColumns[] = $column;
            }
        }
        
        // Count records
        $result = $conn->query("SELECT COUNT(*) as count FROM $tableName");
        $recordCount = 0;
        
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $recordCount = $row['count'];
        }
        
        $tableStatus[$tableName] = [
            'exists' => true,
            'missingColumns' => $missingColumns,
            'recordCount' => $recordCount
        ];
        
        // Special check for orders table status column
        if ($tableName === 'orders') {
            $hasOrderStatus = array_key_exists('order_status', $currentStructure);
            $hasStatus = array_key_exists('status', $currentStructure);
            
            $tableStatus[$tableName]['needsStatusRename'] = ($hasStatus && !$hasOrderStatus);
        }
    } else {
        $tableStatus[$tableName] = [
            'exists' => false,
            'missingColumns' => array_keys($columns),
            'recordCount' => 0
        ];
    }
}

// Check admin user
$adminStatus = [
    'exists' => adminUserExists($conn),
    'passwordNeedsReset' => false
];

if ($adminStatus['exists']) {
    $result = $conn->query("SELECT password FROM admin LIMIT 1");
    
    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $adminStatus['passwordNeedsReset'] = ($row['password'] === "0" || strlen($row['password']) < 20);
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TummyTreat Admin Database Check</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-status {
            margin-bottom: 30px;
        }
        .status-indicator {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 10px;
        }
        .status-good {
            background-color: #28a745;
        }
        .status-warning {
            background-color: #ffc107;
        }
        .status-error {
            background-color: #dc3545;
        }
        .message-container {
            max-height: 300px;
            overflow-y: auto;
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0">TummyTreat Admin Database Check</h2>
            </div>
            <div class="card-body">
                <p>This tool checks and fixes database issues for the TummyTreat admin panel.</p>
                
                <?php if (!empty($allMessages)): ?>
                    <div class="message-container">
                        <?php foreach ($allMessages as $message): ?>
                            <?php echo $message; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-4">
                    <a href="admin_database_check.php?action=fix_all" class="btn btn-primary">Fix All Issues</a>
                    <a href="admin_login.php" class="btn btn-secondary">Go to Admin Login</a>
                </div>
                
                <!-- Admin User Status -->
                <h3>Admin User</h3>
                <div class="table-responsive table-status">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Status</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <?php if ($adminStatus['exists']): ?>
                                        <span class="status-indicator status-good"></span> Admin User Exists
                                    <?php else: ?>
                                        <span class="status-indicator status-error"></span> Missing Admin User
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($adminStatus['exists']): ?>
                                        <?php if ($adminStatus['passwordNeedsReset']): ?>
                                            <span class="text-warning">Password hash is invalid and needs to be reset</span>
                                        <?php else: ?>
                                            <span class="text-success">Admin user is properly configured</span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-danger">Admin user does not exist. Run "Fix All Issues" to create one.</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Database Tables Status -->
                <h3>Database Tables</h3>
                <div class="table-responsive table-status">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Table</th>
                                <th>Status</th>
                                <th>Records</th>
                                <th>Issues</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tableStatus as $tableName => $status): ?>
                                <tr>
                                    <td><strong><?php echo $tableName; ?></strong></td>
                                    <td>
                                        <?php if ($status['exists']): ?>
                                            <?php if (empty($status['missingColumns']) && (!isset($status['needsStatusRename']) || !$status['needsStatusRename'])): ?>
                                                <span class="status-indicator status-good"></span> OK
                                            <?php else: ?>
                                                <span class="status-indicator status-warning"></span> Needs Update
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="status-indicator status-error"></span> Missing
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php echo $status['exists'] ? $status['recordCount'] : 'N/A'; ?>
                                    </td>
                                    <td>
                                        <?php if (!$status['exists']): ?>
                                            <span class="text-danger">Table does not exist</span>
                                        <?php elseif (!empty($status['missingColumns'])): ?>
                                            <span class="text-warning">Missing columns: <?php echo implode(', ', $status['missingColumns']); ?></span>
                                        <?php elseif (isset($status['needsStatusRename']) && $status['needsStatusRename']): ?>
                                            <span class="text-warning">Column 'status' needs to be renamed to 'order_status'</span>
                                        <?php else: ?>
                                            <span class="text-success">No issues</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="alert alert-info">
                    <h4>Next Steps</h4>
                    <ol>
                        <li>Click "Fix All Issues" to automatically fix database issues</li>
                        <li>Go to <a href="admin_login.php">Admin Login</a> and log in with username: <strong>admin</strong> and password: <strong>admin123</strong></li>
                        <li>After logging in, go to <a href="admin_settings.php">Settings</a> to change the default password</li>
                    </ol>
                </div>
            </div>
            <div class="card-footer text-muted">
                TummyTreat Admin Database Check Tool
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 