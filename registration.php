<?php
// Add at the very top before anything else
file_put_contents('debug_log.txt', 'Registration page accessed at: ' . date('Y-m-d H:i:s') . "\n", FILE_APPEND);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    file_put_contents('debug_log.txt', 'POST data received: ' . print_r($_POST, true) . "\n", FILE_APPEND);
}

require_once('functions.php');

// Process registration form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_btn'])) {
    // Validate and sanitize input data
    $full_name = sanitizeInput($_POST['full_name']);
    $mob_no = sanitizeInput($_POST['mob_no']);
    $email_id = sanitizeInput($_POST['email_id']);
    $pwd = sanitizeInput($_POST['pwd']);
    $city = sanitizeInput($_POST['city']);
    
    // Additional validation
    $isValid = true;
    
    // Check if email already exists
    if (emailExists($email_id)) {
        $isValid = false;
        // Redirect with error flag
        header("Location: registration.php?flag=3"); // Email already exists
        exit();
    }
    
    // If all validation passes, register the user
    if ($isValid) {
        $data = [
            'full_name' => $full_name,
            'mob_no' => $mob_no,
            'email_id' => $email_id,
            'pwd' => $pwd, // Will be hashed in the registerUser function
            'city' => $city
        ];
        
        $result = registerUser($data);
        
        if ($result) {
            // Registration successful
            header("Location: registration.php?flag=1");
        } else {
            // Registration failed
            header("Location: registration.php?flag=2");
        }
        exit();
    }
}

