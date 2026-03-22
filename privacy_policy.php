<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | FoodExpress</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reuse the same CSS from faq.php */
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

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f8fafc, #e3f2fd);
            color: var(--text-color);
            line-height: 1.6;
            min-height: 100vh;
        }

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

        .main-content {
            margin-top: 100px;
            padding: 3rem 5%;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 180px);
        }

        .faq-container {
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

        .faq-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .faq-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .page-title {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .page-title::after {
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

        .faq-section {
            margin-bottom: 2rem;
        }

        .faq-section h2 {
            font-size: 1.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .faq-section p, .faq-section ul {
            font-size: 1rem;
            color: var(--dark-gray);
            line-height: 1.8;
        }

        .faq-section ul {
            list-style: disc;
            padding-left: 1.5rem;
        }

        .footer {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            color: var(--white);
            padding: 5rem 5% 2rem;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.8;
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
            <a href="privacy_policy.php" class="active">Privacy Policy</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="faq-container animate__animated animate__fadeIn">
            <h1 class="page-title">Privacy Policy</h1>
            <section class="faq-section">
                <p>Your privacy is important to us. This Privacy Policy explains how we collect, use, and protect your personal information.</p>
            </section>
            <section class="faq-section">
                <h2>Information We Collect</h2>
                <p>We collect information such as your name, email address, phone number, and payment details when you place an order or register on our platform.</p>
            </section>
            <section class="faq-section">
                <h2>How We Use Your Information</h2>
                <ul>
                    <li>To process your orders and deliver food to your location.</li>
                    <li>To improve our services and provide a better user experience.</li>
                    <li>To communicate with you regarding your orders, promotions, and updates.</li>
                    <li>To comply with legal obligations and ensure the security of our platform.</li>
                </ul>
            </section>
            <section class="faq-section">
                <h2>How We Protect Your Information</h2>
                <p>We implement security measures such as encryption and secure servers to protect your personal data from unauthorized access, alteration, or disclosure.</p>
            </section>
            <section class="faq-section">
                <h2>Third-Party Sharing</h2>
                <p>We do not sell or share your personal information with third parties, except as necessary to process your orders or comply with legal requirements.</p>
            </section>
            <section class="faq-section">
                <h2>Contact Us</h2>
                <p>If you have any questions about our Privacy Policy, please contact us at:</p>
                <p><i class='bx bx-envelope'></i> <a href="mailto:info@tastybites.com">info@tastybites.com</a></p>
                <p><i class='bx bx-phone'></i> 9766558905</p>
            </section>
        </div>
    </main>

    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-bottom">
            <p>&copy; 2025 Online Food Delivery Service. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
