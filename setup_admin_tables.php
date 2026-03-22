<?php
require_once 'functions.php';

$conn = connectDB();

// Function to check if table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return $result && $result->num_rows > 0;
}

// Debug information
$debug_info = '';

// Check existing tables
$debug_info .= "Checking existing tables:\n";
$tables = ['categories', 'menu_items', 'feedback'];
foreach ($tables as $table) {
    $exists = tableExists($conn, $table);
    $debug_info .= "- $table: " . ($exists ? "exists" : "does not exist") . "\n";
}

// Create categories table
$create_categories = "CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

// Create menu_items table
$create_menu_items = "CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
)";

// Create feedback table
$create_feedback = "CREATE TABLE IF NOT EXISTS feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    rating INT NOT NULL,
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES registration(id) ON DELETE SET NULL
)";

// Execute the creation queries
$success = true;
$error_message = '';

try {
    $debug_info .= "\nCreating tables:\n";

    if (!$conn->query($create_categories)) {
        $success = false;
        $error_message .= "Error creating categories table: " . $conn->error . "\n";
    } else {
        $debug_info .= "- Categories table created successfully\n";
    }

    if (!$conn->query($create_menu_items)) {
        $success = false;
        $error_message .= "Error creating menu_items table: " . $conn->error . "\n";
    } else {
        $debug_info .= "- Menu items table created successfully\n";
    }

    if (!$conn->query($create_feedback)) {
        $success = false;
        $error_message .= "Error creating feedback table: " . $conn->error . "\n";
    } else {
        $debug_info .= "- Feedback table created successfully\n";
    }

    // Check if categories table is empty before inserting default categories
    $result = $conn->query("SELECT COUNT(*) as count FROM categories");
    $categories_count = $result->fetch_assoc()['count'];

    if ($success && $categories_count == 0) {
        $debug_info .= "\nInserting default categories:\n";
        
        $default_categories = [
            ['name' => 'Appetizers', 'description' => 'Starters and snacks'],
            ['name' => 'Main Course', 'description' => 'Primary dishes'],
            ['name' => 'Desserts', 'description' => 'Sweet treats'],
            ['name' => 'Beverages', 'description' => 'Drinks and refreshments']
        ];

        $stmt = $conn->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        foreach ($default_categories as $category) {
            $stmt->bind_param("ss", $category['name'], $category['description']);
            if ($stmt->execute()) {
                $debug_info .= "- Added category: {$category['name']}\n";
            } else {
                $debug_info .= "- Failed to add category: {$category['name']}\n";
            }
        }
        $stmt->close();
    } else if ($categories_count > 0) {
        $debug_info .= "\nCategories table already has data, skipping default categories.\n";
    }

} catch (Exception $e) {
    $success = false;
    $error_message .= "Exception: " . $e->getMessage() . "\n";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin Tables - TummyTreat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>TummyTreat Admin Tables Setup</h2>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Setup Completed Successfully!</h4>
                        <p>All required tables have been created and initialized.</p>
                        <hr>
                        <p class="mb-0">You can now <a href="admin_dashboard.php" class="alert-link">go to the admin dashboard</a>.</p>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <h4 class="alert-heading">Setup Failed!</h4>
                        <p>There were errors during the setup process:</p>
                        <pre><?php echo htmlspecialchars($error_message); ?></pre>
                    </div>
                <?php endif; ?>

                <div class="card mt-3">
                    <div class="card-header">
                        <h5>Debug Information</h5>
                    </div>
                    <div class="card-body">
                        <pre><?php echo htmlspecialchars($debug_info); ?></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html> 