<?php
// Database connection details
$server = "localhost";
$username = "root";
$password = "";
$dbname = "tummytreat2";

// Razorpay API credentials
$razorpayKeyId = 'rzp_test_TpvzlvEgINGWPh';
$razorpayKeySecret = 'uq0NuRxmQNZCr2k7KfW12tSR';

// Set webhook secret (this should be the same as configured in Razorpay dashboard)
$webhookSecret = 'TummyTreatWebhookSecret123';

// Get the webhook payload
$webhookBody = file_get_contents('php://input');
$webhookSignature = isset($_SERVER['HTTP_X_RAZORPAY_SIGNATURE']) ? $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] : '';

// Create database connection
$conn = mysqli_connect($server, $username, $password, $dbname);

// Check connection
if (!$conn) {
    http_response_code(500);
    die("Connection failed: " . mysqli_connect_error());
}

// Verify webhook signature
function verifySignature($webhookBody, $webhookSignature, $webhookSecret) {
    $expectedSignature = hash_hmac('sha256', $webhookBody, $webhookSecret);
    return hash_equals($expectedSignature, $webhookSignature);
}

// Log webhook event
function logWebhookEvent($conn, $event) {
    $eventId = mysqli_real_escape_string($conn, $event['id']);
    $eventType = mysqli_real_escape_string($conn, $event['event']);
    $paymentId = isset($event['payload']['payment']['entity']['id']) ? mysqli_real_escape_string($conn, $event['payload']['payment']['entity']['id']) : null;
    $eventData = mysqli_real_escape_string($conn, json_encode($event));
    
    // Log webhook event
    $sql = "INSERT INTO razorpay_webhook_events (event_id, event_type, payment_id, status, event_data) 
            VALUES (?, ?, ?, 'Received', ?)
            ON DUPLICATE KEY UPDATE status = 'Received', event_data = ?";
    
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $eventId, $eventType, $paymentId, $eventData, $eventData);
    $result = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Update order status based on payment
function updateOrderStatus($conn, $paymentId, $status) {
    // Find order by payment ID
    $sql = "SELECT id FROM orders WHERE payment_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $paymentId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $orderId = $row['id'];
        
        // Update webhook event with order ID
        $sql = "UPDATE razorpay_webhook_events SET order_id = ? WHERE payment_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $orderId, $paymentId);
        mysqli_stmt_execute($stmt);
        
        // Update order status
        $sql = "UPDATE orders SET payment_status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "si", $status, $orderId);
        mysqli_stmt_execute($stmt);
        
        return true;
    }
    
    return false;
}

// Process the webhook
if (!empty($webhookBody) && !empty($webhookSignature)) {
    $event = json_decode($webhookBody, true);
    
    // Verify webhook signature
    if (verifySignature($webhookBody, $webhookSignature, $webhookSecret)) {
        // Log webhook event
        if (logWebhookEvent($conn, $event)) {
            // Process payment events
            if ($event['event'] === 'payment.authorized' || $event['event'] === 'payment.captured') {
                $paymentId = $event['payload']['payment']['entity']['id'];
                $status = $event['event'] === 'payment.captured' ? 'Completed' : 'Authorized';
                
                // Update order status
                if (updateOrderStatus($conn, $paymentId, $status)) {
                    http_response_code(200);
                    echo json_encode(['status' => 'success', 'message' => 'Webhook processed successfully']);
                } else {
                    http_response_code(200); // Still return 200 to Razorpay
                    echo json_encode(['status' => 'warning', 'message' => 'No matching order found for payment']);
                }
            } else if ($event['event'] === 'payment.failed') {
                $paymentId = $event['payload']['payment']['entity']['id'];
                
                // Update order status to failed
                if (updateOrderStatus($conn, $paymentId, 'Failed')) {
                    http_response_code(200);
                    echo json_encode(['status' => 'success', 'message' => 'Failed payment recorded']);
                } else {
                    http_response_code(200); // Still return 200 to Razorpay
                    echo json_encode(['status' => 'warning', 'message' => 'No matching order found for failed payment']);
                }
            } else {
                // Other events just acknowledge
                http_response_code(200);
                echo json_encode(['status' => 'success', 'message' => 'Event logged']);
            }
        } else {
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Failed to log webhook event']);
        }
    } else {
        // Invalid signature
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid webhook signature']);
    }
} else {
    // Missing payload or signature
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Missing webhook payload or signature']);
}

// Close database connection
mysqli_close($conn);
?> 