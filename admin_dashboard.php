<?php
session_start();
require_once 'lib/functions.php';
require_once 'admin_auth.php';

// Define connectDB function if not available
if (!function_exists('connectDB')) {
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
}

// Check if admin is logged in
checkAdminAuth();

// Get statistics
$db = new db_functions();
$conn = $db->con;

// Get total orders
$result = $conn->query("SELECT COUNT(*) as total_orders FROM orders");
$total_orders = $result->fetch_assoc()['total_orders'] ?? 0;

// Get total users
$result = $conn->query("SELECT COUNT(*) as total_users FROM registration");
$total_users = $result->fetch_assoc()['total_users'] ?? 0;

// Get total revenue
$result = $conn->query("SELECT SUM(total_amount) as total_revenue FROM orders");
$total_revenue = $result->fetch_assoc()['total_revenue'] ?? 0;

// Get total messages
$result = $conn->query("SELECT COUNT(*) as total_messages FROM contact_us");
$total_messages = $result->fetch_assoc()['total_messages'] ?? 0;

// Get unread messages
$result = $conn->query("SELECT COUNT(*) as unread_messages FROM contact_us WHERE is_read = 0");
$unread_messages = $result->fetch_assoc()['unread_messages'] ?? 0;

// Get recent orders
$recent_orders = $conn->query("
    SELECT o.*, r.full_name as customer_name 
    FROM orders o 
    LEFT JOIN registration r ON o.user_id = r.id 
    ORDER BY o.created_at DESC 
    LIMIT 5
");

// Get categories with item counts
$categories = $conn->query("
    SELECT c.*, COUNT(m.id) as item_count 
    FROM categories c 
    LEFT JOIN menu_items m ON c.id = m.category_id 
    GROUP BY c.id 
    ORDER BY c.name ASC
");

// Get recent messages
$recent_messages = $db->get_contact_messages(5);

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TummyTreat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="admin_theme.css">
    <style>
        /* Additional dashboard-specific styles here */
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <h3 class="text-center mb-4">TummyTreat Admin</h3>
        <nav>
            <a href="admin_dashboard.php" class="sidebar-link active">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            <a href="admin_orders.php" class="sidebar-link">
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
                <?php if ($unread_messages > 0): ?>
                    <span class="badge bg-danger rounded-pill ms-2"><?php echo $unread_messages; ?></span>
                <?php endif; ?>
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
        <div class="admin-header">
            <h2 class="m-0">Dashboard Overview</h2>
            <div class="admin-info">
                <span class="fs-5">Welcome, <?php echo htmlspecialchars($_SESSION['admin_email']); ?></span>
            </div>
        </div>

        <div class="container-fluid p-0">
            <!-- Statistics Cards -->
            <div class="row mb-5 g-4">
                <div class="col-md-3">
                    <div class="card orders-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Orders</h5>
                            <h2 class="card-text"><?php echo number_format($total_orders); ?></h2>
                            <a href="admin_orders.php" class="btn btn-sm btn-light mt-3">View All</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card users-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Users</h5>
                            <h2 class="card-text"><?php echo number_format($total_users); ?></h2>
                            <a href="admin_users.php" class="btn btn-sm btn-light mt-3">View All</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card revenue-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Revenue</h5>
                            <h2 class="card-text">₹<?php echo number_format($total_revenue, 2); ?></h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card messages-card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Messages</h5>
                            <h2 class="card-text"><?php echo number_format($total_messages); ?></h2>
                            <?php if ($unread_messages > 0): ?>
                                <span class="badge bg-warning text-dark"><?php echo $unread_messages; ?> unread</span>
                            <?php endif; ?>
                            <a href="admin_messages.php" class="btn btn-sm btn-light mt-3">View All</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-12">
                    <!-- Quick Links -->
                    <div class="card">
                        <div class="card-header py-3">
                            <h5 class="mb-0">Quick Actions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="list-group mb-4">
                                        <a href="admin_orders.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-cart me-2"></i> Manage Orders
                                        </a>
                                        <a href="admin_orders.php?status=Pending" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-hourglass-split me-2"></i> View Pending Orders
                                        </a>
                                        <a href="admin_orders.php?status=Completed" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-check-circle me-2"></i> View Completed Orders
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="list-group mb-4">
                                        <a href="admin_users.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-people me-2"></i> Manage Users
                                        </a>
                                        <a href="admin_categories.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-tags me-2"></i> Manage Categories
                                        </a>
                                        <a href="admin_messages.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-envelope me-2"></i> View Messages
                                            <?php if ($unread_messages > 0): ?>
                                                <span class="badge bg-danger rounded-pill ms-2"><?php echo $unread_messages; ?></span>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="list-group">
                                        <a href="admin_categories.php?action=add" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-plus-circle me-2"></i> Add New Category
                                        </a>
                                        <a href="admin_settings.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-gear me-2"></i> System Settings
                                        </a>
                                        <a href="admin_database_check.php" class="list-group-item list-group-item-action py-3">
                                            <i class="bi bi-database-check me-2"></i> Database Check
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 