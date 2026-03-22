<?php
// Debug script for registration process
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html>
<head>
    <title>Registration Debug Tool</title>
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
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }
        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 4px;
        }
        button {
            background: #6200ea;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <h1>Registration Process Debugging Tool</h1>";

// Check for database connectivity to both databases
echo "<div class='panel'>";
echo "<h2>Database Connection Test</h2>";

$databases = [
    [
        'name' => 'tummytreat2',
        'host' => 'localhost',
        'user' => 'root',
        'pass' => ''
    ],
    [
        'name' => 'food_delivery',
        'host' => 'localhost',
        'user' => 'root',
        'pass' => ''
    ]
];

foreach ($databases as $db) {
    try {
        $conn = new mysqli($db['host'], $db['user'], $db['pass'], $db['name']);
        
        if ($conn->connect_error) {
            echo "<p><strong>{$db['name']}:</strong> <span class='error'>❌ Connection failed: " . $conn->connect_error . "</span></p>";
        } else {
            echo "<p><strong>{$db['name']}:</strong> <span class='success'>✅ Connected successfully</span></p>";
            
            // Check if registration table exists
            $result = $conn->query("SHOW TABLES LIKE 'registration'");
            if ($result->num_rows > 0) {
                echo "<p>- Table 'registration': <span class='success'>✅ Exists</span></p>";
                
                // Check table structure
                $columns = $conn->query("DESCRIBE registration");
                if ($columns) {
                    echo "<table>";
                    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
                    
                    while ($col = $columns->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$col['Field']}</td>";
                        echo "<td>{$col['Type']}</td>";
                        echo "<td>{$col['Null']}</td>";
                        echo "<td>{$col['Key']}</td>";
                        echo "<td>{$col['Default']}</td>";
                        echo "</tr>";
                    }
                    
                    echo "</table>";
                }
                
                // Get record count
                $countResult = $conn->query("SELECT COUNT(*) as count FROM registration");
                if ($countResult) {
                    $count = $countResult->fetch_assoc()['count'];
                    echo "<p>- Record count: <strong>$count</strong></p>";
                }
            } else {
                echo "<p>- Table 'registration': <span class='error'>❌ Does not exist</span></p>";
            }
            
            $conn->close();
        }
    } catch (Exception $e) {
        echo "<p><strong>{$db['name']}:</strong> <span class='error'>❌ Exception: " . $e->getMessage() . "</span></p>";
    }
    
    echo "<hr>";
}

echo "</div>";

// Test registration function
echo "<div class='panel'>";
echo "<h2>Registration Function Test</h2>";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['test_registration'])) {
    try {
        $functionType = $_POST['function_type'];
        $full_name = $_POST['full_name'];
        $mob_no = $_POST['mobile_no'];
        $email_id = $_POST['email'];
        $pwd = $_POST['password'];
        $city = $_POST['city'];
        
        echo "<h3>Test Results</h3>";
        echo "<p>Using function type: <strong>$functionType</strong></p>";
        
        if ($functionType === 'direct') {
            // Test direct database insertion
            $date = date("Y-m-d");
            $time = date("h:i:s a");
            $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);
            
            $conn = new mysqli('localhost', 'root', '', 'tummytreat2');
            
            if ($conn->connect_error) {
                echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
            } else {
                // Insert using direct SQL
                $sql = "INSERT INTO registration (full_name, mob_no, email_id, pwd, city, date, time) 
                        VALUES ('$full_name', '$mob_no', '$email_id', '$hashed_pwd', '$city', '$date', '$time')";
                
                if ($conn->query($sql)) {
                    echo "<p class='success'>✅ Direct SQL insertion successful! ID: " . $conn->insert_id . "</p>";
                } else {
                    echo "<p class='error'>❌ Direct SQL insertion failed: " . $conn->error . "</p>";
                    echo "<p>SQL: $sql</p>";
                }
                
                $conn->close();
            }
        } else if ($functionType === 'prepared') {
            // Test using prepared statement
            $date = date("Y-m-d");
            $time = date("h:i:s a");
            $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);
            
            $conn = new mysqli('localhost', 'root', '', 'tummytreat2');
            
            if ($conn->connect_error) {
                echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
            } else {
                // Insert using prepared statement
                $stmt = $conn->prepare("INSERT INTO registration (full_name, mob_no, email_id, pwd, city, date, time) VALUES (?, ?, ?, ?, ?, ?, ?)");
                
                if (!$stmt) {
                    echo "<p class='error'>❌ Prepare failed: " . $conn->error . "</p>";
                } else {
                    $stmt->bind_param("sssssss", $full_name, $mob_no, $email_id, $hashed_pwd, $city, $date, $time);
                    
                    if ($stmt->execute()) {
                        echo "<p class='success'>✅ Prepared statement execution successful! ID: " . $conn->insert_id . "</p>";
                    } else {
                        echo "<p class='error'>❌ Prepared statement execution failed: " . $stmt->error . "</p>";
                    }
                    
                    $stmt->close();
                }
                
                $conn->close();
            }
        } else if ($functionType === 'functions_php') {
            // Test using functions.php
            require_once('functions.php');
            
            $data = [
                'full_name' => $full_name,
                'mob_no' => $mob_no,
                'email_id' => $email_id,
                'pwd' => $pwd,
                'city' => $city
            ];
            
            $result = registerUser($data);
            
            if ($result) {
                echo "<p class='success'>✅ Registration using functions.php successful!</p>";
            } else {
                echo "<p class='error'>❌ Registration using functions.php failed</p>";
            }
        } else if ($functionType === 'lib_functions') {
            // Test using lib/functions.php
            require_once('lib/functions.php');
            
            $db = new db_functions();
            $hashed_pwd = password_hash($pwd, PASSWORD_DEFAULT);
            
            $result = $db->save_registration($full_name, $mob_no, $email_id, $hashed_pwd, $city);
            
            if ($result) {
                echo "<p class='success'>✅ Registration using lib/functions.php successful!</p>";
            } else {
                echo "<p class='error'>❌ Registration using lib/functions.php failed</p>";
            }
        }
    } catch (Exception $e) {
        echo "<p class='error'>❌ Exception: " . $e->getMessage() . "</p>";
    }
}

