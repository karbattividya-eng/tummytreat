<?php
// Debug script for form submissions
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>TummyTreat Form Debugging</title>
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
    </style>
</head>
<body>
    <h1>TummyTreat Form Submission Debugger</h1>";

// Start output buffer to capture all output
ob_start();

echo "<div class='panel'>";
echo "<h2>Form Data Analysis</h2>";

// Check for POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h3>POST Data Received</h3>";
    
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // Create a log file for this submission
    $log_dir = __DIR__ . '/logs';
    if (!is_dir($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $log_file = $log_dir . '/form_submission_' . date('Y-m-d_H-i-s') . '.log';
    file_put_contents($log_file, "POST Data:\n" . print_r($_POST, true));
    
    echo "<p class='success'>Form data has been logged to: $log_file</p>";
    
    // Try to determine which form was submitted
    $form_type = "Unknown";
    
    if (isset($_POST['full_name']) && isset($_POST['mobile_no']) && isset($_POST['address']) && isset($_POST['msg'])) {
        $form_type = "Contact Form";
    } else if (isset($_POST['full_name']) && isset($_POST['mob_no']) && isset($_POST['email_id']) && isset($_POST['pwd'])) {
        $form_type = "Registration Form";
    } else if (isset($_POST['firstName']) && isset($_POST['lastName']) && isset($_POST['payment_method'])) {
        $form_type = "Order Form";
    }
    
    echo "<p><strong>Detected Form Type:</strong> $form_type</p>";
    
    // Database connection
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database = "tummytreat2";
    
    try {
        $conn = new mysqli($hostname, $username, $password, $database);
        
        if ($conn->connect_error) {
            echo "<p class='error'>❌ Database connection failed: " . $conn->connect_error . "</p>";
        } else {
            echo "<p class='success'>✅ Successfully connected to database</p>";
            
            // Insert the data based on form type
            switch ($form_type) {
                case "Contact Form":
                    $name = $conn->real_escape_string($_POST['full_name']);
                    $mobile = $conn->real_escape_string($_POST['mobile_no']);
                    $address = $conn->real_escape_string($_POST['address']);
                    $message = $conn->real_escape_string($_POST['msg']);
                    $date = date("Y-m-d");
                    $time = date("h:i:s a");
                    
                    $sql = "INSERT INTO contact_us (full_name, mobile_no, address, msg, date, time) 
                            VALUES ('$name', '$mobile', '$address', '$message', '$date', '$time')";
                    
                    if ($conn->query($sql)) {
                        echo "<p class='success'>✅ Successfully inserted contact form data (ID: " . $conn->insert_id . ")</p>";
                    } else {
                        echo "<p class='error'>❌ Error inserting contact form data: " . $conn->error . "</p>";
                        echo "<p>SQL: $sql</p>";
                    }
                    break;
                    
                case "Registration Form":
                    $name = $conn->real_escape_string($_POST['full_name']);
                    $mobile = $conn->real_escape_string($_POST['mob_no']);
                    $email = $conn->real_escape_string($_POST['email_id']);
                    $password = $conn->real_escape_string($_POST['pwd']);
                    $city = isset($_POST['city']) ? $conn->real_escape_string($_POST['city']) : '';
                    $date = date("Y-m-d");
                    $time = date("h:i:s a");
                    
                    $sql = "INSERT INTO registration (full_name, mob_no, email_id, pwd, city, date, time) 
                            VALUES ('$name', '$mobile', '$email', '$password', '$city', '$date', '$time')";
                    
                    if ($conn->query($sql)) {
                        echo "<p class='success'>✅ Successfully inserted registration data (ID: " . $conn->insert_id . ")</p>";
                    } else {
                        echo "<p class='error'>❌ Error inserting registration data: " . $conn->error . "</p>";
                        echo "<p>SQL: $sql</p>";
                    }
                    break;
                    
                case "Order Form":
                    $firstName = $conn->real_escape_string($_POST['firstName']);
                    $lastName = $conn->real_escape_string($_POST['lastName']);
                    $email = $conn->real_escape_string($_POST['email']);
                    $phone = $conn->real_escape_string($_POST['phone']);
                    $address = $conn->real_escape_string($_POST['address']);
                    $city = $conn->real_escape_string($_POST['city']);
                    $state = $conn->real_escape_string($_POST['state']);
                    $postcode = $conn->real_escape_string($_POST['postcode']);
                    $notes = isset($_POST['notes']) ? $conn->real_escape_string($_POST['notes']) : '';
                    $payment = $conn->real_escape_string($_POST['payment_method']);
                    $total = isset($_POST['total_amount']) ? floatval($_POST['total_amount']) : 0;
                    
                    $sql = "INSERT INTO orders (first_name, last_name, email, phone, address, city, state, postcode, notes, payment_method, total_amount, order_status, created_at) 
                            VALUES ('$firstName', '$lastName', '$email', '$phone', '$address', '$city', '$state', '$postcode', '$notes', '$payment', $total, 'Pending', NOW())";
                    
                    if ($conn->query($sql)) {
                        $orderId = $conn->insert_id;
                        echo "<p class='success'>✅ Successfully inserted order data (ID: $orderId)</p>";
                        
                        // If there are cart items, insert them too
                        if (isset($_POST['cart_items']) && is_array($_POST['cart_items'])) {
                            $itemSuccess = true;
                            
                            foreach ($_POST['cart_items'] as $item) {
                                $itemName = $conn->real_escape_string($item['name']);
                                $itemPrice = floatval($item['price']);
                                $itemQty = intval($item['quantity']);
                                
                                $itemSql = "INSERT INTO order_items (order_id, item_name, price, quantity) 
                                           VALUES ($orderId, '$itemName', $itemPrice, $itemQty)";
                                           
                                if (!$conn->query($itemSql)) {
                                    echo "<p class='error'>❌ Error inserting order item: " . $conn->error . "</p>";
                                    $itemSuccess = false;
                                }
                            }
                            
                            if ($itemSuccess) {
                                echo "<p class='success'>✅ Successfully inserted all order items</p>";
                            }
                        }
                    } else {
                        echo "<p class='error'>❌ Error inserting order data: " . $conn->error . "</p>";
                        echo "<p>SQL: $sql</p>";
                    }
                    break;
            }
            
            $conn->close();
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    }
} else {
    echo "<p class='warning'>⚠️ No POST data received. This tool is designed to analyze form submissions.</p>";
    echo "<p>To use this debugging tool:</p>";
    echo "<ol>";
    echo "<li>Modify your form's action attribute to point to this script: <code>&lt;form method='post' action='debug_application_form.php'&gt;</code></li>";
    echo "<li>Submit the form as normal</li>";
    echo "<li>This page will show the form data and attempt to insert it into the database</li>";
    echo "<li>Once debugging is complete, restore the original form action</li>";
    echo "</ol>";
}

echo "</div>";

// Check for database connection issues
echo "<div class='panel'>";
echo "<h2>Common Database Issues</h2>";

echo "<h3>Database Connection Checklist</h3>";
echo "<ul>";
echo "<li>Ensure XAMPP MySQL service is running</li>";
echo "<li>Verify database credentials in your application files</li>";
echo "<li>Check that the database 'tummytreat2' exists</li>";
echo "<li>Make sure required tables are created</li>";
echo "</ul>";

echo "<h3>Form Submission Checklist</h3>";
echo "<ul>";
echo "<li>Form method should be POST (not GET)</li>";
echo "<li>Form action should point to the correct processing script</li>";
echo "<li>Form field names must match what's expected in the processing script</li>";
echo "<li>Check for any JavaScript validation that might prevent submission</li>";
echo "</ul>";

echo "<h3>PHP Debugging Tips</h3>";
echo "<ul>";
echo "<li>Add <code>error_reporting(E_ALL); ini_set('display_errors', 1);</code> at the top of your PHP files</li>";
echo "<li>Use <code>var_dump(\$_POST);</code> to check what data is being submitted</li>";
echo "<li>Check for SQL errors by storing the query result: <code>\$result = \$conn->query(\$sql); if (!\$result) { echo \$conn->error; }</code></li>";
echo "</ul>";

echo "</div>";

// Provide navigation links
echo "<div class='panel'>";
echo "<h2>Debugging Tools</h2>";
echo "<ul>";
echo "<li><a href='master_setup.php'>Database Setup Tool</a> - Verify database and tables</li>";
echo "<li><a href='debug_db_operations.php'>Database Operations Debugger</a> - Test database connections and operations</li>";
echo "<li><a href=''>Back to Home</a></li>";
echo "</ul>";
echo "</div>";

// Flush the output buffer
ob_end_flush();

echo "</body></html>";
?> 