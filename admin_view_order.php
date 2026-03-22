<?php
require_once 'functions.php';
require_once 'admin_auth.php';

// Check if admin is logged in
checkAdminAuth();

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Function to check if table exists
function tableExists($conn, $tableName) {
    $result = $conn->query("SHOW TABLES LIKE '$tableName'");
    return $result && $result->num_rows > 0;
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($order_id === 0) {
    die("Invalid order ID");
}

$conn = connectDB();

// Check required tables
$tablesRequired = ['orders', 'order_items', 'menu_items', 'registration'];
$missingTables = [];

foreach ($tablesRequired as $table) {
    if (!tableExists($conn, $table)) {
        $missingTables[] = $table;
    }
}

if (!empty($missingTables)) {
    echo "<div style='color:red;padding:20px;background:#ffeeee;border:1px solid #ffaaaa;margin:20px;'>";
    echo "<h3>Missing Required Tables</h3>";
    echo "<p>The following tables are missing from the database:</p>";
    echo "<ul>";
    foreach ($missingTables as $table) {
        echo "<li>$table</li>";
    }
    echo "</ul>";
    echo "<p>Please run the <a href='master_setup.php'>master_setup.php</a> script to create these tables.</p>";
    echo "</div>";
    exit;
}

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $new_status = $_POST['status'];
    
    $update_stmt = $conn->prepare("UPDATE orders SET order_status = ? WHERE id = ?");
    if ($update_stmt) {
        $update_stmt->bind_param("si", $new_status, $order_id);
        $update_stmt->execute();
        $update_stmt->close();
        
        // Redirect to refresh the page and prevent form resubmission
        header("Location: admin_view_order.php?id=$order_id&updated=1");
        exit;
    }
}

// Get order details
// Simplified query to avoid potential JOIN issues
$order_query = "
    SELECT o.*, 
           r.full_name, r.email_id, r.mob_no 
    FROM orders o
    LEFT JOIN registration r ON o.user_id = r.id
    WHERE o.id = ?";

$stmt = $conn->prepare($order_query);
if (!$stmt) {
    echo "<div style='color:red;padding:20px;background:#ffeeee;border:1px solid #ffaaaa;margin:20px;'>";
    echo "<h3>SQL Error</h3>";
    echo "<p>Error preparing order query: " . $conn->error . "</p>";
    echo "</div>";
    exit;
}

$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found");
}

// Get order items separately for table display
// Check if order_items table has the right structure
$orderItemsStructure = $conn->query("DESCRIBE order_items");
$hasMenuItemId = false;
if ($orderItemsStructure) {
    while ($col = $orderItemsStructure->fetch_assoc()) {
        if ($col['Field'] == 'menu_item_id') {
            $hasMenuItemId = true;
            break;
        }
    }
}

if ($hasMenuItemId) {
    // Use original query with menu_items join
    $items_query = "
        SELECT oi.quantity, m.name, m.price, (oi.quantity * m.price) as total
        FROM order_items oi
        JOIN menu_items m ON oi.menu_item_id = m.id
        WHERE oi.order_id = ?";
} else {
    // Fallback query without menu_items (just get what's in order_items)
    $items_query = "
        SELECT oi.quantity, oi.item_name as name, oi.price, (oi.quantity * oi.price) as total
        FROM order_items oi
        WHERE oi.order_id = ?";
}

$stmt = $conn->prepare($items_query);
if (!$stmt) {
    echo "<div style='color:red;padding:20px;background:#ffeeee;border:1px solid #ffaaaa;margin:20px;'>";
    echo "<h3>SQL Error</h3>";
    echo "<p>Error preparing items query: " . $conn->error . "</p>";
    echo "<p>Query was: $items_query</p>";
    echo "</div>";
    
    // Try alternative query
    $alt_items_query = "SELECT * FROM order_items WHERE order_id = ?";
    $stmt = $conn->prepare($alt_items_query);
    if (!$stmt) {
        echo "<p>Alternative query also failed: " . $conn->error . "</p>";
        exit;
    }
}

