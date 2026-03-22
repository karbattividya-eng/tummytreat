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

// Get order ID from URL
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

// Get order details from database
$order = null;
$orderItems = [];

if ($order_id > 0) {
    // Get order details
    $orderSql = "SELECT * FROM orders WHERE id = ?";
    $orderStmt = mysqli_prepare($conn, $orderSql);
    mysqli_stmt_bind_param($orderStmt, "i", $order_id);
    mysqli_stmt_execute($orderStmt);
    $orderResult = mysqli_stmt_get_result($orderStmt);
    
    if ($orderResult && mysqli_num_rows($orderResult) > 0) {
        $order = mysqli_fetch_assoc($orderResult);
        
        // Get order items
        $itemsSql = "SELECT * FROM order_items WHERE order_id = ?";
        $itemsStmt = mysqli_prepare($conn, $itemsSql);
        mysqli_stmt_bind_param($itemsStmt, "i", $order_id);
        mysqli_stmt_execute($itemsStmt);
        $itemsResult = mysqli_stmt_get_result($itemsStmt);
        
        if ($itemsResult) {
            while ($item = mysqli_fetch_assoc($itemsResult)) {
                $orderItems[] = $item;
            }
        }
        
        mysqli_stmt_close($itemsStmt);
    }
    
    mysqli_stmt_close($orderStmt);
}

// Close database connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation | FoodExpress</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .confirmation-container {
            text-align: center;
            background: #ffffff;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 100%;
        }

        .confirmation-container h1 {
            font-size: 2.5rem;
            color: #8a2be2;
            margin-bottom: 1rem;
        }

        .confirmation-container p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #555;
        }

        .order-summary {
            text-align: left;
            margin-bottom: 2rem;
        }

        .order-summary h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #343a40;
        }

        .order-summary .order-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .order-summary .order-item span {
            font-size: 1rem;
        }

        .order-summary .total {
            font-weight: bold;
            font-size: 1.2rem;
            margin-top: 1rem;
            border-top: 2px solid #8a2be2;
            padding-top: 1rem;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #8a2be2;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #5c0dac;
        }

        .btn-secondary {
            background-color: #f0f0f0;
            color: #343a40;
            margin-left: 1rem;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .tracking-steps {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: space-between;
            margin: 2rem 0;
        }

        .step {
            flex: 1;
            text-align: center;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            position: relative;
        }

        .step.active {
            background-color: #8a2be2;
            color: #fff;
            font-weight: bold;
        }

        .step:not(:last-child)::after {
            content: "";
            position: absolute;
            top: 50%;
            right: -10%;
            width: 20%;
            height: 2px;
            background-color: #ddd;
            transform: translateY(-50%);
        }

        .step.active:not(:last-child)::after {
            background-color: #8a2be2;
        }

        .customer-info {
            text-align: left;
            margin-bottom: 2rem;
            padding: 1rem;
            background-color: #f9f9f9;
            border-radius: 8px;
        }

        .customer-info p {
            margin: 0.5rem 0;
            font-size: 1rem;
        }

        .customer-info strong {
            font-weight: 600;
            color: #343a40;
        }

        .status-completed, .status-verified {
            color: #28a745;
            font-weight: bold;
        }

        .status-pending {
            color: #ffc107;
            font-weight: bold;
        }

        .status-failed, .status-amount-mismatch {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="confirmation-container">
        <h1>Order Confirmed!</h1>
        <?php if ($order): ?>
            <p>Thank you for your order, <?php echo htmlspecialchars($order['first_name']); ?>. Your food is being prepared and will be delivered shortly.</p>

            <div class="customer-info">
                <h3>Customer Information</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($order['first_name'] . ' ' . $order['last_name']); ?></p>
                <p><strong>Address:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                <p><strong>City:</strong> <?php echo htmlspecialchars($order['city']); ?>, <?php echo htmlspecialchars($order['state']); ?> <?php echo htmlspecialchars($order['postcode']); ?></p>
                <p><strong>Phone:</strong> <?php echo htmlspecialchars($order['phone']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($order['email']); ?></p>
                <p><strong>Payment Method:</strong> <?php echo htmlspecialchars($order['payment_method']); ?></p>
                <?php if (!empty($order['notes'])): ?>
                    <p><strong>Notes:</strong> <?php echo htmlspecialchars($order['notes']); ?></p>
                <?php endif; ?>
            </div>

            <div class="order-summary">
                <h3>Order Summary</h3>
                <div id="order-items">
                    <?php foreach ($orderItems as $item): ?>
                        <div class="order-item">
                            <span><?php echo htmlspecialchars($item['item_name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                            <span>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-item total">
                    <span>Total:</span>
                    <span>₹<?php echo number_format($order['total_amount'], 2); ?></span>
                </div>
            </div>

            <div class="order-details">
                <h3>Order Details</h3>
                <div class="order-info">
                    <div class="info-group">
                        <span class="label">Order Number:</span>
                        <span class="value">#<?php echo $order_id; ?></span>
                    </div>
                    <div class="info-group">
                        <span class="label">Date:</span>
                        <span class="value"><?php echo date('F j, Y', strtotime($order['created_at'])); ?></span>
                    </div>
                    <div class="info-group">
                        <span class="label">Payment Method:</span>
                        <span class="value"><?php echo $order['payment_method']; ?></span>
                    </div>
                    <div class="info-group">
                        <span class="label">Payment Status:</span>
                        <span class="value status-<?php echo strtolower($order['payment_status']); ?>">
                            <?php echo $order['payment_status']; ?>
                        </span>
                    </div>
                    <?php if ($order['payment_method'] === 'Razorpay' && !empty($order['payment_id'])): ?>
                    <div class="info-group">
                        <span class="label">Payment ID:</span>
                        <span class="value"><?php echo $order['payment_id']; ?></span>
                    </div>
                    <?php endif; ?>
                    <div class="info-group">
                        <span class="label">Total Amount:</span>
                        <span class="value">₹<?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <p>Invalid order or order not found. Please contact customer support if you need assistance.</p>
        <?php endif; ?>

        <div style="margin-top: 2rem;">
            <a href="home.php" class="btn btn-primary">Go to Homepage</a>
            <a href="orders.php" class="btn btn-secondary">View My Orders</a>
        </div>

        <div class="order-tracking">
            <h3>Order Status</h3>
            <ul class="tracking-steps">
                <li class="step active" id="step-placed">Order Placed</li>
                <li class="step" id="step-shipped">Shipped</li>
                <li class="step" id="step-delivered">Delivered</li>
            </ul>
        </div>
    </div>

    <script>
        // Simulate status update
        setTimeout(() => {
            const stepPlaced = document.getElementById('step-placed');
            const stepShipped = document.getElementById('step-shipped');
            stepPlaced.classList.remove('active');
            stepShipped.classList.add('active');
        }, 5000); // Update after 5 seconds

        setTimeout(() => {
            const stepShipped = document.getElementById('step-shipped');
            const stepDelivered = document.getElementById('step-delivered');
            stepShipped.classList.remove('active');
            stepDelivered.classList.add('active');
        }, 10000); // Update after 10 seconds
    </script>
</body>
</html>