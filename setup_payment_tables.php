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

echo "<h2>Setting up payment tables...</h2>";

// Add payment_id and payment_status columns to orders table if they don't exist
$alterOrdersQuery = "
ALTER TABLE orders 
ADD COLUMN payment_id VARCHAR(100) NULL AFTER payment_method,
ADD COLUMN payment_status VARCHAR(50) DEFAULT 'Pending' AFTER payment_id
";

if (mysqli_query($conn, $alterOrdersQuery)) {
    echo "<p>Successfully added payment columns to orders table.</p>";
} else {
    echo "<p>Error adding payment columns to orders table: " . mysqli_error($conn) . "</p>";
}

// Create payment_logs table
$createPaymentLogsTable = "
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

if (mysqli_query($conn, $createPaymentLogsTable)) {
    echo "<p>Successfully created payment_logs table.</p>";
} else {
    echo "<p>Error creating payment_logs table: " . mysqli_error($conn) . "</p>";
}

// Create razorpay_webhook_events table
$createWebhookTable = "
CREATE TABLE IF NOT EXISTS razorpay_webhook_events (
  id int(11) NOT NULL AUTO_INCREMENT,
  event_id varchar(100) NOT NULL,
  event_type varchar(100) NOT NULL,
  payment_id varchar(100) NULL,
  order_id int(11) NULL,
  status varchar(50) NOT NULL,
  event_data text NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY event_id (event_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
";

if (mysqli_query($conn, $createWebhookTable)) {
    echo "<p>Successfully created razorpay_webhook_events table.</p>";
} else {
    echo "<p>Error creating razorpay_webhook_events table: " . mysqli_error($conn) . "</p>";
}

echo "<h3>Payment tables setup complete!</h3>";
echo "<p><a href='index.php'>Back to homepage</a></p>";

// Close database connection
mysqli_close($conn);
?> 