<?php
session_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start logging output
$logFile = 'order_process_log.txt';
$logMessage = "[" . date('Y-m-d H:i:s') . "] Process started\n";
file_put_contents($logFile, $logMessage, FILE_APPEND);

// Database connection details
$server = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

// Create database connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    $error = "Connection failed: " . mysqli_connect_error();
    $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    die($error);
}

$logMessage = "[" . date('Y-m-d H:i:s') . "] Database connection successful\n";
file_put_contents($logFile, $logMessage, FILE_APPEND);

// Process order data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Log POST data
    $logMessage = "[" . date('Y-m-d H:i:s') . "] POST data received: " . print_r($_POST, true) . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Check if POST data is complete
    $requiredFields = ['firstName', 'lastName', 'email', 'phone', 'address', 'city', 'state', 'postcode', 'paymentMethod', 'totalAmount', 'items'];
    $missingFields = [];
    
    foreach ($requiredFields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            $missingFields[] = $field;
        }
    }
    
    if (!empty($missingFields)) {
        $error = "Missing required fields: " . implode(', ', $missingFields);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        $response = array(
            'status' => 'error',
            'message' => $error
        );
        
        echo json_encode($response);
        exit;
    }
    
    // Get order data from POST
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $state = mysqli_real_escape_string($conn, $_POST['state']);
    $postcode = mysqli_real_escape_string($conn, $_POST['postcode']);
    $notes = isset($_POST['notes']) ? mysqli_real_escape_string($conn, $_POST['notes']) : '';
    $paymentMethod = mysqli_real_escape_string($conn, $_POST['paymentMethod']);
    $totalAmount = floatval($_POST['totalAmount']);
    
    // Get payment ID for Razorpay payments
    $paymentId = isset($_POST['paymentId']) ? mysqli_real_escape_string($conn, $_POST['paymentId']) : null;
    
    // Set payment status based on payment method
    $paymentStatus = ($paymentMethod === 'COD') ? 'Pending' : 'Completed';
    
    // Get user ID if logged in
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    $logMessage = "[" . date('Y-m-d H:i:s') . "] Processed data: User ID: $userId, Name: $firstName $lastName, Payment: $paymentMethod, Amount: $totalAmount\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Check if orders table exists
    $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
    if (mysqli_num_rows($tableCheck) == 0) {
        $error = "Orders table does not exist";
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        $response = array(
            'status' => 'error',
            'message' => $error
        );
        
        echo json_encode($response);
        exit;
    }
    
    // Check table structure
    $tableStructure = mysqli_query($conn, "DESCRIBE orders");
    $columns = [];
    while ($column = mysqli_fetch_assoc($tableStructure)) {
        $columns[] = $column['Field'];
    }
    
    $logMessage = "[" . date('Y-m-d H:i:s') . "] Orders table columns: " . implode(', ', $columns) . "\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Verify required columns exist
    $requiredColumns = ['user_id', 'first_name', 'last_name', 'email', 'phone', 'address', 'city', 'state', 'postcode', 'notes', 'payment_method', 'payment_id', 'payment_status', 'total_amount'];
    $missingColumns = [];
    
    foreach ($requiredColumns as $column) {
        if (!in_array($column, $columns)) {
            $missingColumns[] = $column;
        }
    }
    
    if (!empty($missingColumns)) {
        $error = "Missing required columns in orders table: " . implode(', ', $missingColumns);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        // Try to add missing columns
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Attempting to add missing columns\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        foreach ($missingColumns as $column) {
            $alterQuery = "";
            switch ($column) {
                case 'payment_id':
                    $alterQuery = "ALTER TABLE orders ADD COLUMN payment_id VARCHAR(100) NULL AFTER payment_method";
                    break;
                case 'payment_status':
                    $alterQuery = "ALTER TABLE orders ADD COLUMN payment_status VARCHAR(50) DEFAULT 'Pending' AFTER payment_id";
                    break;
                default:
                    // Default column type if not specifically defined
                    $alterQuery = "ALTER TABLE orders ADD COLUMN $column VARCHAR(255) NULL";
                    break;
            }
            
            if (!empty($alterQuery)) {
                $result = mysqli_query($conn, $alterQuery);
                $logMessage = "[" . date('Y-m-d H:i:s') . "] Adding column $column: " . ($result ? "Success" : "Failed: " . mysqli_error($conn)) . "\n";
                file_put_contents($logFile, $logMessage, FILE_APPEND);
            }
        }
    }
    
    // Insert order into database with payment data
    $sql = "INSERT INTO orders (user_id, first_name, last_name, email, phone, address, city, state, postcode, notes, payment_method, payment_id, payment_status, total_amount) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $logMessage = "[" . date('Y-m-d H:i:s') . "] SQL query: $sql\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        $error = "Prepare statement failed: " . mysqli_error($conn);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        $response = array(
            'status' => 'error',
            'message' => $error
        );
        
        echo json_encode($response);
        exit;
    }
    
    mysqli_stmt_bind_param($stmt, "issssssssssssd", $userId, $firstName, $lastName, $email, $phone, $address, $city, $state, $postcode, $notes, $paymentMethod, $paymentId, $paymentStatus, $totalAmount);
    
    if (mysqli_stmt_execute($stmt)) {
        $orderId = mysqli_insert_id($conn);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Order inserted successfully with ID: $orderId\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        // Get order items from POST
        $items = json_decode($_POST['items'], true);
        
        if (is_array($items)) {
            // Check if order_items table exists
            $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'order_items'");
            if (mysqli_num_rows($tableCheck) == 0) {
                $logMessage = "[" . date('Y-m-d H:i:s') . "] order_items table does not exist, creating it\n";
                file_put_contents($logFile, $logMessage, FILE_APPEND);
                
                // Create order_items table
                $createTableQuery = "
                    CREATE TABLE IF NOT EXISTS order_items (
                      id int(11) NOT NULL AUTO_INCREMENT,
                      order_id int(11) NOT NULL,
                      item_name varchar(255) NOT NULL,
                      price decimal(10,2) NOT NULL,
                      quantity int(11) NOT NULL,
                      PRIMARY KEY (id),
                      KEY order_id (order_id),
                      CONSTRAINT order_items_ibfk_1 FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
                ";
                
                $result = mysqli_query($conn, $createTableQuery);
                $logMessage = "[" . date('Y-m-d H:i:s') . "] Creating order_items table: " . ($result ? "Success" : "Failed: " . mysqli_error($conn)) . "\n";
                file_put_contents($logFile, $logMessage, FILE_APPEND);
            }
            
            // Insert each item into order_items table
            $itemSql = "INSERT INTO order_items (order_id, item_name, price, quantity) VALUES (?, ?, ?, ?)";
            $itemStmt = mysqli_prepare($conn, $itemSql);
            
            if (!$itemStmt) {
                $error = "Prepare statement for items failed: " . mysqli_error($conn);
                $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
                file_put_contents($logFile, $logMessage, FILE_APPEND);
            } else {
                $logMessage = "[" . date('Y-m-d H:i:s') . "] Processing " . count($items) . " order items\n";
                file_put_contents($logFile, $logMessage, FILE_APPEND);
                
                foreach ($items as $item) {
                    $itemName = mysqli_real_escape_string($conn, $item['name']);
                    $price = floatval($item['price']);
                    $quantity = intval($item['quantity']);
                    
                    mysqli_stmt_bind_param($itemStmt, "isdi", $orderId, $itemName, $price, $quantity);
                    $result = mysqli_stmt_execute($itemStmt);
                    
                    $logMessage = "[" . date('Y-m-d H:i:s') . "] Inserted item: $itemName, Price: $price, Qty: $quantity - " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($itemStmt)) . "\n";
                    file_put_contents($logFile, $logMessage, FILE_APPEND);
                }
                
                mysqli_stmt_close($itemStmt);
            }
        } else {
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Warning: No valid items found in the order\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
        }
        
        // If Razorpay payment, verify it with Razorpay API
        if ($paymentMethod === 'Razorpay' && $paymentId) {
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Verifying Razorpay payment: $paymentId\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
            verifyRazorpayPayment($paymentId, $totalAmount, $orderId, $conn);
        }
        
        // Return success response
        $response = array(
            'status' => 'success',
            'message' => 'Order placed successfully',
            'order_id' => $orderId
        );
        
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Order process completed successfully\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        echo json_encode($response);
    } else {
        // Return error response
        $error = "Failed to place order: " . mysqli_stmt_error($stmt);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        $response = array(
            'status' => 'error',
            'message' => $error
        );
        
        echo json_encode($response);
    }
    
    mysqli_stmt_close($stmt);
} else {
    // Return error if not a POST request
    $error = "Invalid request method: " . $_SERVER["REQUEST_METHOD"];
    $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    $response = array(
        'status' => 'error',
        'message' => 'Invalid request method'
    );
    
    echo json_encode($response);
}

