<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'tummytreat2');

// Function to connect to the database
function connectDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    return $conn;
}

// Function to register a new user
function registerUser($data) {
    $full_name = isset($data['full_name']) ? $data['full_name'] : '';
    $mob_no = isset($data['mob_no']) ? $data['mob_no'] : '';
    $email_id = isset($data['email_id']) ? $data['email_id'] : '';
    $pwd = isset($data['pwd']) ? password_hash($data['pwd'], PASSWORD_DEFAULT) : '';
    $city = isset($data['city']) ? $data['city'] : '';
    
    $conn = connectDB();
    
    $stmt = $conn->prepare("INSERT INTO registration (full_name, mob_no, email_id, pwd, city, date, time) VALUES (?, ?, ?, ?, ?, CURDATE(), CURTIME())");
    $stmt->bind_param("sssss", $full_name, $mob_no, $email_id, $pwd, $city);
    
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $success;
}

// Function to validate user login
function validateLogin($email, $password) {
    $conn = connectDB();
    
    $stmt = $conn->prepare("SELECT id, email_id, pwd FROM registration WHERE email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['pwd'])) {
            return $user;
        }
    }
    
    $stmt->close();
    $conn->close();
    
    return false;
}

// Function to get user details by ID
function getUserById($id) {
    $conn = connectDB();
    
    $stmt = $conn->prepare("SELECT * FROM registration WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $user = $result->fetch_assoc();
    
    $stmt->close();
    $conn->close();
    
    return $user;
}

// Function to update user details
function updateUser($id, $data) {
    $conn = connectDB();
    
    $sql = "UPDATE registration SET ";
    $params = array();
    $types = "";
    
    foreach ($data as $key => $value) {
        if ($key !== 'id') {
            $sql .= "$key = ?, ";
            $params[] = $value;
            $types .= "s";
        }
    }
    
    $sql = rtrim($sql, ", ");
    $sql .= " WHERE id = ?";
    $types .= "i";
    $params[] = $id;
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    
    $success = $stmt->execute();
    
    $stmt->close();
    $conn->close();
    
    return $success;
}

// Function to sanitize input data
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Function to validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Function to check if email exists
function emailExists($email) {
    $conn = connectDB();
    
    $stmt = $conn->prepare("SELECT id FROM registration WHERE email_id = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $exists = $result->num_rows > 0;
    
    $stmt->close();
    $conn->close();
    
    return $exists;
}

// Function to create admin account
function createAdmin($username, $email, $password) {
    try {
        $conn = connectDB();
        
        // First, delete any existing admin account with this email (for testing purposes)
        $delete_stmt = $conn->prepare("DELETE FROM admin WHERE email = ?");
        $delete_stmt->bind_param("s", $email);
        $delete_stmt->execute();
        $delete_stmt->close();
        
        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Verify that the hash was created successfully
        if ($hashed_password === false) {
            throw new Exception("Password hashing failed");
        }
        
        // Insert the new admin
        $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("sss", $username, $email, $hashed_password);
        $success = $stmt->execute();
        
        if (!$success) {
            throw new Exception("Execute failed: " . $stmt->error);
        }
        
        $stmt->close();
        $conn->close();
        
        return true;
    } catch (Exception $e) {
        error_log("Error in createAdmin: " . $e->getMessage());
        return false;
    }
}

// Function to validate admin login
function validateAdminLogin($email, $password) {
    try {
        $conn = connectDB();
        
        $stmt = $conn->prepare("SELECT id, email, password FROM admin WHERE email = ?");
        if ($stmt === false) {
            throw new Exception("Prepare failed: " . $conn->error);
        }
        
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $admin = $result->fetch_assoc();
            if (password_verify($password, $admin['password'])) {
                return $admin;
            }
        }
        
        $stmt->close();
        $conn->close();
        
        return false;
    } catch (Exception $e) {
        error_log("Error in validateAdminLogin: " . $e->getMessage());
        return false;
    }
}
?>
