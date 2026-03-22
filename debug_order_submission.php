<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start output buffering to capture debug info
ob_start();

echo "<h2>Order Submission Debug</h2>";

// Check if the form was submitted
echo "<h3>Request Method: " . $_SERVER['REQUEST_METHOD'] . "</h3>";

// Check if there's POST data
if (!empty($_POST)) {
    echo "<h3>POST Data Found</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
} else {
    echo "<p style='color: red;'>No POST data received</p>";
    
    // Provide a test form
    echo "<h3>Test Order Submission Form</h3>";
    echo "<form method='post' action='process_order.php' id='testForm'>";
    echo "<input type='text' name='firstName' value='Test' placeholder='First Name'><br>";
    echo "<input type='text' name='lastName' value='User' placeholder='Last Name'><br>";
    echo "<input type='email' name='email' value='test@example.com' placeholder='Email'><br>";
    echo "<input type='text' name='phone' value='1234567890' placeholder='Phone'><br>";
    echo "<input type='text' name='address' value='123 Test St' placeholder='Address'><br>";
    echo "<input type='text' name='city' value='Test City' placeholder='City'><br>";
    echo "<input type='text' name='state' value='Test State' placeholder='State'><br>";
    echo "<input type='text' name='postcode' value='12345' placeholder='Postcode'><br>";
    echo "<textarea name='notes'>Test Order</textarea><br>";
    echo "<input type='text' name='paymentMethod' value='COD' placeholder='Payment Method'><br>";
    echo "<input type='text' name='totalAmount' value='500' placeholder='Total Amount'><br>";
    echo "<input type='hidden' name='items' value='[{\"name\":\"Test Item\",\"price\":500,\"quantity\":1}]'><br>";
    echo "<button type='button' id='submitForm'>Test Submit</button>";
    echo "</form>";
    
    // Add JavaScript to capture and display response
    echo "
    <script>
    document.getElementById('submitForm').addEventListener('click', function() {
        const formData = new FormData(document.getElementById('testForm'));
        
        fetch('process_order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            const responseElem = document.createElement('div');
            responseElem.innerHTML = '<h3>Response:</h3><pre>' + data + '</pre>';
            document.body.appendChild(responseElem);
        })
        .catch(error => {
            const errorElem = document.createElement('div');
            errorElem.innerHTML = '<h3>Error:</h3><pre>' + error + '</pre>';
            document.body.appendChild(errorElem);
        });
    });
    </script>
    ";
}

// Database connection details
$server = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

// Check database connection
echo "<h3>Testing Database Connection</h3>";
$conn = @mysqli_connect($server, $username, $password, $dbname);

if (!$conn) {
    echo "<p style='color: red;'>Database connection failed: " . mysqli_connect_error() . "</p>";
} else {
    echo "<p style='color: green;'>Database connection successful</p>";
    
    // Check if orders table exists
    $result = mysqli_query($conn, "SHOW TABLES LIKE 'orders'");
    if (mysqli_num_rows($result) > 0) {
        echo "<p style='color: green;'>Orders table exists</p>";
        
        // Check if order_items table exists
        $result = mysqli_query($conn, "SHOW TABLES LIKE 'order_items'");
        if (mysqli_num_rows($result) > 0) {
            echo "<p style='color: green;'>Order items table exists</p>";
        } else {
            echo "<p style='color: red;'>Order items table does not exist</p>";
        }
        
        // Show recent orders for debugging
        $ordersQuery = "SELECT * FROM orders ORDER BY id DESC LIMIT 5";
        $ordersResult = mysqli_query($conn, $ordersQuery);
        
        if ($ordersResult && mysqli_num_rows($ordersResult) > 0) {
            echo "<h3>Recent Orders</h3>";
            echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Payment Method</th><th>Status</th><th>Amount</th><th>Date</th></tr>";
            
            while ($order = mysqli_fetch_assoc($ordersResult)) {
                echo "<tr>";
                echo "<td>{$order['id']}</td>";
                echo "<td>{$order['first_name']} {$order['last_name']}</td>";
                echo "<td>{$order['email']}</td>";
                echo "<td>{$order['payment_method']}</td>";
                echo "<td>{$order['order_status']}</td>";
                echo "<td>₹{$order['total_amount']}</td>";
                echo "<td>{$order['created_at']}</td>";
                echo "</tr>";
            }
            
            echo "</table>";
        } else {
            echo "<p>No orders found in the database</p>";
        }
    } else {
        echo "<p style='color: red;'>Orders table does not exist</p>";
    }
    
    mysqli_close($conn);
}

// Check session data
echo "<h3>Session Data</h3>";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION)) {
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
} else {
    echo "<p>No session data found</p>";
}

// Check local storage via JavaScript
echo "
<h3>LocalStorage Check</h3>
<div id='localStorageData'>Checking...</div>
<script>
    const localStorageDiv = document.getElementById('localStorageData');
    let storageContent = '';
    
    if (localStorage.getItem('currentOrder')) {
        storageContent += '<p><strong>currentOrder:</strong></p><pre>' + JSON.stringify(JSON.parse(localStorage.getItem('currentOrder')), null, 2) + '</pre>';
    } else {
        storageContent += '<p>No currentOrder in localStorage</p>';
    }
    
    if (localStorage.getItem('cart')) {
        storageContent += '<p><strong>cart:</strong></p><pre>' + JSON.stringify(JSON.parse(localStorage.getItem('cart')), null, 2) + '</pre>';
    } else {
        storageContent += '<p>No cart in localStorage</p>';
    }
    
    localStorageDiv.innerHTML = storageContent;
</script>
";

// End of debugging
$debug_output = ob_get_clean();
echo $debug_output;
?> 