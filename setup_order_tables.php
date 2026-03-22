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
$tables = ['orders', 'order_items'];
foreach ($tables as $table) {
    $exists = tableExists($conn, $table);
    $debug_info .= "- $table: " . ($exists ? "exists" : "does not exist") . "\n";
}

// Create orders table
$create_orders = "CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    status ENUM('Pending', 'Processing', 'Completed', 'Cancelled') DEFAULT 'Pending',
    payment_method VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES registration(id) ON DELETE SET NULL
)";

// Create order_items table
$create_order_items = "CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    menu_item_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (menu_item_id) REFERENCES menu_items(id) ON DELETE SET NULL
)";

// Execute the creation queries
$success = true;
$error_message = '';

try {
    $debug_info .= "\nCreating tables:\n";

    if (!$conn->query($create_orders)) {
        $success = false;
        $error_message .= "Error creating orders table: " . $conn->error . "\n";
    } else {
        $debug_info .= "- Orders table created successfully\n";
    }

    if (!$conn->query($create_order_items)) {
        $success = false;
        $error_message .= "Error creating order_items table: " . $conn->error . "\n";
    } else {
        $debug_info .= "- Order items table created successfully\n";
    }

    // Add sample order data if tables are empty
    if ($success) {
        $result = $conn->query("SELECT COUNT(*) as count FROM orders");
        $orders_count = $result->fetch_assoc()['count'];

        if ($orders_count == 0) {
            $debug_info .= "\nAdding sample order data:\n";

            // First, check if we have users and menu items
            $result = $conn->query("SELECT id FROM registration LIMIT 1");
            $user = $result->fetch_assoc();

            $result = $conn->query("SELECT id, price FROM menu_items LIMIT 2");
            $menu_items = [];
            while ($row = $result->fetch_assoc()) {
                $menu_items[] = $row;
            }

            if ($user && count($menu_items) > 0) {
                // Insert sample order
                $stmt = $conn->prepare("INSERT INTO orders (user_id, status, payment_method) VALUES (?, 'Pending', 'Cash on Delivery')");
                $stmt->bind_param("i", $user['id']);
                
                if ($stmt->execute()) {
                    $order_id = $conn->insert_id;
                    $debug_info .= "- Created sample order #$order_id\n";

                    // Insert order items
                    $stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price) VALUES (?, ?, ?, ?)");
                    
                    foreach ($menu_items as $item) {
                        $quantity = rand(1, 3);
                        $stmt->bind_param("iiid", $order_id, $item['id'], $quantity, $item['price']);
                        if ($stmt->execute()) {
                            $debug_info .= "- Added item to order: Menu Item #{$item['id']}, Quantity: $quantity\n";
                        }
                    }
                    $stmt->close();
                }
            } else {
                $debug_info .= "- Skipping sample data: No users or menu items found\n";
            }
        } else {
            $debug_info .= "\nOrders table already has data, skipping sample data.\n";
        }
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
    <title>Setup Order Tables - TummyTreat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h2>TummyTreat Order Tables Setup</h2>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <h4 class="alert-heading">Setup Completed Successfully!</h4>
                        <p>All required tables have been created and initialized.</p>
                        <hr>
                        <p class="mb-0">You can now <a href="admin_orders.php" class="alert-link">go to the orders page</a>.</p>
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