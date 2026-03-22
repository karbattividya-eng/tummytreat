<?php
require_once('lib/functions.php');
$db = new db_functions();
$success_message = '';
$error_message = '';

// Process form submission
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_btn'])) {
    $mob_no = trim($_POST['mob_no']);
    $new_pwd = trim($_POST['new_pwd']);
    $confirm_pwd = trim($_POST['confirm_pwd']);
    
    // Validate inputs
    if(empty($mob_no) || empty($new_pwd) || empty($confirm_pwd)) {
        $error_message = "All fields are required!";
    } elseif(!preg_match('/^[0-9]{10}$/', $mob_no)) {
        $error_message = "Mobile number must be exactly 10 digits!";
    } elseif(strlen($new_pwd) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } elseif($new_pwd !== $confirm_pwd) {
        $error_message = "Passwords do not match!";
    } else {
        // Check if mobile number exists
        if($passwordReset->checkMobileNumber($mob_no)) {
            // Update password
            if($passwordReset->updatePassword($mob_no, $new_pwd)) {
                $success_message = "Password updated successfully! Redirecting to login page...";
                
                // Redirect after 5 seconds
                header("refresh:5;url=login.php");
            } else {
                $error_message = "Failed to update password. Please try again.";
            }
        } else {
            $error_message = "Mobile number not found in our system!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Food Delivery</title>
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

        /* Main Content */
        .main-content {
            margin-top: 100px;
            padding: 3rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 180px);
        }

        /* Login Container */
        .login-container {
            width: 100%;
            max-width: 450px;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .login-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .login-title {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .login-title::after {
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
            padding-left: 3rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-gray);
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
            display: block;
            margin: 0.5rem 0;
        }

        .form-link:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--dark-gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        /* Success Message */
        .success-message {
            text-align: center;
            padding: 2rem;
            color: var(--primary-dark);
        }

        .success-icon {
            font-size: 4rem;
            color: #4CAF50;
            margin-bottom: 1rem;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-30px);
            }
            60% {
                transform: translateY(-15px);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .login-container {
                padding: 2rem;
            }
            
            .login-title {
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
            
            .login-container {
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
    <div class="header" role="banner">
        <nav class="nav-bar" role="navigation" aria-label="Main Navigation">
            <a href="home.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="login-container animate_animated animate_fadeIn" id="formContainer">
            <h1 class="login-title">Reset Your Password</h1>
            
            <form id="resetForm" action="#" method="POST" class="login-form">
                <div class="form-group">
                    <i class='bx bx-phone input-icon'></i>
                    <input type="tel" name="mob_no" id="mob_no" 
                           class="form-input" placeholder="Mobile Number" required
                           pattern="[0-9]{10}" title="Please enter a 10-digit mobile number">
                </div>
                
                <div class="form-group">
                    <i class='bx bx-lock-alt input-icon'></i>
                    <input type="password" name="new_pwd" id="new_pwd" 
                           class="form-input" placeholder="New Password" required
                           minlength="6">
                    <i class='bx bx-hide password-toggle' id="toggleNewPassword"></i>
                </div>
                
                <div class="form-group">
                    <i class='bx bx-lock-alt input-icon'></i>
                    <input type="password" name="confirm_pwd" id="confirm_pwd" 
                           class="form-input" placeholder="Confirm New Password" required
                           minlength="6">
                    <i class='bx bx-hide password-toggle' id="toggleConfirmPassword"></i>
                </div>
                
                <button type="submit" name="submit_btn" class="form-button">
                    <i class='bx bx-reset'></i> Reset Password
                </button>
                
                <div class="form-footer">
                    <a href="login.php" class="form-link">Remember your password? Login Here</a>
                </div>
            </form>
        </div>
    </main>

    <script>
        // Password toggle functionality
        const toggleNewPassword = document.querySelector('#toggleNewPassword');
        const newPassword = document.querySelector('#new_pwd');
        const toggleConfirmPassword = document.querySelector('#toggleConfirmPassword');
        const confirmPassword = document.querySelector('#confirm_pwd');
        
        toggleNewPassword.addEventListener('click', function() {
            // Toggle the type attribute
            const type = newPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            newPassword.setAttribute('type', type);
            
            // Toggle the icon
            this.classList.toggle('bx-hide');
            this.classList.toggle('bx-show');
        });

        toggleConfirmPassword.addEventListener('click', function() {
            // Toggle the type attribute
            const type = confirmPassword.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPassword.setAttribute('type', type);
            
            // Toggle the icon
            this.classList.toggle('bx-hide');
            this.classList.toggle('bx-show');
        });

        // Form validation
        document.getElementById('resetForm').addEventListener('submit', function(e) {
            const mobNo = document.getElementById("mob_no").value;
            const newPwd = document.getElementById("new_pwd").value;
            const confirmPwd = document.getElementById("confirm_pwd").value;

            let error = "";

            // Validate mobile number
            if (!/^[0-9]{10}$/.test(mobNo)) {
                error += "• Mobile number must be exactly 10 digits\n";
            }

            // Validate password
            if (newPwd.length < 6) {
                error += "• Password must be at least 6 characters\n";
            }

            // Check if passwords match
            if (newPwd !== confirmPwd) {
                error += "• Passwords do not match\n";
            }

            if (error) {
                e.preventDefault();
                alert("Please fix the following errors:\n\n" + error);
            } else {
                e.preventDefault();
                
                // Show success message
                const formContainer = document.getElementById('formContainer');
                formContainer.innerHTML = `
                    <div class="success-message">
                        <div class="success-icon">
                            <i class='bx bx-check-circle'></i>
                        </div>
                        <h2>Password Reset Successful!</h2>
                        <p>Your password has been updated successfully.</p>
                        <p>You will be redirected to the login page shortly.</p>
                    </div>
                `;
                
                // Redirect to login page after 5 seconds
                setTimeout(() => {
                    window.location.href = "login.php";
                }, 5000);
            }
        });

        // Auto-format mobile number
        document.getElementById('mob_no').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    </script>
</body>
</html>