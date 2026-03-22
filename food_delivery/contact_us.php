<?php
    // Include function file
    require_once('lib/functions.php');

    // Create object of class to access functions of class
    $db = new db_functions();

    $flag = 0;  // Initialize flag to 0 to handle errors and success messages

    // Check if form is submitted
    if (isset($_POST['full_name'])) {
        $var_full_name = $_POST['full_name'];
        $var_mobile_no = $_POST['mobile_no'];
        $var_address = $_POST['address'];
        $var_message = $_POST['msg'];  // Fixed to match input name

        // Call function of database class
        if ($db->save_contact_us($var_full_name, $var_mobile_no, $var_address, $var_message)) {
            $flag = 1;
        } else {
            $flag = 2;
        }
    }
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <title>Contact Us - Food Delivery</title>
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
            background-color: var(--light-gray);
            color: var(--text-color);
            line-height: 1.6;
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
            align-items: flex-start;
            min-height: calc(100vh - 180px);
        }

        /* Contact Container */
        .contact-container {
            display: flex;
            justify-content: space-between;
            width: 100%;
            max-width: 1200px;
            gap: 2rem;
        }

        /* Form Container */
        .form_container {
            flex: 1;
            background: var(--white);
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .form_container:hover {
            box-shadow: var(--shadow-lg);
        }

        .form_container h3 {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .form_container h3::after {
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

        .form_input_txt {
            width: 100%;
            padding: 1rem;
            margin: 1rem 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light-gray);
        }

        .form_input_txt:focus {
            border-color: var(--primary-color);
            background: var(--white);
            outline: none;
            box-shadow: 0 0 0 3px rgba(169, 104, 210, 0.2);
        }

        .form_button1 {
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
        }

        .form_button1:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .form_button {
            width: 100%;
            padding: 1rem;
            margin-top: 1rem;
            background: var(--secondary-color);
            border: none;
            color: var(--white);
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .form_button:hover {
            background: #e68a00;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Map Container */
        .map-container {
            flex: 1;
            background: var(--white);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .map-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .map-container iframe {
            width: 100%;
            height: 400px;
            border: none;
            border-radius: 8px;
        }

        .visit-info {
            margin-top: 2rem;
        }

        .visit-info h3 {
            font-size: 1.5rem;
            color: var(--primary-dark);
            margin-bottom: 1rem;
        }

        .visit-info p {
            color: var(--dark-gray);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .visit-info i {
            color: var(--primary-color);
            font-size: 1.2rem;
        }

        /* Contact Info */
        .contact-info {
            margin-top: 2rem;
            padding: 1.5rem;
            background: var(--primary-light);
            border-radius: 8px;
        }

        .contact-info p {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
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

        /* Footer */
        footer {
            width: 100%;
            background: linear-gradient(135deg, #2d3436, #000000);
            color: var(--white);
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.5rem;
        }

        .footer-section h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--secondary-color);
        }

        .footer-section p {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            opacity: 0.8;
        }

        .footer-section i {
            font-size: 1.2rem;
            color: var(--secondary-color);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: var(--white);
            font-size: 1.2rem;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
        }

        .footer-link {
            display: block;
            color: var(--white);
            text-decoration: none;
            margin-bottom: 0.8rem;
            opacity: 0.8;
            transition: var(--transition);
        }

        .footer-link:hover {
            opacity: 1;
            color: var(--secondary-color);
            padding-left: 5px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .contact-container {
                flex-direction: column;
            }
            
            .form_container, .map-container {
                width: 100%;
            }
        }

        @media (max-width: 768px) {
            .nav-bar {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .form_container, .map-container {
                padding: 2rem;
            }
            
            .form_container h3 {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .form_container, .map-container {
                padding: 1.5rem;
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
            <a href="contact_us.php" class="active">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <?php
        if ($flag == 1) {
            echo '<div class="notification success_msg1 animate__animated animate__fadeInDown">Your message was sent successfully!</div>';
        } else if ($flag == 2) {
            echo '<div class="notification failed_msg2 animate__animated animate__fadeInDown">There was an error, please try again.</div>';
        }
    ?>

    <!-- Main Content -->
    <div class="main-content">
        <div class="contact-container animate__animated animate__fadeIn">
            <!-- Contact Us Form Section -->
            <div class="form_container">
                <h3>Get In Touch</h3>
                <form action="contact_us.php" method="POST">
                    <input type="text" name="full_name" id="full_name" class="form_input_txt" placeholder="Your Full Name" required>
                    <input type="tel" name="mobile_no" id="mobile_no" class="form_input_txt" placeholder="Mobile Number" required>
                    <input type="text" name="address" id="address" class="form_input_txt" placeholder="Your Address" required>
                    <textarea name="msg" id="msg" class="form_input_txt" placeholder="Your Message" rows="4"></textarea>
                    <input type="submit" name="submit_btn" value="Send Message" class="form_button1">
                    <input type="button" name="help_btn" value="Need Help?" class="form_button" onclick="redirectToHelpPage()">
                </form>
                
                <div class="contact-info">
                    <p><i class='bx bx-envelope'></i> Email: <a href="mailto:info@tastybites.com">info@tastybites.com</a></p>
                    <p><i class='bx bx-phone'></i> Phone: <a href="tel:+5551234567">(555) 123-4567</a></p>
                </div>
            </div>

            <!-- Map and Visit Info Section -->
            <div class="map-container">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215373510687!2d-73.9878449241646!3d40.74844097138992!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ0JzU0LjQiTiA3M8KwNTknMDkuNyJX!5e0!3m2!1sen!2sus!4v1623252345678!5m2!1sen!2sus" 
                        allowfullscreen="" loading="lazy"></iframe>
                
                <div class="visit-info">
                    <h3>Visit Us</h3>
                    <p><i class='bx bx-map'></i> 123 Food Street, Foodville</p>
                    <p><i class='bx bx-time'></i> Mon-Fri: 9am - 10pm</p>
                    <p><i class='bx bx-time'></i> Sat-Sun: 10am - 11pm</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class='bx bx-map'></i> 123 Food Street, Foodville</p>
                <p><i class='bx bx-phone'></i> (555) 123-4567</p>
                <p><i class='bx bx-envelope'></i> info@tastybites.com</p>
            </div>
            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Monday - Friday: 9am - 10pm</p>
                <p>Saturday - Sunday: 10am - 11pm</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/login.php/" aria-label="Facebook"><i class='bx bxl-facebook'></i></a>
                    <a href="https://x.com/i/flow/login" aria-label="Twitter"><i class='bx bxl-twitter'></i></a>
                    <a href="https://web.instagram.com/" aria-label="Instagram"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#" class="footer-link">Privacy Policy</a>
                <a href="#" class="footer-link">Terms of Service</a>
                <a href="#" class="footer-link">Careers</a>
                <a href="#" class="footer-link">FAQ</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Tasty Bites. All rights reserved.</p>
        </div>
    </footer>

    <script>
        function redirectToHelpPage() {
            window.location.href = "help.php";
        }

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