<?php
/**
 * Form Processing Tracer
 * 
 * Include this file at the top of your form processing scripts to trace execution flow
 * and diagnose database operation issues.
 * 
 * Usage: include('form_tracer.php'); at the top of your form processing script
 */

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Create logs directory if it doesn't exist
$log_dir = __DIR__ . '/logs';
if (!is_dir($log_dir)) {
    mkdir($log_dir, 0755, true);
}

// Initialize log file with timestamp
$trace_id = uniqid();
$log_file = $log_dir . '/form_trace_' . date('Y-m-d_H-i-s') . '_' . $trace_id . '.log';

// Helper function to log messages
function trace_log($message, $level = 'INFO') {
    global $log_file;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents(
        $log_file, 
        "[$timestamp][$level] $message" . PHP_EOL, 
        FILE_APPEND
    );
}

// Log script start
trace_log("===== FORM PROCESSING TRACE START =====");
trace_log("Script: " . $_SERVER['SCRIPT_NAME']);

// Log HTTP method
trace_log("HTTP Method: " . $_SERVER['REQUEST_METHOD']);

// Log POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    trace_log("POST Data: " . print_r($_POST, true));
} else {
    trace_log("No POST data received", "WARNING");
}

// Log GET data
if (!empty($_GET)) {
    trace_log("GET Data: " . print_r($_GET, true));
}

// Log session data if available
if (session_status() === PHP_SESSION_ACTIVE) {
    trace_log("Session Data: " . print_r($_SESSION, true));
}

// Override mysqli to trace database operations
class TracingMysqli extends mysqli {
    public function query($query, $resultmode = MYSQLI_STORE_RESULT) {
        trace_log("Executing query: $query");
        $result = parent::query($query, $resultmode);
        
        if (!$result) {
            trace_log("Query failed: " . $this->error, "ERROR");
        } else {
            if ($result instanceof mysqli_result) {
                trace_log("Query success, returned " . $result->num_rows . " rows");
            } else {
                trace_log("Query executed successfully (not a SELECT query)");
            }
        }
        
        return $result;
    }
    
    public function prepare($query) {
        trace_log("Preparing statement: $query");
        $stmt = parent::prepare($query);
        
        if (!$stmt) {
            trace_log("Statement preparation failed: " . $this->error, "ERROR");
        } else {
            trace_log("Statement prepared successfully");
        }
        
        return new TracingMysqliStmt($stmt, $query);
    }
}

class TracingMysqliStmt {
    private $stmt;
    private $query;
    
    public function __construct($stmt, $query) {
        $this->stmt = $stmt;
        $this->query = $query;
    }
    
    public function bind_param() {
        trace_log("Binding parameters to statement: " . $this->query);
        $args = func_get_args();
        $bind_types = $args[0];
        trace_log("Binding " . (strlen($bind_types)) . " parameters with types: $bind_types");
        
        // Create an array with references to function arguments
        $params = array($bind_types);
        for ($i = 1; $i < count($args); $i++) {
            $params[] = &$args[$i];
        }
        
        // Call the original bind_param method with references
        $result = call_user_func_array(array($this->stmt, 'bind_param'), $params);
        
        if (!$result) {
            trace_log("Parameter binding failed", "ERROR");
        } else {
            trace_log("Parameters bound successfully");
        }
        
        return $result;
    }
    
    public function execute() {
        trace_log("Executing prepared statement: " . $this->query);
        $result = $this->stmt->execute();
        
        if (!$result) {
            trace_log("Statement execution failed: " . $this->stmt->error, "ERROR");
        } else {
            trace_log("Statement executed successfully");
        }
        
        return $result;
    }
    
    // Forward all other method calls to the original statement
    public function __call($name, $arguments) {
        return call_user_func_array(array($this->stmt, $name), $arguments);
    }
}

// Hook for database connection
function get_traced_db_connection($hostname, $username, $password, $database) {
    trace_log("Connecting to database: $database on $hostname");
    
    try {
        $conn = new TracingMysqli($hostname, $username, $password, $database);
        
        if ($conn->connect_error) {
            trace_log("Database connection failed: " . $conn->connect_error, "ERROR");
        } else {
            trace_log("Successfully connected to database: $database");
        }
        
        return $conn;
    } catch (Exception $e) {
        trace_log("Exception during database connection: " . $e->getMessage(), "ERROR");
        throw $e;
    }
}

// Add a shutdown function to log script completion
register_shutdown_function(function() {
    trace_log("===== FORM PROCESSING TRACE END =====");
});

trace_log("Form tracer initialized successfully");

// Instructions for usage
/*
To use this tracer in your form processing scripts:

1. Include this file at the top of your script:
   ```php
   include('form_tracer.php');
   ```

2. Replace your database connection code:
   ```php
   // Old code:
   $conn = new mysqli($hostname, $username, $password, $database);
   
   // New code:
   $conn = get_traced_db_connection($hostname, $username, $password, $database);
   ```

3. Check the logs directory for trace logs after form submission
*/
?> 