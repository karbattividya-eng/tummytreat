<?php
require_once('lib/functions.php'); // Include function file
$db = new db_functions(); // Create object to access database functions

if (isset($_POST['full_name'])) {
    $var_full_name = $_POST['full_name'];
    $var_mobile_no = $_POST['mobile_no'];
    $var_address = $_POST['address'];
    $var_message = $_POST['msg'];

    if ($db->save_contact_us($var_full_name, $var_mobile_no, $var_address, $var_message)) {
        header("Location: contact_us.php?success=1");
        exit();
    } else {
        header("Location: contact_us.php?error=1");
        exit();
    }
    
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Food Delivery</title>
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
        }

        .success_msg1 {
            background-color: #4CAF50;
        }

        .failed_msg2 {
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

        /* Contact Container */
        .contact-container {
            width: 100%;
            max-width: 800px;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .contact-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .contact-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .contact-title {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .contact-title::after {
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

        .form-textarea {
            width: 100%;
            padding: 1rem;
            padding-left: 3rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-gray);
            min-height: 150px;
            resize: vertical;
        }

        .form-textarea:focus {
            border-color: var(--primary-color);
            background: var(--white);
            outline: none;
            box-shadow: 0 0 0 3px rgba(169, 104, 210, 0.2);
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

        .form-button.secondary {
            background: var(--secondary-color);
            margin-top: 1rem;
        }

        .form-button.secondary:hover {
            background: #e68a00;
        }

        .contact-info {
            margin-top: 2rem;
            text-align: center;
        }

        .contact-info p {
            margin: 0.5rem 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .contact-info a {
            color: var(--primary-dark);
            text-decoration: none;
            transition: var(--transition);
        }

        .contact-info a:hover {
            color: var(--primary-color);
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-container {
                padding: 2rem;
            }
            
            .contact-title {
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
            
            .contact-container {
                padding: 1.5rem;
            }
            
            .form-input, .form-textarea {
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
            <a href="contact_us.php" class="active">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <?php
if (isset($_GET['success'])) {
    echo '<div class="notification success_msg1 animate_animated animate_fadeInDown">Your message was sent successfully!</div>';
} elseif (isset($_GET['error'])) {
    echo '<div class="notification failed_msg2 animate_animated animate_fadeInDown">There was an error, please try again.</div>';
}
?>

    <!-- Main Content -->
    <main class="main-content">
        <div class="contact-container animate_animated animate_fadeIn">
            <h1 class="contact-title">Contact Us</h1>
            
            <form action="contact_us.php" method="POST" class="contact-form">
                <div class="form-group">
                    <i class='bx bx-user input-icon'></i>
                    <input type="text" name="full_name" id="full_name" 
                           class="form-input" placeholder="Your Full Name" required
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <i class='bx bx-phone input-icon'></i>
                    <input type="tel" name="mobile_no" id="mobile_no" 
                           class="form-input" placeholder="Mobile Number" required
                           pattern="[0-9]{10}" title="Please enter a 10-digit mobile number"
                           value="<?php echo isset($_POST['mobile_no']) ? htmlspecialchars($_POST['mobile_no']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <i class='bx bx-home input-icon'></i>
                    <input type="text" name="address" id="address" 
                           class="form-input" placeholder="Your Address" required
                           value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <i class='bx bx-message-rounded-dots input-icon'></i>
                    <textarea name="msg" id="msg" 
                              class="form-textarea" placeholder="Your Message" required><?php 
                              echo isset($_POST['msg']) ? htmlspecialchars($_POST['msg']) : ''; ?></textarea>
                </div>
                
                <button type="submit" name="submit_btn" class="form-button">
                    <i class='bx bx-send'></i> Send Message
                </button>
                
                <button type="button" class="form-button secondary" onclick="window.location.href='help.php'">
                    <i class='bx bx-help-circle'></i> Need Help?
                </button>
            </form>
            
            <div class="contact-info">
                <p><i class='bx bx-envelope'></i> <a href="mailto:tummytreat9@gmail.com">tummytreat9@gmail.com</a></p>
                <p><i class='bx bx-phone'></i> <a href="tel:+9307850301">9307850301</a></p>
                <p><i class='bx bx-map'></i> 123 Food Street, Foodville</p>
            </div>
        </div>
    </main>

    <script>
        // Hide notification after 5 seconds
        setTimeout(function() {
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                notification.style.display = 'none';
            });
        }, 5000);

        // Auto-format mobile number
        document.getElementById('mobile_no').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    </script>
</body>
</html>