// Display test form
echo "<form method='post' action=''>";
echo "<h3>Test Registration Function</h3>";

echo "<div class='form-group'>
        <label for='function_type'>Function Type:</label>
        <select name='function_type' id='function_type' class='form-control' required>
            <option value='direct'>Direct SQL Insertion</option>
            <option value='prepared'>Prepared Statement</option>
            <option value='functions_php'>functions.php (registerUser)</option>
            <option value='lib_functions'>lib/functions.php (save_registration)</option>
        </select>
      </div>";

echo "<div class='form-group'>
        <label for='full_name'>Full Name:</label>
        <input type='text' name='full_name' id='full_name' class='form-control' value='Test User' required>
      </div>";

echo "<div class='form-group'>
        <label for='mobile_no'>Mobile Number:</label>
        <input type='text' name='mobile_no' id='mobile_no' class='form-control' value='" . rand(1000000000, 9999999999) . "' required>
      </div>";

echo "<div class='form-group'>
        <label for='email'>Email:</label>
        <input type='email' name='email' id='email' class='form-control' value='test" . rand(100, 999) . "@example.com' required>
      </div>";

echo "<div class='form-group'>
        <label for='password'>Password:</label>
        <input type='text' name='password' id='password' class='form-control' value='password123' required>
      </div>";

echo "<div class='form-group'>
        <label for='city'>City:</label>
        <input type='text' name='city' id='city' class='form-control' value='Test City' required>
      </div>";

echo "<button type='submit' name='test_registration'>Test Registration</button>";
echo "</form>";

echo "</div>";

// Check code paths for registration
echo "<div class='panel'>";
echo "<h2>Registration Code Analysis</h2>";

function analyzePHPFile($filePath, $functionName = null) {
    if (!file_exists($filePath)) {
        return [
            'status' => 'error',
            'message' => "File not found: $filePath"
        ];
    }
    
    $content = file_get_contents($filePath);
    
    if ($functionName) {
        $pattern = '/function\s+' . preg_quote($functionName) . '\s*\(/';
        if (preg_match($pattern, $content)) {
            return [
                'status' => 'success',
                'message' => "Function '$functionName' found in $filePath"
            ];
        } else {
            return [
                'status' => 'warning',
                'message' => "Function '$functionName' not found in $filePath"
            ];
        }
    }
    
    // Check if file handles POST data
    $hasPostHandling = preg_match('/\$_POST/i', $content);
    $hasRegistrationFormProcessing = preg_match('/if\s*\(\s*\$_SERVER\s*\[\s*[\'"]REQUEST_METHOD[\'"]\s*\]\s*==\s*[\'"]POST[\'"]\s*\)/i', $content);
    
    return [
        'status' => $hasRegistrationFormProcessing ? 'success' : 'warning',
        'message' => $hasPostHandling 
            ? ($hasRegistrationFormProcessing 
                ? "File processes POST data with REQUEST_METHOD check" 
                : "File uses POST data but may lack proper REQUEST_METHOD validation")
            : "File does not appear to process form submissions"
    ];
}

$files = [
    ['path' => 'functions.php', 'function' => 'registerUser'],
    ['path' => 'lib/functions.php', 'function' => 'save_registration'],
    ['path' => 'registration.php']
];

echo "<table>";
echo "<tr><th>File</th><th>Status</th><th>Message</th></tr>";

foreach ($files as $file) {
    $path = $file['path'];
    $function = isset($file['function']) ? $file['function'] : null;
    
    $result = analyzePHPFile($path, $function);
    
    $statusClass = $result['status'] === 'success' ? 'success' : 
                  ($result['status'] === 'error' ? 'error' : 'warning');
    
    echo "<tr>";
    echo "<td>$path</td>";
    echo "<td class='$statusClass'>" . strtoupper($result['status']) . "</td>";
    echo "<td>{$result['message']}</td>";
    echo "</tr>";
}

echo "</table>";

echo "</div>";

// Print instructions
echo "<div class='panel'>";
echo "<h2>Troubleshooting Steps</h2>";

echo "<ol>
        <li>Check that the database 'tummytreat2' exists and is accessible</li>
        <li>Verify that the 'registration' table exists with the correct structure</li>
        <li>Make sure there is code in 'registration.php' to process the form submission</li>
        <li>Ensure all files refer to the correct database name ('tummytreat2')</li>
        <li>Check that form field names match those expected in the processing code</li>
        <li>Enable error reporting and check logs for PHP errors</li>
        <li>Test direct database insertion to isolate where the issue might be</li>
      </ol>";

echo "<p>If the test registration works but the actual form doesn't, the issue is likely in how the form data is being processed in registration.php.</p>";

echo "</div>";

// Navigation links
echo "<p><a href='db_fix_instructions.html'>Back to Database Fix Instructions</a></p>";

echo "</body></html>";
?> 