// Initialize flag for registration status
$flag = isset($_GET['flag']) ? $_GET['flag'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Food Delivery</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: rgb(169, 104, 210);
            --primary-dark: rgb(113, 5, 180);
            --primary-light: rgba(169, 104, 210, 0.1);
            --secondary-color: #ff9800;
            --white: #ffffff;
            --light-gray: #f5f6fa;
            --dark-gray: #636e72;
            --text-color: #2d3436;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 20px rgba(0,0,0,0.1), 0 6px 6px rgba(0,0,0,0.1);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #e3f2fd);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header Styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 1rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            color: var(--white);
            z-index: 1000;
            box-shadow: var(--shadow-md);
            height: 80px;
        }

        .nav-bar {
            display: flex;
            gap: 1.5rem;
            align-items: center;
        }

        .nav-bar a {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: var(--transition);
        }

        .nav-bar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-bar a.active {
            background-color: var(--white);
            color: var(--primary-dark);
        }

        /* Notification Messages */
        .notification {
            position: fixed;
            top: 100px;
            left: 50%;
            transform: translateX(-50%);
            padding: 1rem 2rem;
            border-radius: 8px;
            color: var(--white);
            font-weight: 500;
            z-index: 999;
            animation: fadeInDown 0.5s ease;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .success_msg {
            background-color: #4CAF50;
        }

        .failed_msg {
            background-color: #F44336;
        }

        /* Main Content */
        .main-content {
            margin-top: 100px;
            padding: 3rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 180px);
        }

        /* Registration Container */
        .registration-container {
            width: 100%;
            max-width: 500px;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .registration-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .registration-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .registration-title {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .registration-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--secondary-color);
            border-radius: 2px;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-input {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-gray);
            padding-left: 3rem;
        }

        .form-input:focus {
            border-color: var(--primary-color);
            background: var(--white);
            outline: none;
            box-shadow: 0 0 0 3px rgba(169, 104, 210, 0.2);
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
        }

        select.form-input {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 3rem;
            background: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%239C27B0%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E') no-repeat right 1rem center;
            background-size: 12px;
        }

        .form-button {
            width: 100%;
            padding: 1rem;
            margin-top: 1.5rem;
            background: var(--primary-color);
            border: none;
            color: var(--white);
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .form-button:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .form-button:active {
            transform: translateY(1px);
        }

        .form-footer {
            margin-top: 2rem;
            text-align: center;
        }

        .form-link {
            color: var(--primary-dark);
            text-decoration: none;
            transition: var(--transition);
            font-weight: 500;
        }

        .form-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Password Strength Indicator */
        .password-strength {
            margin-top: 0.5rem;
            height: 5px;
            background-color: #eee;
            border-radius: 3px;
            overflow: hidden;
        }

        .strength-meter {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .registration-container {
                padding: 2rem;
            }
            
            .registration-title {
                font-size: 1.8rem;
            }
            
            .nav-bar {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .registration-container {
                padding: 1.5rem;
            }
            
            .form-input {
                padding-left: 2.5rem;
            }
            
            .input-icon {
                left: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header">
        <nav class="nav-bar" role="navigation" aria-label="Main Navigation">
            <a href="home.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php" class="active">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <?php
        if ($flag == 1) {
            echo '<div class="notification success_msg animate__animated animate__fadeInDown">
                    <i class="bx bx-check-circle"></i> Registration Successful!
                  </div>';
        } elseif ($flag == 2) {
            echo '<div class="notification failed_msg animate__animated animate__fadeInDown">
                    <i class="bx bx-error-circle"></i> Registration Failed. Please try again.
                  </div>';
        } elseif ($flag == 3) {
            echo '<div class="notification failed_msg animate__animated animate__fadeInDown">
                    <i class="bx bx-error-circle"></i> Email address already exists. Please use a different email.
                  </div>';
        }
    ?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="registration-container animate__animated animate__fadeIn">
            <h1 class="registration-title">Create Your Account</h1>
            
            <form action="registration.php" method="POST" onsubmit="return validateForm()" class="registration-form">
                <div class="form-group">
                    <i class='bx bx-user input-icon'></i>
                    <input type="text" name="full_name" id="full_name" 
                           class="form-input" placeholder="Full Name" required>
                </div>
                
                <div class="form-group">
                    <i class='bx bx-phone input-icon'></i>
                    <input type="tel" name="mob_no" id="mob_no" 
                           class="form-input" placeholder="Mobile Number" required
                           pattern="[0-9]{10}" title="Please enter a 10-digit mobile number">
                </div>
                
                <div class="form-group">
                    <i class='bx bx-envelope input-icon'></i>
                    <input type="email" name="email_id" id="email_id" 
                           class="form-input" placeholder="Email Address" required>
                </div>
                
                <div class="form-group">
                    <i class='bx bx-lock-alt input-icon'></i>
                    <input type="password" name="pwd" id="pwd" 
                           class="form-input" placeholder="Password (8 characters)" required
                           minlength="8" maxlength="8">
                    <div class="password-strength">
                        <div class="strength-meter" id="strengthMeter"></div>
                    </div>
                </div>
                
                <div class="form-group">
                    <i class='bx bx-map input-icon'></i>
                    <select name="city" id="city" class="form-input" required>
                        <option value="">Select Your City</option>
                        <option value="Solapur">Solapur</option>
                        <option value="Pune">Pune</option>
                        <option value="Mumbai">Mumbai</option>
                        <option value="Nagpur">Nagpur</option>
                    </select>
                </div>
                
                <button type="submit" name="submit_btn" class="form-button">
                    <i class='bx bx-user-plus'></i> Create Account
                </button>
                
                <div class="form-footer">
                    <p>Already have an account? <a href="login.php" class="form-link">Login Here</a></p>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Form validation
        function validateForm() {
            const mobNo = document.getElementById("mob_no").value;
            const password = document.getElementById("pwd").value;
            const city = document.getElementById("city").value;

            let error = "";

            // Validate mobile number
            if (!/^[0-9]{10}$/.test(mobNo)) {
                error += "• Mobile number must be exactly 10 digits\n";
            }

            // Validate password
            if (password.length !== 8) {
                error += "• Password must be exactly 8 characters\n";
            }

            // Validate city
            if (city === "") {
                error += "• Please select your city\n";
            }

            if (error) {
                alert("Please fix the following errors:\n\n" + error);
                return false;
            }

            return true;
        }

        // Password strength indicator
        document.getElementById('pwd').addEventListener('input', function() {
            const password = this.value;
            const strengthMeter = document.getElementById('strengthMeter');
            let strength = 0;
            
            // Check for length
            if (password.length > 0) strength += 20;
            if (password.length >= 4) strength += 20;
            
            // Check for complexity
            if (/[A-Z]/.test(password)) strength += 20;
            if (/[0-9]/.test(password)) strength += 20;
            if (/[^A-Za-z0-9]/.test(password)) strength += 20;
            
            // Update strength meter
            strengthMeter.style.width = strength + '%';
            
            // Change color based on strength
            if (strength < 40) {
                strengthMeter.style.backgroundColor = '#ff5252'; // Red
            } else if (strength < 80) {
                strengthMeter.style.backgroundColor = '#ff9800'; // Orange
            } else {
                strengthMeter.style.backgroundColor = '#4caf50'; // Green
            }
        });

        // Hide notification after 5 seconds
        setTimeout(function() {
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                notification.style.display = 'none';
            });
        }, 5000);
    </script>
</body>
</html>