/**
 * Verify Razorpay payment with Razorpay API
 * 
 * @param string $paymentId Razorpay payment ID
 * @param float $amount Order amount
 * @param int $orderId Order ID in database
 * @param mysqli $conn Database connection
 */
function verifyRazorpayPayment($paymentId, $amount, $orderId, $conn) {
    global $logFile;
    
    $logMessage = "[" . date('Y-m-d H:i:s') . "] Starting Razorpay verification for payment ID: $paymentId\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Razorpay API credentials
    $razorpayKeyId = 'rzp_test_TpvzlvEgINGWPh';
    $razorpayKeySecret = 'uq0NuRxmQNZCr2k7KfW12tSR';
    
    // Initialize cURL
    $ch = curl_init();
    
    // Set cURL options
    curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/payments/$paymentId");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $razorpayKeyId . ':' . $razorpayKeySecret);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    
    // Execute cURL session and get response
    $response = curl_exec($ch);
    
    // Check for cURL errors
    if(curl_errno($ch)) {
        $error = "cURL Error: " . curl_error($ch);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] $error\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
    
    // Log the response
    $logMessage = "[" . date('Y-m-d H:i:s') . "] Razorpay API response: $response\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    
    // Close cURL session
    curl_close($ch);
    
    // Decode response
    $paymentData = json_decode($response, true);
    
    // Check if payment logs table exists
    $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'payment_logs'");
    if (mysqli_num_rows($tableCheck) == 0) {
        $logMessage = "[" . date('Y-m-d H:i:s') . "] payment_logs table does not exist, creating it\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        // Create payment_logs table
        $createTableQuery = "
            CREATE TABLE IF NOT EXISTS payment_logs (
              id int(11) NOT NULL AUTO_INCREMENT,
              order_id int(11) NOT NULL,
              payment_id varchar(100) NOT NULL,
              amount decimal(10,2) NOT NULL,
              status varchar(50) NOT NULL,
              transaction_data text NOT NULL,
              created_at timestamp NOT NULL DEFAULT current_timestamp(),
              PRIMARY KEY (id),
              KEY order_id (order_id),
              KEY payment_id (payment_id),
              CONSTRAINT payment_logs_ibfk_1 FOREIGN KEY (order_id) REFERENCES orders (id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
        ";
        
        $result = mysqli_query($conn, $createTableQuery);
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Creating payment_logs table: " . ($result ? "Success" : "Failed: " . mysqli_error($conn)) . "\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
    
    // Check if payment is successful
    if (isset($paymentData['status']) && $paymentData['status'] === 'captured') {
        // Amount in razorpay is in paise, convert to rupees and compare
        $razorpayAmount = $paymentData['amount'] / 100;
        
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Razorpay amount: $razorpayAmount, Order amount: $amount\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        if ($razorpayAmount == $amount) {
            // Update order status in database
            $sql = "UPDATE orders SET payment_status = 'Verified' WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $orderId);
            $result = mysqli_stmt_execute($stmt);
            
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Updated order status to Verified: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
            
            mysqli_stmt_close($stmt);
            
            // Log payment verification
            $sql = "INSERT INTO payment_logs (order_id, payment_id, amount, status, transaction_data) 
                    VALUES (?, ?, ?, 'Verified', ?)";
            $stmt = mysqli_prepare($conn, $sql);
            $transactionData = json_encode($paymentData);
            mysqli_stmt_bind_param($stmt, "isds", $orderId, $paymentId, $amount, $transactionData);
            $result = mysqli_stmt_execute($stmt);
            
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Logged payment verification: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
            
            mysqli_stmt_close($stmt);
        } else {
            // Amount mismatch, log fraud attempt
            $sql = "UPDATE orders SET payment_status = 'Amount Mismatch' WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $orderId);
            $result = mysqli_stmt_execute($stmt);
            
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Updated order status to Amount Mismatch: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
            
            mysqli_stmt_close($stmt);
            
            // Log payment issue
            $sql = "INSERT INTO payment_logs (order_id, payment_id, amount, status, transaction_data) 
                    VALUES (?, ?, ?, 'Amount Mismatch', ?)";
            $stmt = mysqli_prepare($conn, $sql);
            $transactionData = json_encode($paymentData);
            mysqli_stmt_bind_param($stmt, "isds", $orderId, $paymentId, $amount, $transactionData);
            $result = mysqli_stmt_execute($stmt);
            
            $logMessage = "[" . date('Y-m-d H:i:s') . "] Logged payment amount mismatch: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
            file_put_contents($logFile, $logMessage, FILE_APPEND);
            
            mysqli_stmt_close($stmt);
        }
    } else {
        // Payment not captured, log issue
        $sql = "UPDATE orders SET payment_status = 'Failed' WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $orderId);
        $result = mysqli_stmt_execute($stmt);
        
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Updated order status to Failed: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        mysqli_stmt_close($stmt);
        
        // Log payment issue
        $sql = "INSERT INTO payment_logs (order_id, payment_id, amount, status, transaction_data) 
                VALUES (?, ?, ?, 'Failed', ?)";
        $stmt = mysqli_prepare($conn, $sql);
        $transactionData = json_encode($paymentData);
        mysqli_stmt_bind_param($stmt, "isds", $orderId, $paymentId, $amount, $transactionData);
        $result = mysqli_stmt_execute($stmt);
        
        $logMessage = "[" . date('Y-m-d H:i:s') . "] Logged payment failure: " . ($result ? "Success" : "Failed: " . mysqli_stmt_error($stmt)) . "\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
        
        mysqli_stmt_close($stmt);
    }
}

// Close database connection
mysqli_close($conn);

$logMessage = "[" . date('Y-m-d H:i:s') . "] Process completed\n";
file_put_contents($logFile, $logMessage, FILE_APPEND);
?> 