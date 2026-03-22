<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Special Offers | FoodExpress</title>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #8a2be2;
            --primary-dark: #5c0dac;
            --primary-light: #b57edc;
            --secondary-color: #ff6b6b;
            --accent-color: #ffbe0b;
            --light-gray: #f8f9fa;
            --dark-gray: #343a40;
            --white: #ffffff;
            --black: #000000;
            --transition: all 0.3s ease;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 20px rgba(0,0,0,0.1), 0 6px 6px rgba(0,0,0,0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-gray);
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
            padding: 3rem 5%;
        }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            border-radius: 15px;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            z-index: 2;
            padding: 2rem;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }

        .hero-content p {
            font-size: 1.2rem;
            margin-bottom: 1.5rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
        }
        .section-title
        {
text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: rgb(169, 104, 210);
            position: relative;
        }
        
        /* Offers Section */
        .offers-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 3 large cards per row */
            gap: 30px;
            padding: 30px;
            
        }

        .offer-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
        }

        .offer-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            
        }

        .offer-badge {
            position: absolute;
            top: 15px;
            right: 15px;
          background-color: var(--secondary-color);
            color: var(--white);
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: bold;
            z-index: 1;
               
        }

        .offer-img-container {
            height: 180px;
            overflow: hidden;
        }

        .offer-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .offer-card:hover .offer-img {
            transform: scale(1.1);
        }

        .offer-content {
            padding: 1.5rem;
        }

        .offer-title {
            font-size: 1.3rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .offer-description {
            color: var(--dark-gray);
            margin-bottom: 1rem;
            font-size: 0.95rem;
        }

        .offer-code {
            display: inline-block;
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 0.5rem 1rem;
            border-radius: 5px;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .apply-offer-btn {
            width: 100%;
            padding: 0.8rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .apply-offer-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* How It Works Section */
        .how-it-works {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: var(--shadow-md);
        }

        .how-it-works h2 {
            text-align: center;
            margin-bottom: 2rem;
            color: var(--primary-dark);
        }

        .steps-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .step {
            text-align: center;
            padding: 1rem;
        }

        .step-icon {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .step h3 {
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        /* Newsletter Section */
        .newsletter {
            padding: 4rem 5%;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: var(--white);
            text-align: center;
            border-radius: 15px;
            margin-bottom: 3rem;
        }

        .newsletter-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .newsletter h2 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .newsletter p {
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .newsletter-form {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .newsletter-form input {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-form button {
            padding: 1rem 2rem;
            background: var(--secondary-color);
            color: var(--white);
            border: none;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 600;
            transition: var(--transition);
        }

        .newsletter-form button:hover {
            background: #e64a19;
            transform: translateY(-2px);
        }

        /* Footer */
        footer {
            background: var(--dark-gray);
            color: var(--white);
            padding: 4rem 5% 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-section h3 {
            margin-bottom: 1rem;
            font-size: 1.2rem;
            color: var(--white);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            color: var(--white);
            font-size: 1.5rem;
            transition: var(--transition);
        }

        .social-links a:hover {
            color: var(--accent-color);
            transform: translateY(-3px);
        }

        .footer-section a {
            display: block;
            color: var(--white);
            text-decoration: none;
            margin-bottom: 0.5rem;
            transition: var(--transition);
            opacity: 0.8;
        }

        .footer-section a:hover {
            color: var(--accent-color);
            opacity: 1;
            transform: translateX(5px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
        }
        

        /* Responsive Design */
        @media (max-width: 992px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .nav-bar {
                gap: 0.5rem;
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .hero-content p {
                font-size: 1rem;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
            
            .newsletter-form button {
                width: 100%;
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
            
            .hero-banner {
                height: 250px;
            }
            
            .hero-content h1 {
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
            <a href="blog.php">Blog</a>
            <a href="offers.php" class="active">Offers</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Hero Banner -->
        <section class="hero-banner animate__animated animate__fadeIn">
            <div class="hero-content">
                <h1>Exclusive Offers Just For You</h1>
                <p>Save big on your favorite meals with our limited-time deals</p>
            </div>
        </section>

        <!-- Current Offers -->
        <section class="current-offers">
            <h2 class="section-title">Current Offers</h2>
            <div class="offers-container">
                <!-- Offer 1 -->
                <div class="offer-card animate__animated animate__fadeInUp">
                    <div class="offer-badge">Limited Time</div>
                    <div class="offer-img-container">
                        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Family Meal Offer" class="offer-img">
                    </div>
                    <div class="offer-content">
                        <h3 class="offer-title">Family Feast Deal</h3>
                        <p class="offer-description">Get 25% off on all family-sized meals. Perfect for gatherings!</p>
                        <div class="offer-code">Code: FAMILY25</div>
                        <button class="apply-offer-btn">Apply Offer</button>
                    </div>
                </div>

                <!-- Offer 2 -->
                <div class="offer-card animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="offer-badge">New</div>
                    <div class="offer-img-container">
                        <img src="https://images.unsplash.com/photo-1559847844-5315695dadae?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="First Order Offer" class="offer-img">
                    </div>
                    <div class="offer-content">
                        <h3 class="offer-title">First Order Special</h3>
                        <p class="offer-description">Get 30% off on your first order with us. Welcome to  online Food Delivery Service!</p>
                        <div class="offer-code">Code: WELCOME30</div>
                        <button class="apply-offer-btn">Apply Offer</button>
                    </div>
                </div>

                <!-- Offer 3 -->
                <div class="offer-card animate__animated animate__fadeInUp animate__delay-2s">
                    <div class="offer-badge">Weekend Special</div>
                    <div class="offer-img-container">
                        <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80" alt="Weekend Offer" class="offer-img">
                    </div>
                    <div class="offer-content">
                        <h3 class="offer-title">Weekend Treat</h3>
                        <p class="offer-description">Enjoy 20% off on all orders above ₹500 every weekend!</p>
                        <div class="offer-code">Code: WEEKEND20</div>
                        <button class="apply-offer-btn">Apply Offer</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- How It Works -->
        <section class="how-it-works animate__animated animate__fadeIn">
            <h2>How To Use Our Offers</h2>
            <div class="steps-container">
                <div class="step">
                    <div class="step-icon"><i class='bx bx-search-alt'></i></div>
                    <h3>Find Your Offer</h3>
                    <p>Browse our current promotions and select the one you want to use</p>
                </div>
                <div class="step">
                    <div class="step-icon"><i class='bx bx-cart'></i></div>
                    <h3>Add To Cart</h3>
                    <p>Add your favorite items to the cart and proceed to checkout</p>
                </div>
                <div class="step">
                    <div class="step-icon"><i class='bx bx-discount'></i></div>
                    <h3>Apply Code</h3>
                    <p>Enter the offer code at checkout to enjoy your discount</p>
                </div>
            </div>
        </section>

        <!-- Newsletter -->
        <section class="newsletter animate__animated animate__fadeIn">
            <div class="newsletter-content">
                <h2>Never Miss a Deal!</h2>
                <p>Subscribe to our newsletter and be the first to know about exclusive offers and promotions</p>
                <div class="newsletter-form">
                    <input type="email" placeholder="Enter your email address">
                    <button type="submit">Subscribe</button>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>About Online Food Delivery Service</h3>
                <p>Delivering delicious meals to your doorstep since 2010. We pride ourselves on quality ingredients and fast delivery.</p>
                <div class="social-links">
                    <a href="#"><i class='bx bxl-facebook'></i></a>
                    <a href="#"><i class='bx bxl-instagram'></i></a>
                    <a href="#"><i class='bx bxl-twitter'></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="home.php">Home</a>
                <a href="about_us.php">About Us</a>
                <a href="contact_us.php">Contact Us</a>
                <a href="blog.php">Blog</a>
                <a href="offers.php">Offers</a>
            </div>
            <div class="footer-section">
                <h3>Contact Info</h3>
                <p><i class='bx bx-map'></i> 123 Food Street, City</p>
                <p><i class='bx bx-phone'></i> +1 234 567 890</p>
                <p><i class='bx bx-envelope'></i> info@foodexpress.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2023 FoodExpress. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        // Initialize animations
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

            // Apply offer button functionality
            document.querySelectorAll('.apply-offer-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const offerCard = this.closest('.offer-card');
                    const offerCode = offerCard.querySelector('.offer-code').textContent;
                    
                    // Store the offer code in localStorage
                    localStorage.setItem('selectedOffer', offerCode);
                    
                    // Show confirmation and redirect to cart
                    alert(`Offer ${offerCode} has been applied! You'll see the discount at checkout.`);
                    window.location.href = 'cart.php';
                });
            });
        });
    </script>
</body>
</html>