$stmt->bind_param("i", $order_id);
$stmt->execute();
$items_result = $stmt->get_result();
$stmt->close();

// Calculate order total
$subtotal = 0;
$items = [];
while ($item = $items_result->fetch_assoc()) {
    $items[] = $item;
    $subtotal += $item['total'];
}

// Calculate delivery fee and total
$delivery_fee = 40.00; // Fixed delivery fee
$total = $subtotal + $delivery_fee;

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order #<?php echo $order_id; ?> - TummyTreat Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin_theme.css">
    <style>
        /* Additional page-specific styles */
        .order-container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3 class="text-center mb-5">TummyTreat Admin</h3>
        <nav>
            <a href="admin_dashboard.php" class="sidebar-link">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="admin_orders.php" class="sidebar-link active">
                <i class="bi bi-cart me-2"></i> Orders
            </a>
            <a href="admin_users.php" class="sidebar-link">
                <i class="bi bi-people me-2"></i> Users
            </a>
            <a href="admin_categories.php" class="sidebar-link">
                <i class="bi bi-tags me-2"></i> Categories
            </a>
            <a href="admin_messages.php" class="sidebar-link">
                <i class="bi bi-envelope me-2"></i> Messages
            </a>
            <a href="admin_settings.php" class="sidebar-link">
                <i class="bi bi-gear me-2"></i> Settings
            </a>
            <a href="admin_logout.php" class="sidebar-link">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="admin-header d-flex justify-content-between align-items-center">
            <h2 class="m-0">Order #<?php echo $order_id; ?> Details</h2>
            <a href="admin_orders.php" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i> Back to Orders
            </a>
        </div>

        <?php if (isset($_GET['updated']) && $_GET['updated'] == 1): ?>
            <div class="alert alert-success mb-4">
                Order status updated successfully.
            </div>
        <?php endif; ?>

        <div class="order-container">
            <div class="row">
                <div class="col-md-6">
                    <h4>Customer Details</h4>
                    <hr>
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($order['full_name'] ?? '(Guest)'); ?></p>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email_id'] ?? $order['email'] ?? '(Not provided)'); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['mob_no'] ?? $order['phone'] ?? '(Not provided)'); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address'] ?? '(Not provided)'); ?></p>
                    <p><strong>City:</strong> <?php echo htmlspecialchars($order['city'] ?? '(Not provided)'); ?></p>
                </div>
                <div class="col-md-6">
                    <h4>Order Details</h4>
                    <hr>
                    <p><strong>Order Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
                    <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method'] ?? 'Not specified'); ?></p>
                    <p><strong>Status:</strong> 
                        <span class="badge status-badge bg-<?php 
                            $status = $order['order_status'] ?? $order['status'] ?? 'Pending';
                            switch($status) {
                                case 'Pending': echo 'warning'; break;
                                case 'Processing': echo 'info'; break;
                                case 'Completed': echo 'success'; break;
                                case 'Cancelled': echo 'danger'; break;
                                default: echo 'secondary';
                            }
                        ?>">
                            <?php echo htmlspecialchars($status); ?>
                        </span>
                    </p>
                    
                    <!-- Status Update Form -->
                    <form method="POST" class="mt-3">
                        <div class="input-group">
                            <select name="status" class="form-select">
                                <option value="Pending" <?php echo $status == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="Processing" <?php echo $status == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="Completed" <?php echo $status == 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                <option value="Cancelled" <?php echo $status == 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                            <button type="submit" name="update_status" class="btn btn-primary">Update Status</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="mt-4">
                <h4>Order Items</h4>
                <hr>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($items) > 0): ?>
                                <?php foreach($items as $item): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                        <td>₹<?php echo number_format($item['total'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center">No items found for this order</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                <td>₹<?php echo number_format($subtotal, 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Delivery Fee:</strong></td>
                                <td>₹<?php echo number_format($delivery_fee, 2); ?></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td><strong>₹<?php echo number_format($total, 2); ?></strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 