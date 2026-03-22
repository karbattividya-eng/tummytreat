<?php
session_start();

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userId = $isLoggedIn ? $_SESSION['user_id'] : 0;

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

// Get orders data
$orders = [];

if ($isLoggedIn) {
    // If user is logged in, get their orders
    $ordersSql = "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC";
    $ordersStmt = mysqli_prepare($conn, $ordersSql);
    mysqli_stmt_bind_param($ordersStmt, "i", $userId);
    mysqli_stmt_execute($ordersStmt);
    $ordersResult = mysqli_stmt_get_result($ordersStmt);
    
    if ($ordersResult) {
        while ($order = mysqli_fetch_assoc($ordersResult)) {
            $orderId = $order['id'];
            
            // Get order items
            $itemsSql = "SELECT * FROM order_items WHERE order_id = ?";
            $itemsStmt = mysqli_prepare($conn, $itemsSql);
            mysqli_stmt_bind_param($itemsStmt, "i", $orderId);
            mysqli_stmt_execute($itemsStmt);
            $itemsResult = mysqli_stmt_get_result($itemsStmt);
            
            $items = [];
            if ($itemsResult) {
                while ($item = mysqli_fetch_assoc($itemsResult)) {
                    $items[] = $item;
                }
            }
            
            $order['items'] = $items;
            $orders[] = $order;
            
            mysqli_stmt_close($itemsStmt);
        }
    }
    
    mysqli_stmt_close($ordersStmt);
}

// Close database connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders | FoodExpress</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8a2be2;
            --primary-dark: #5c0dac;
            --primary-light: #b57edc;
            --secondary-color: #ff6b6b;
            --accent-color: #ffbe0b;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
            --white: #ffffff;
            --black: #000000;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 20px rgba(0,0,0,0.1), 0 6px 6px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-gray);
            line-height: 1.6;
        }

        /* Header Styles */
        .header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 1rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--white);
            box-shadow: var(--shadow-md);
            height: 80px;
        }

        .nav-bar {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-bar a {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .nav-bar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-bar a.active {
            background-color: var(--white);
            color: var(--primary-dark);
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .page-title {
            font-size: 2.5rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            text-align: center;
        }

        /* Orders List Styles */
        .orders-list {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .order-card {
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .order-header {
            background-color: var(--primary-color);
            color: var(--white);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .order-id {
            font-size: 1.2rem;
            font-weight: 600;
        }

        .order-date {
            font-size: 0.9rem;
        }

        .order-status {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
        }

        .status-pending {
            background-color: var(--accent-color);
            color: var(--dark-gray);
        }

        .status-shipped {
            background-color: #3498db;
            color: var(--white);
        }

        .status-delivered {
            background-color: #2ecc71;
            color: var(--white);
        }

        .order-content {
            padding: 1.5rem;
        }

        .customer-info {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #eee;
        }

        .customer-info h3 {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        .customer-details {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 1rem;
        }

        .info-item {
            font-size: 0.9rem;
        }

        .info-item strong {
            display: block;
            color: var(--dark-gray);
        }

        .order-items {
            margin-bottom: 1.5rem;
        }

        .order-items h3 {
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: var(--primary-dark);
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table th,
        .items-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .items-table th {
            font-weight: 600;
            color: var(--dark-gray);
            background-color: #f9f9f9;
        }

        .order-total {
            font-size: 1.2rem;
            font-weight: 600;
            text-align: right;
            margin-top: 1rem;
            color: var(--primary-dark);
        }

        .order-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: center;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark-gray);
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .no-orders {
            text-align: center;
            padding: 3rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
        }

        .no-orders h3 {
            font-size: 1.5rem;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .no-orders p {
            margin-bottom: 1.5rem;
            color: var(--dark-gray);
        }

        .login-prompt {
            text-align: center;
            padding: 3rem;
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: var(--shadow-md);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="nav-bar">
            <a href="home.php">Home</a>
            <a href="about_us.php">About</a>
            <a href="breakfast.php">Menu</a>
            <a href="cart.php">Cart</a>
            <a href="orders.php" class="active">Orders</a>
            <a href="contact_us.php">Contact</a>
            <?php if ($isLoggedIn): ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <h1 class="page-title">My Orders</h1>

        <?php if (!$isLoggedIn): ?>
            <!-- Login Prompt -->
            <div class="login-prompt">
                <h3>Please Sign In</h3>
                <p>You need to be logged in to view your orders.</p>
                <a href="login.php" class="btn btn-primary">Sign In</a>
            </div>
        <?php elseif (empty($orders)): ?>
            <!-- No Orders -->
            <div class="no-orders">
                <h3>No Orders Yet</h3>
                <p>You haven't placed any orders yet. Browse our menu and place your first order!</p>
                <a href="breakfast.php" class="btn btn-primary">Browse Menu</a>
            </div>
        <?php else: ?>
            <!-- Orders List -->
            <div class="orders-list">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <span class="order-id">Order #<?php echo $order['id']; ?></span>
                            <span class="order-date"><?php echo date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
                            <span class="order-status status-<?php echo strtolower($order['order_status']); ?>"><?php echo $order['order_status']; ?></span>
                        </div>
                        <div class="order-content">
                            <div class="customer-info">
                                <h3>Delivery Information</h3>
                                <div class="customer-details">
                                    <div class="info-item">
                                        <strong>Name</strong>
                                        <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?>
                                    </div>
                                    <div class="info-item">
                                        <strong>Address</strong>
                                        <?php echo htmlspecialchars($order['address']); ?>
                                    </div>
                                    <div class="info-item">
                                        <strong>City</strong>
                                        <?php echo htmlspecialchars($order['city'] . ', ' . $order['state'] . ' ' . $order['postcode']); ?>
                                    </div>
                                    <div class="info-item">
                                        <strong>Contact</strong>
                                        <?php echo htmlspecialchars($order['phone']); ?>
                                    </div>
                                    <div class="info-item">
                                        <strong>Payment Method</strong>
                                        <?php echo htmlspecialchars($order['payment_method']); ?>
                                    </div>
                                </div>
                            </div>
                            <div class="order-items">
                                <h3>Order Items</h3>
                                <table class="items-table">
                                    <thead>
                                        <tr>
                                            <th>Item</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                                <td>₹<?php echo number_format($item['price'], 2); ?></td>
                                                <td><?php echo $item['quantity']; ?></td>
                                                <td>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div class="order-total">
                                    Total: ₹<?php echo number_format($order['total_amount'], 2); ?>
                                </div>
                            </div>
                            <div class="order-actions">
                                <a href="order_confirmation.php?order_id=<?php echo $order['id']; ?>" class="btn btn-primary">View Details</a>
                                <a href="contact_us.php" class="btn btn-secondary">Help</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <?php include 'web_footer.php'; ?>
</body>
</html> 