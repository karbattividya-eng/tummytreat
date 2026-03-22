<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Reviews -Online Food Delivery Service</title>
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

        /* Main Content */
        .main-content {
            margin-top: 100px;
            padding: 4rem 5%;
            min-height: calc(100vh - 180px);
        }

        /* Section Title */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
        }

        .section-title::after {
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

        /* Testimonials Grid */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        /* Testimonial Card */
        .testimonial {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .testimonial:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .testimonial::before {
            content: '\201C';
            position: absolute;
            top: 20px;
            left: 20px;
            font-size: 5rem;
            color: var(--primary-light);
            font-family: Georgia, serif;
            line-height: 1;
            z-index: 0;
        }

        .testimonial-content {
            position: relative;
            z-index: 1;
        }

        .testimonial-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--primary-light);
            margin: 0 auto 1.5rem;
            display: block;
            transition: var(--transition);
        }

        .testimonial:hover .testimonial-img {
            border-color: var(--primary-color);
        }

        .testimonial h3 {
            font-size: 1.3rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
            text-align: center;
        }

        .testimonial-role {
            color: var(--secondary-color);
            font-weight: 500;
            text-align: center;
            margin-bottom: 1.5rem;
            display: block;
        }

        .testimonial-text {
            color: var(--text-color);
            font-style: italic;
            position: relative;
            padding-top: 1.5rem;
        }

        .testimonial-text::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 2px;
            background: var(--primary-light);
        }

        .rating {
            color: #ffc107;
            font-size: 1.2rem;
            text-align: center;
            margin-top: 1.5rem;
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
            .section-title {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 768px) {
            .nav-bar {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .main-content {
                margin-top: 120px;
            }
            
            .section-title {
                font-size: 1.8rem;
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
            <a href="blog.php" class="active">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content" role="main">
        <h1 class="section-title animate__animated animate__fadeIn">What Our Customers Say</h1>
        
        <div class="testimonials-grid">
            <!-- Testimonial 1 -->
            <article class="testimonial animate__animated animate__fadeInUp">
                <div class="testimonial-content">
                    <img src="assets/images/feedback1.png" alt="Mrs. Sheetal Jadav" class="testimonial-img" loading="lazy">
                    <h3>Mrs. Sheetal Jadav</h3>
                    <span class="testimonial-role">Regular Customer</span>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">
                        "Customers appreciate the ease of ordering food from home or work,
                        saving them time and effort compared to cooking or going out to eat. 
                        They often mention how quick and easy it is to get their meals delivered straight to their door."
                    </p>
                </div>
            </article>
            
            <!-- Testimonial 2 -->
            <article class="testimonial animate__animated animate__fadeInUp animate__delay-1s">
                <div class="testimonial-content">
                    <img src="assets/images/feedback2.png" alt="Mrs. Kiana Sharma" class="testimonial-img" loading="lazy">
                    <h3>Mrs. Kiana Sharma</h3>
                    <span class="testimonial-role">Food Blogger</span>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">
                        "Many customers value fast and reliable delivery, 
                        with some noting that they are happy when their food arrives on time or earlier than expected, 
                        which enhances their overall experience."
                    </p>
                </div>
            </article>
            
            <!-- Testimonial 3 -->
            <article class="testimonial animate__animated animate__fadeInUp animate__delay-2s">
                <div class="testimonial-content">
                    <img src="assets/images/feedback3.png" alt="Mrs. Shivani Kale" class="testimonial-img" loading="lazy">
                    <h3>Mrs. Shivani Kale</h3>
                    <span class="testimonial-role">Corporate Client</span>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="testimonial-text">
                        "Some customers highlight excellent communication from the delivery service, 
                        such as receiving updates on their order status and having friendly interactions with the delivery drivers, 
                        which improves their satisfaction."
                    </p>
                </div>
            </article>
        </div>
    </main>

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
        // Simple animation trigger
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate__animated');
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = 1;
                    }
                });
            }, { threshold: 0.1 });

            animatedElements.forEach(element => {
                element.style.opacity = 0;
                observer.observe(element);
            });
        });
    </script>
</body>
</html>