<?php
// Database Operations Debugger
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>TummyTreat Database Debug</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f8f9fa;
        }
        h1, h2, h3 {
            color: #6200ea;
        }
        .success {
            color: #28a745;
            font-weight: bold;
        }
        .warning {
            color: #ffc107;
            font-weight: bold;
        }
        .error {
            color: #dc3545;
            font-weight: bold;
        }
        .panel {
            background: white;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        pre {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 4px;
            overflow: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        th, td {
            padding: 8px;
            text-align: left;
            border: 1px solid #dee2e6;
        }
        th {
            background-color: #f8f9fa;
        }
        .test-form {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
        }
        .test-form input, .test-form textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        .test-form button {
            background: #6200ea;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <h1>TummyTreat Database Debugging Tool</h1>";

// Database credentials
$hostname = "localhost";
$username = "root";
$password = "";
$database = "tummytreat2";

// Test database connection
echo "<div class='panel'>";
echo "<h2>Database Connection Test</h2>";

try {
    $conn = new mysqli($hostname, $username, $password, $database);
    
    if ($conn->connect_error) {
        echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
        exit("</div></body></html>");
    } else {
        echo "<p class='success'>✅ Successfully connected to '$database' database</p>";
        
        // Get database info
        $dbInfo = $conn->query("SELECT VERSION() as version");
        if ($dbInfo) {
            $version = $dbInfo->fetch_assoc()['version'];
            echo "<p><strong>MySQL Version:</strong> $version</p>";
        }
    }
    
    echo "</div>";
    
    // Check tables
    $tables = ["orders", "order_items", "payment_logs", "razorpay_webhook_events", "registration", "contact_us"];
    
    echo "<div class='panel'>";
    echo "<h2>Table Structure & Permissions Check</h2>";
    
    echo "<table>";
    echo "<tr><th>Table</th><th>Status</th><th>Insert Permission</th><th>Record Count</th></tr>";
    
    foreach ($tables as $table) {
        // Check if table exists
        $result = $conn->query("SHOW TABLES LIKE '$table'");
        $exists = $result->num_rows > 0;
        
        if ($exists) {
            // Check insert permission by trying to insert and then delete a test record
            $insertPermission = "Unknown";
            $testValues = "";
            
            switch ($table) {
                case "orders":
                    $testValues = "(NULL, NULL, 'Test', 'User', 'test@example.com', '123456789', 'Test Address', 'Test City', 'Test State', '12345', 'Test Notes', 'COD', NULL, 'Test', 1.00, 'Pending', NOW())";
                    break;
                case "order_items":
                    // Need to check if we have any orders first
                    $orderCheck = $conn->query("SELECT id FROM orders LIMIT 1");
                    if ($orderCheck->num_rows > 0) {
                        $orderId = $orderCheck->fetch_assoc()['id'];
                        $testValues = "(NULL, $orderId, 'Test Item', 1.00, 1)";
                    } else {
                        $insertPermission = "Skipped (no parent order)";
                    }
                    break;
                case "payment_logs":
                    // Need to check if we have any orders first
                    $orderCheck = $conn->query("SELECT id FROM orders LIMIT 1");
                    if ($orderCheck->num_rows > 0) {
                        $orderId = $orderCheck->fetch_assoc()['id'];
                        $testValues = "(NULL, $orderId, 'test_payment', 1.00, 'Test', 'test data', NOW())";
                    } else {
                        $insertPermission = "Skipped (no parent order)";
                    }
                    break;
                case "razorpay_webhook_events":
                    $testValues = "(NULL, 'test_event_" . time() . "', 'test_type', NULL, NULL, 'Test', 'test data', NOW())";
                    break;
                case "registration":
                    $testValues = "(NULL, 'Test User', '0000000000', 'test@example.com', 'test_password', 'Test City', NOW(), NOW())";
                    break;
                case "contact_us":
                    $testValues = "(NULL, 'Test User', '0000000000', 'Test Address', 'Test Message', NOW(), NOW())";
                    break;
            }
            
            if ($testValues && $insertPermission != "Skipped (no parent order)") {
                // Try to insert
                $insertSql = "INSERT INTO $table VALUES $testValues";
                
                if ($conn->query($insertSql)) {
                    $insertId = $conn->insert_id;
                    
                    // Delete the test record
                    $conn->query("DELETE FROM $table WHERE id = $insertId");
                    
                    $insertPermission = "<span class='success'>✅ Allowed</span>";
                } else {
                    $insertPermission = "<span class='error'>❌ Failed: " . $conn->error . "</span>";
                }
            }
            
            // Count records
            $countResult = $conn->query("SELECT COUNT(*) as count FROM $table");
            if ($countResult) {
                $count = $countResult->fetch_assoc()['count'];
            } else {
                $count = "Error: " . $conn->error;
            }
            
            echo "<tr>
                <td>$table</td>
                <td><span class='success'>✅ Exists</span></td>
                <td>$insertPermission</td>
                <td>$count</td>
            </tr>";
        } else {
            echo "<tr>
                <td>$table</td>
                <td><span class='error'>❌ Missing</span></td>
                <td>N/A</td>
                <td>N/A</td>
            </tr>";
        }
    }
    
    echo "</table>";
    echo "</div>";
    
    // Test Form Section
    echo "<div class='panel'>";
    echo "<h2>Database Test Forms</h2>";
    echo "<p>Use these forms to test direct database operations and bypass your application code.</p>";
    
    // Test which table to insert into
    $testTable = isset($_POST['test_table']) ? $_POST['test_table'] : '';
    $testAction = isset($_POST['test_action']) ? $_POST['test_action'] : '';
    
    // Process test form submission
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $testAction === 'test_insert') {
        echo "<h3>Test Results</h3>";
        
        try {
            switch ($testTable) {
                case 'registration':
                    $name = $conn->real_escape_string($_POST['name']);
                    $mobile = $conn->real_escape_string($_POST['mobile']);
                    $email = $conn->real_escape_string($_POST['email']);
                    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                    $city = $conn->real_escape_string($_POST['city']);
                    
                    $sql = "INSERT INTO registration (full_name, mob_no, email_id, pwd, city, date, time) 
                           VALUES ('$name', '$mobile', '$email', '$password', '$city', NOW(), NOW())";
                    
                    if ($conn->query($sql)) {
                        echo "<p class='success'>✅ Successfully inserted test registration record (ID: " . $conn->insert_id . ")</p>";
                    } else {
                        echo "<p class='error'>❌ Error inserting registration: " . $conn->error . "</p>";
                    }
                    break;
                    
                case 'contact_us':
                    $name = $conn->real_escape_string($_POST['name']);
                    $mobile = $conn->real_escape_string($_POST['mobile']);
                    $address = $conn->real_escape_string($_POST['address']);
                    $message = $conn->real_escape_string($_POST['message']);
                    
                    $sql = "INSERT INTO contact_us (full_name, mobile_no, address, msg, date, time) 
                           VALUES ('$name', '$mobile', '$address', '$message', NOW(), NOW())";
                    
                    if ($conn->query($sql)) {
                        echo "<p class='success'>✅ Successfully inserted test contact record (ID: " . $conn->insert_id . ")</p>";
                    } else {
                        echo "<p class='error'>❌ Error inserting contact: " . $conn->error . "</p>";
                    }
                    break;
                    
                case 'orders':
                    $firstName = $conn->real_escape_string($_POST['firstName']);
                    $lastName = $conn->real_escape_string($_POST['lastName']);
                    $email = $conn->real_escape_string($_POST['email']);
                    $phone = $conn->real_escape_string($_POST['phone']);
                    $address = $conn->real_escape_string($_POST['address']);
                    $city = $conn->real_escape_string($_POST['city']);
                    $state = $conn->real_escape_string($_POST['state']);
                    $postcode = $conn->real_escape_string($_POST['postcode']);
                    $payment = $conn->real_escape_string($_POST['payment_method']);
                    $amount = floatval($_POST['amount']);
                    
                    $sql = "INSERT INTO orders (first_name, last_name, email, phone, address, city, state, postcode, notes, payment_method, total_amount, order_status, created_at) 
                           VALUES ('$firstName', '$lastName', '$email', '$phone', '$address', '$city', '$state', '$postcode', 'Test order', '$payment', $amount, 'Pending', NOW())";
                    
                    if ($conn->query($sql)) {
                        echo "<p class='success'>✅ Successfully inserted test order record (ID: " . $conn->insert_id . ")</p>";
                    } else {
                        echo "<p class='error'>❌ Error inserting order: " . $conn->error . "</p>";
                    }
                    break;
            }
        } catch (Exception $e) {
            echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
        }
    }
    
    // Display the appropriate test form
    echo "<form method='post' action='' class='test-form'>";
    echo "<div class='form-group'>
            <label for='test_table'>Select table to test:</label>
            <select name='test_table' id='test_table' onchange='this.form.submit()'>
                <option value=''>Select a table</option>
                <option value='registration'" . ($testTable == 'registration' ? " selected" : "") . ">Registration</option>
                <option value='contact_us'" . ($testTable == 'contact_us' ? " selected" : "") . ">Contact Us</option>
                <option value='orders'" . ($testTable == 'orders' ? " selected" : "") . ">Orders</option>
            </select>
        </div>";
    
    if ($testTable) {
        echo "<input type='hidden' name='test_action' value='test_insert'>";
        
        switch ($testTable) {
            case 'registration':
                echo "<h3>Test Registration Insert</h3>";
                echo "<div class='form-group'>
                        <label for='name'>Full Name:</label>
                        <input type='text' name='name' id='name' value='Test User' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='mobile'>Mobile:</label>
                        <input type='text' name='mobile' id='mobile' value='9876543210' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='email'>Email:</label>
                        <input type='email' name='email' id='email' value='test@example.com' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='password'>Password:</label>
                        <input type='password' name='password' id='password' value='password123' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='city'>City:</label>
                        <input type='text' name='city' id='city' value='Test City' required>
                    </div>";
                break;
                
            case 'contact_us':
                echo "<h3>Test Contact Insert</h3>";
                echo "<div class='form-group'>
                        <label for='name'>Full Name:</label>
                        <input type='text' name='name' id='name' value='Test User' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='mobile'>Mobile:</label>
                        <input type='text' name='mobile' id='mobile' value='9876543210' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='address'>Address:</label>
                        <input type='text' name='address' id='address' value='Test Address' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='message'>Message:</label>
                        <textarea name='message' id='message' required>This is a test message</textarea>
                    </div>";
                break;
                
            case 'orders':
                echo "<h3>Test Order Insert</h3>";
                echo "<div class='form-group'>
                        <label for='firstName'>First Name:</label>
                        <input type='text' name='firstName' id='firstName' value='Test' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='lastName'>Last Name:</label>
                        <input type='text' name='lastName' id='lastName' value='User' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='email'>Email:</label>
                        <input type='email' name='email' id='email' value='test@example.com' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='phone'>Phone:</label>
                        <input type='text' name='phone' id='phone' value='9876543210' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='address'>Address:</label>
                        <input type='text' name='address' id='address' value='Test Address' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='city'>City:</label>
                        <input type='text' name='city' id='city' value='Test City' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='state'>State:</label>
                        <input type='text' name='state' id='state' value='Test State' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='postcode'>Postcode:</label>
                        <input type='text' name='postcode' id='postcode' value='123456' required>
                    </div>";
                echo "<div class='form-group'>
                        <label for='payment_method'>Payment Method:</label>
                        <select name='payment_method' id='payment_method'>
                            <option value='COD'>Cash on Delivery</option>
                            <option value='Razorpay'>Razorpay</option>
                        </select>
                    </div>";
                echo "<div class='form-group'>
                        <label for='amount'>Amount:</label>
                        <input type='number' name='amount' id='amount' value='500' step='0.01' required>
                    </div>";
                break;
        }
        
        echo "<button type='submit'>Test Insert</button>";
    }
    
    echo "</form>";
    echo "</div>";
    
    // Database Query Log
    echo "<div class='panel'>";
    echo "<h2>Database Query Debugging</h2>";
    
    // Enable query logging if supported
    $queryLoggingResult = $conn->query("SHOW VARIABLES LIKE 'general_log'");
    if ($queryLoggingResult && $queryLoggingResult->num_rows > 0) {
        $logStatus = $queryLoggingResult->fetch_assoc()['Value'];
        echo "<p><strong>General Query Log Status:</strong> $logStatus</p>";
        
        $logFileResult = $conn->query("SHOW VARIABLES LIKE 'general_log_file'");
        if ($logFileResult && $logFileResult->num_rows > 0) {
            $logFile = $logFileResult->fetch_assoc()['Value'];
            echo "<p><strong>Log File Location:</strong> $logFile</p>";
        }
    } else {
        echo "<p class='warning'>⚠️ Could not determine query logging status</p>";
    }
    
    // Diagnostic queries
    echo "<h3>Table Engine Types</h3>";
    $tables = $conn->query("SELECT table_name, engine FROM information_schema.tables WHERE table_schema = '$database'");
    
    if ($tables) {
        echo "<table>";
        echo "<tr><th>Table</th><th>Engine</th></tr>";
        
        while ($row = $tables->fetch_assoc()) {
            echo "<tr><td>{$row['table_name']}</td><td>{$row['engine']}</td></tr>";
        }
        
        echo "</table>";
    }
    
    echo "</div>";
    
    // Close connection
    $conn->close();
    
} catch (Exception $e) {
    echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    echo "</div>";
}

echo "</body></html>";
?> 