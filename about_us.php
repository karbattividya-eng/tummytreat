<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <title>About Us - Tasty Bites</title>
    <style>
        :root {
            --primary-color: rgb(169, 104, 210);
            --primary-dark: rgb(113, 5, 180);
            --primary-light: rgba(169, 104, 210, 0.1);
            --secondary-color: #ff9800;
            --text-color: #2d3436;
            --text-light: #636e72;
            --light-gray: #f5f6fa;
            --white: #ffffff;
            --black: #000000;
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
            color: var(--text-color);
            background-color: var(--white);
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
            position: relative;
        }

        .nav-bar a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-bar a.active {
            background-color: var(--white);
            color: var(--primary-dark);
        }

        /* About Header */
        .about-header {
            margin-top: 80px;
            padding: 6rem 5%;
            text-align: center;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;
            color: var(--white);
        }

        .about-header h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1s ease;
        }

        .about-header p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            animation: fadeInUp 1s ease;
        }

        /* Team Section */
        .team-section {
            padding: 5rem 5%;
            background-color: var(--white);
        }

        .team-section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
        }

        .team-section h2::after {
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

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .team-member {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            text-align: center;
            padding: 2rem;
        }

        .team-member:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .team-member-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--primary-light);
            margin: 0 auto 1.5rem;
            display: block;
            transition: var(--transition);
        }

        .team-member:hover .team-member-img {
            border-color: var(--primary-color);
        }

        .team-member h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        .role {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 1rem;
            display: block;
        }

        .team-member p {
            color: var(--text-light);
            margin-bottom: 1.5rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 50%;
            color: var(--primary-color);
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--primary-color);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* Services Section */
        .services {
            padding: 5rem 5%;
            background-color: var(--light-gray);
        }

        .services h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
        }

        .services h2::after {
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

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .service-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2.5rem 2rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            text-align: center;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .service-card i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            transition: var(--transition);
        }

        .service-card:hover i {
            transform: scale(1.1);
            color: var(--secondary-color);
        }

        .service-card h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
            color: var(--primary-dark);
        }

        .service-card p {
            color: var(--text-light);
        }

        /* Stats Section */
        .stats {
            padding: 5rem 5%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--white);
            text-align: center;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .stat-item {
            padding: 2rem;
        }

        .stat-item h3 {
            font-size: 3rem;
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Footer */
        .footer {
            background: linear-gradient(135deg, #2d3436, #000000);
            color: var(--white);
            padding: 5rem 5% 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-section {
            margin-bottom: 2rem;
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

        .footer-social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .footer-social-link {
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

        .footer-social-link:hover {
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

        /* Responsive Styles */
        @media (max-width: 992px) {
            .about-header h1 {
                font-size: 2.8rem;
            }
        }

        @media (max-width: 768px) {
            .nav-bar {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .about-header h1 {
                font-size: 2.2rem;
            }
            
            .about-header p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .about-header {
                padding: 4rem 5%;
            }
            
            .about-header h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header">
        <div class="nav-bar">
            <a href="home.php">Home</a>
            <a href="about_us.php" class="active">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </div>
    </div>

    <!-- About Header -->
    <section class="about-header animate__animated animate__fadeIn">
        <h1>About Online Food Delivery Service</h1>
        <p>Discover the passion and dedication behind our delicious meals</p>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <h2 class="animate__animated animate__fadeIn">Our Culinary Team</h2>
        <div class="team-grid">
            <div class="team-member animate__animated animate__fadeInUp">
                <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Owner" class="team-member-img">
                <h3>John Peterson</h3>
                <span class="role">Owner & Founder</span>
                <p>With 20 years of restaurant experience, John's passion for food led to the creation of Tasty Bites. His vision is to bring gourmet dining to your doorstep.</p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>

            <div class="team-member animate__animated animate__fadeInUp animate__delay-1s">
                <img src="https://randomuser.me/api/portraits/women/44.jpg" alt="Head Chef" class="team-member-img">
                <h3>Maria Rodriguez</h3>
                <span class="role">Head Chef</span>
                <p>Award-winning chef with expertise in international cuisine. Maria brings creativity and perfection to every dish we serve at Tasty Bites.</p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>

            <div class="team-member animate__animated animate__fadeInUp animate__delay-2s">
                <img src="https://randomuser.me/api/portraits/men/75.jpg" alt="Manager" class="team-member-img">
                <h3>David Wilson</h3>
                <span class="role">Restaurant Manager</span>
                <p>Ensuring smooth operations and exceptional customer service. David's leadership keeps our team focused on delivering the best dining experience.</p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services">
        <h2 class="animate__animated animate__fadeIn">Our Services</h2>
        <div class="services-grid">
            <div class="service-card animate__animated animate__fadeInLeft">
                <i class="fas fa-truck-fast"></i>
                <h3>Fast Delivery</h3>
                <p>30-minute delivery guarantee to your doorstep with our premium delivery service.</p>
            </div>

            <div class="service-card animate__animated animate__fadeInLeft animate__delay-1s">
                <i class="fas fa-utensils"></i>
                <h3>Dine-In</h3>
                <p>Comfortable atmosphere with premium service for an unforgettable dining experience.</p>
            </div>

            <div class="service-card animate__animated animate__fadeInLeft animate__delay-2s">
                <i class="fas fa-calendar-check"></i>
                <h3>Event Catering</h3>
                <p>Professional catering for all occasions from corporate events to weddings.</p>
            </div>

            <div class="service-card animate__animated animate__fadeInLeft animate__delay-3s">
                <i class="fas fa-gift"></i>
                <h3>Special Events</h3>
                <p>Customized menus and decorations for birthday parties and celebrations.</p>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats animate__animated animate__fadeIn">
        <div class="stats-grid">
            <div class="stat-item">
                <h3>5000+</h3>
                <p>Happy Customers</p>
            </div>
            <div class="stat-item">
                <h3>15+</h3>
                <p>Years Experience</p>
            </div>
            <div class="stat-item">
                <h3>100+</h3>
                <p>Menu Items</p>
            </div>
            <div class="stat-item">
                <h3>30 min</h3>
                <p>Avg. Delivery Time</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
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
                <div class="footer-social-links">
                    <a href="https://www.facebook.com/login.php/" class="footer-social-link"><i class='bx bxl-facebook'></i></a>
                    <a href="https://x.com/i/flow/login" class="footer-social-link"><i class='bx bxl-twitter'></i></a>
                    <a href="https://web.instagram.com/" class="footer-social-link"><i class='bx bxl-instagram'></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="privacy_policy.php" class="footer-link">Privacy Policy</a>
                <a href="terms_of_service.php" class="footer-link">Terms of Service</a>
                <a href="faq.php" class="footer-link">FAQ</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 Online Food Delivery Service. All rights reserved.</p>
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