<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include functions.php with proper path
require_once 'lib/functions.php';

echo "<h2>Testing Contact Message Functions</h2>";

try {
    // Create database connection and instantiate db_functions
    $db = new db_functions();
    echo "<p style='color:green'>✅ Successfully connected to database</p>";
    
    // Test getting messages
    $messages = $db->get_contact_messages();
    echo "<p>Total messages: " . count($messages) . "</p>";
    
    // Test getting unread count
    $unread = $db->get_unread_message_count();
    echo "<p>Unread messages: " . $unread . "</p>";
    
    // Display messages table
    echo "<h3>Message List</h3>";
    
    if (count($messages) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Name</th><th>Phone</th><th>Message</th><th>Date</th><th>Time</th><th>Read Status</th></tr>";
        
        foreach ($messages as $message) {
            echo "<tr>";
            echo "<td>" . $message['id'] . "</td>";
            echo "<td>" . htmlspecialchars($message['full_name']) . "</td>";
            echo "<td>" . htmlspecialchars($message['mobile_no']) . "</td>";
            echo "<td>" . htmlspecialchars(substr($message['msg'], 0, 50)) . "...</td>";
            echo "<td>" . $message['date'] . "</td>";
            echo "<td>" . $message['time'] . "</td>";
            echo "<td>" . ($message['is_read'] ? 'Read' : 'Unread') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "<p>No messages found in the database.</p>";
    }
    
    echo "<p>If you can see messages above, the functions are working correctly.</p>";
    echo "<p>You can now try the <a href='admin_messages.php'>admin messages page</a>.</p>";
    
} catch (Exception $e) {
    echo "<p style='color:red'>❌ Error: " . $e->getMessage() . "</p>";
}
?> 