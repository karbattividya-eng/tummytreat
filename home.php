<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="/vite.svg" />
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <title>Food Delivery</title>
    <style>
        /* Admin link styles */
        .admin-link {
            background-color: #8e44ad;
            color: white !important;
            padding: 5px 10px;
            border-radius: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: all 0.3s ease;
        }
        .admin-link:hover {
            background-color: #7d3c98;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .admin-link i {
            font-size: 1.2em;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <header class="header">
        <div class="nav-bar">
            <a href="home.php" class="nav-link">Home</a>
            <a href="about_us.php" class="nav-link">About Us</a>
            <a href="contact_us.php" class="nav-link">Contact Us</a>
            <a href="Blog.php" class="nav-link">Blog</a>
            <a href="registration.php" class="nav-link">Sign Up</a>
            <a href="login.php" class="nav-link">Sign In</a>
            <a href="admin_login.php" class="nav-link admin-link">
                <i class='bx bx-lock-alt'></i> Admin
            </a>
            <a href="cart.php" class="nav-link cart-link">
                <i class='bx bx-cart'></i> Cart
                <span class="cart-count">0</span>
            </a>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero animate__animated animate__fadeIn">
        <div class="hero-content">
            <h1 class="hero-title">Are you hungry?</h1>
            <h2 class="hero-subtitle">Don't wait!!!</h2>
            <h2 class="hero-subtitle">Let's start to order food now!</h2>
            <button class="cta-button pulse" onclick="scrollToCategories()">Order Now</button>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="food-categories" class="categories">
        <h3 class="section-title animate__animated animate__fadeIn">Food Categories</h3>
        <div class="category-grid">
            <a href="breakfast.php" class="category-card animate__animated animate__fadeInUp">
                <div class="category-img-container">
                    <img src="assets/images/breakfast4.png" alt="Breakfast" class="category-img">
                </div>
                <h3>Breakfast</h3>
                <div class="category-overlay"></div>
            </a>
            <a href="lunch.php" class="category-card animate__animated animate__fadeInUp animate__delay-1s">
                <div class="category-img-container">
                    <img src="assets/images/lunch8.png" alt="Lunch" class="category-img">
                </div>
                <h3>Lunch</h3>
                <div class="category-overlay"></div>
            </a>
            <a href="dinner.php" class="category-card animate__animated animate__fadeInUp animate__delay-2s">
                <div class="category-img-container">
                    <img src="assets/images/dinner2.png" alt="Dinner" class="category-img">
                </div>
                <h3>Dinner</h3>
                <div class="category-overlay"></div>
            </a>
        </div>
    </section>

    <!-- Best Sellers Section -->
    <section class="best-sellers">
        <h2 class="section-title animate__animated animate__fadeIn">Best Sellers</h2>
        <div class="dishes-grid">
            <div class="dish-card animate__animated animate__fadeInLeft">
                <div class="dish-img-container">
                    <img src="assets/images/lunch7.png" alt="Vegetarian Wraps" class="dish-img">
                    <div class="dish-badge">Popular</div>
                </div>
                <div class="dish-content">
                    <h3>Vegetarian Wraps</h3>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="price">₹70</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
            <div class="dish-card animate__animated animate__fadeInUp">
                <div class="dish-img-container">
                    <img src="assets/images/dinner7.png" alt="Jira Rice" class="dish-img">
                    <div class="dish-badge">Chef's Choice</div>
                </div>
                <div class="dish-content">
                    <h3>Jira Rice</h3>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="price">₹150</p>
                    <button class="add-to-cart">Add to Cart</button>
                </div>
            </div>
            <div class="dish-card animate__animated animate__fadeInRight">
                <div class="dish-img-container">
                    <img src="assets/images/breakfast9.png" alt="Blueberry Pancake" class="dish-img">
                    <div class="dish-badge">New</div>
                </div>
                <div class="dish-content">
                    <h3>Blueberry Pancake</h3>
                    <div class="rating">⭐⭐⭐⭐⭐</div>
                    <p class="price">₹100</p>
                    <button class="add-to-cart">Add to Cart</button>
					 <button class="add-to-cart-btn" onclick="addToCart(this)">
                </div>
            </div>
        </div>
    </section>

    <!-- Special Offers Section -->
    <section class="special-offers animate__animated animate__fadeIn">
        <div class="offer-banner">
            <div class="offer-content">
                <h2>Special Offer!</h2>
                <p>Get 20% Off on Your First Order</p>
                <div class="offer-timer">
                    <p>Offer ends in: <span id="countdown">23:59:59</span></p>
                </div>
                <a href="order_now.php"><button class="cta-button">Order Now</button></a>
            </div>
        </div>
    </section>

    <!-- Reviews Section -->
    <section class="reviews">
        <h2 class="section-title animate__animated animate__fadeIn">Customer Reviews</h2>
        <div class="reviews-grid">
            <div class="review-card animate__animated animate__fadeInLeft">
                <div class="reviewer-avatar">
                    <i class='bx bxs-user-circle'></i>
                </div>
                <div class="rating">⭐⭐⭐⭐⭐</div>
                <p class="review-text">"Amazing food and quick delivery!"</p>
                <p class="reviewer">- Pawar S.</p>
            </div>
            <div class="review-card animate__animated animate__fadeInUp">
                <div class="reviewer-avatar">
                    <i class='bx bxs-user-circle'></i>
                </div>
                <div class="rating">⭐⭐⭐⭐⭐</div>
                
                <p class="review-text">"Best jira rice in town, hands down!"</p>
                <p class="reviewer">- Jadhav S.</p>
            </div>
            <div class="review-card animate__animated animate__fadeInRight">
                <div class="reviewer-avatar">
                    <i class='bx bxs-user-circle'></i>
                </div>
                <div class="rating">⭐⭐⭐⭐½</div>
                <p class="review-text">"Great variety and fresh ingredients"</p>
                <p class="reviewer">- Nawale V.</p>
            </div>
        </div>
    </section>
	<!-- add-to-cart-->


    <!-- About Us Section -->
    <section class="about-us animate__animated animate__fadeIn">
        <div class="about-content">
            <h2 class="section-title" >About Us</h2>
            <p class="about-text">Our Online Food Delivery Service offers customers the flexibility and freedom to choose from various types of meals or food items. Our goal is to save you the time and stress of preparing a home cooked meal while still having the luxury of enjoying a nice meal in the comfort of your home.</p>
            <div class="stats-container">
                <div class="stat-item">
                    <h3>5000+</h3>
                    <p>Happy Customers</p>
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
        </div>
    </section>

    <!-- Newsletter Section -->
<section class="newsletter">
        <div class="newsletter-content">
            <h2>Subscribe to Our Food Services</h2>
            <p>Get exclusive deals and updates!</p>
            <form id="subscriptionForm" class="newsletter-form">
                <input type="email" id="emailInput" placeholder="Enter your email" required>
                <button type="submit">Subscribe</button>
            </form>
            <div id="message" class="message"></div>
        </div>
    </section>

    <script>
        const form = document.getElementById('subscriptionForm');
        const emailInput = document.getElementById('emailInput');
        const messageDiv = document.getElementById('message');

        const showMessage = (message, isSuccess) => {
            messageDiv.textContent = message;
            messageDiv.className = `message ${isSuccess ? 'success' : 'error'}`;
            messageDiv.style.display = 'block';
            
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 3000);
        };

        const validateEmail = (email) => {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(String(email).toLowerCase());
        };

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = emailInput.value.trim();

            if (!email) {
                showMessage('Please enter an email address', false);
                return;
            }

            if (!validateEmail(email)) {
                showMessage('Please enter a valid email address', false);
                return;
            }

            try {
                const response = await fetch('subscribe.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `email=${encodeURIComponent(email)}`
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Server error');
                }

                if (result.success) {
                    showMessage('Thank you for subscribing!', true);
                    form.reset();
                } else {
                    showMessage(result.message, false);
                }
            } catch (error) {
                showMessage(error.message || 'An error occurred. Please try again later.', false);
            }
        });
    </script>


    <!-- Footer Section -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class='bx bx-map'></i> 125 Solapur,Hatture Vasti</p>
                <p><i class='bx bx-phone'></i>9307850301</p>
                <p><i class='bx bx-envelope'></i> tummytreat9@gmail.com</p>
            </div>
            <div class="footer-section">
                <h3>Opening Hours</h3>
                <p>Monday - Friday: 9am - 10pm</p>
                <p>Saturday - Sunday: 10am - 11pm</p>
                <div class="payment-methods">
                    <i class='bx bxl-visa'></i>
                    <i class='bx bxl-mastercard'></i>
                    <i class='bx bxl-paypal'></i>
                </div>
            </div>
            <div class="footer-section">
                <h3>Follow Us</h3>
                <div class="social-links">
                    <a href="https://www.facebook.com/login.php/" class="social-link"><i class='bx bxl-facebook'></i></a>
                    <a href="https://x.com/i/flow/login" class="social-link"><i class='bx bxl-twitter'></i></a>
                    <a href="https://web.instagram.com/" class="social-link"><i class='bx bxl-instagram'></i></a>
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

    <script type="module" src="/main.js"></script>

    <script>
        // Countdown timer for special offer
        function updateCountdown() {
            const now = new Date();
            const endOfDay = new Date();
            endOfDay.setHours(23, 59, 59, 0);
            
            const diff = endOfDay - now;
            
            const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);
            
            document.getElementById('countdown').innerHTML = 
                `${Math.floor(hours).toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
        }
        
        setInterval(updateCountdown, 1000);
        updateCountdown();

        // Add to cart functionality
        function addToCart(productId) {
            const productElement = document.querySelector(`[data-id='${productId}']`);
            const productName = productElement.getAttribute("data-name");
            const productPrice = parseInt(productElement.getAttribute("data-price"));
            const productImage = productElement.getAttribute("data-image");

            const product = {
                id: productId,
                name: productName,
                price: productPrice,
                image: productImage,
                quantity: 1
            };

            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            const existingProduct = cart.find((item) => item.id === productId);

            if (existingProduct) {
                alert(`${productName} is already in the cart!`);
            } else {
                cart.push(product);
                localStorage.setItem("cart", JSON.stringify(cart));
                updateCartCount();
                alert(`${productName} added to the cart.`);
            }
        }

        // Update cart count in header
        function updateCartCount() {
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            document.querySelector('.cart-count').textContent = cart.length;
        }

        // Initialize cart count
        document.addEventListener('DOMContentLoaded', updateCartCount);

        // Add event listener to all 'Add to Cart' buttons
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function(event) {
                event.preventDefault();
                window.location.href = 'cart.php';
            });
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });

        function scrollToCategories() {
            document.getElementById('food-categories').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    </script>

    <style>
        :root {
            --primary-color: #9c27b0;
            --primary-light: #d05ce3;
            --primary-dark: #6a0080;
            --secondary-color: #ff9800;
            --secondary-light: #ffc947;
            --secondary-dark: #c66900;
            --text-color: #2d3436;
            --text-light: #636e72;
            --light-gray: #f5f6fa;
            --dark-gray: #dfe6e9;
            --white: #ffffff;
            --black: #000000;
            --success: #4caf50;
            --warning: #ff9800;
            --error: #f44336;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
            --shadow-md: 0 4px 6px rgba(0,0,0,0.1), 0 1px 3px rgba(0,0,0,0.08);
            --shadow-lg: 0 10px 20px rgba(0,0,0,0.1), 0 6px 6px rgba(0,0,0,0.1);
            --shadow-xl: 0 15px 25px rgba(0,0,0,0.1), 0 10px 10px rgba(0,0,0,0.08);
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
            overflow-x: hidden;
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

        .nav-link {
            text-decoration: none;
            color: var(--white);
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 50px;
            transition: var(--transition);
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-link i {
            margin-right: 0.5rem;
        }

        .cart-link {
            background-color: var(--secondary-color);
            padding: 0.5rem 1.5rem;
        }

        .cart-link:hover {
            background-color: var(--secondary-dark);
        }

        .cart-count {
            background-color: var(--white);
            color: var(--primary-color);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 0.5rem;
        }

        /* Hero Section */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
                        url('https://images.unsplash.com/photo-1504674900247-0877df9cc836?w=1200&auto=format') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            margin-top: 80px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(156, 39, 176, 0.3), rgba(255, 152, 0, 0.3));
            z-index: 0;
        }

        .hero-content {
            max-width: 800px;
            padding: 2rem;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: 4rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
            animation: fadeInDown 1s ease;
        }

        .hero-subtitle {
            font-size: 2rem;
            margin-bottom: 1rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
            animation: fadeInUp 1s ease;
        }

        /* Section Titles */
        .section-title {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 3rem;
            color: var(--primary-color);
            position: relative;
            /* display: inline-block; */
            left: 50%;
            transform: translateX(-50%);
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

        /* Categories Section */
        .categories {
            padding: 5rem 5%;
            background-color: var(--white);
        }

        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .category-card {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            height: 300px;
            cursor: pointer;
        }

        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .category-img-container {
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .category-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .category-card:hover .category-img {
            transform: scale(1.1);
        }

        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8), transparent);
            opacity: 0.8;
            transition: opacity 0.3s ease;
        }

        .category-card:hover .category-overlay {
            opacity: 0.9;
        }

        .category-card h3 {
            position: absolute;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            color: var(--white);
            font-size: 1.8rem;
            z-index: 2;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.8);
        }

        /* Best Sellers Section */
        .best-sellers {
            padding: 5rem 5%;
            background-color: var(--light-gray);
        }

        .dishes-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .dish-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
        }

        .dish-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .dish-img-container {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
        }

        .dish-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .dish-card:hover .dish-img {
            transform: scale(1.05);
        }

        .dish-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--secondary-color);
            color: var(--white);
            padding: 0.3rem 1rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: bold;
            box-shadow: var(--shadow-sm);
        }

        .dish-content {
            padding: 1.5rem;
        }

        .dish-content h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--primary-dark);
        }

        .rating {
            color: #ffc107;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .price {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .add-to-cart {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(to right, var(--primary-color), var(--primary-light));
            color: var(--white);
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart:hover {
            background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: var(--shadow-sm);
        }

        .add-to-cart i {
            font-size: 1.2rem;
        }

        /* Special Offers Section */
        .special-offers {
            padding: 5rem 5%;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-dark));
            color: var(--white);
        }

        .offer-banner {
            background: url('https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=1200&auto=format') center/cover;
            border-radius: 15px;
            padding: 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-xl);
        }

        .offer-banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(156, 39, 176, 0.4), rgba(255, 152, 0, 0.4));
        }

        .offer-content {
            position: relative;
            z-index: 1;
        }

        .offer-banner h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .offer-banner p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
        }

        .offer-timer {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            background-color: rgba(255, 255, 255, 0.2);
            display: inline-block;
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
        }

        #countdown {
            font-weight: bold;
            color: var(--secondary-light);
        }

        /* CTA Button Styles */
        .cta-button {
            padding: 1rem 2.5rem;
            font-size: 1.2rem;
            background: var(--white);
            color: var(--primary-color);
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }

        .cta-button:hover {
            background: var(--secondary-color);
            color: var(--white);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .cta-button:active {
            transform: translateY(1px);
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(255, 255, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        /* Reviews Section */
        .reviews {
            padding: 5rem 5%;
            background-color: var(--white);
        }

        .reviews-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .review-card {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            text-align: center;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .review-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary-light);
        }

        .reviewer-avatar {
            font-size: 4rem;
            color: var(--primary-light);
            margin-bottom: 1rem;
        }

        .rating {
            margin-bottom: 1rem;
        }

        .review-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--text-light);
        }

        .reviewer {
            font-weight: bold;
            color: var(--primary-dark);
        }

        /* About Us Section */
        .about-us {
            padding: 5rem 5%;
            background-color: var(--light-gray);
            text-align: center;
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .about-text {
            font-size: 1.1rem;
            margin-bottom: 3rem;
            color: var(--text-light);
            line-height: 1.8;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            gap: 3rem;
            margin-top: 3rem;
            flex-wrap: wrap;
        }

        .stat-item {
            background: var(--white);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--shadow-sm);
            min-width: 150px;
        }

        .stat-item h3 {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .stat-item p {
            color: var(--text-light);
        }

        /* Newsletter Section */
       .newsletter {
  padding: 4rem 5%;
  background:rgb(241, 133, 44);
  color: white;
  text-align: center;
}

.newsletter-content {
  max-width: 600px;
  margin: 0 auto;
}

.newsletter-content h2 {
  font-size: 2rem;
  margin-bottom: 1rem;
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
  border-radius: 4px;
  font-size: 1rem;
}

.newsletter-form button {
  padding: 1rem 2rem;
  background: ff5252;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
 background-color:rgb(249, 37, 37);
}

.newsletter-form button:hover {
  background:rgb(222, 54, 54);
}
 .message {
            margin-top: 15px;
            padding: 10px;
            border-radius: 5px;
            display: none;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Footer Section */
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

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-link {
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

        .social-link:hover {
            background: var(--secondary-color);
            transform: translateY(-3px);
        }

        .payment-methods {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .payment-methods i {
            font-size: 2rem;
            color: var(--white);
            opacity: 0.7;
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
            .hero-title {
                font-size: 3rem;
            }
            
            .hero-subtitle {
                font-size: 1.5rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }

        @media (max-width: 768px) {
            .nav-bar {
                gap: 0.5rem;
            }
            
            .nav-link {
                font-size: 0.9rem;
                padding: 0.3rem 0.7rem;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .offer-banner h2 {
                font-size: 2rem;
            }
            
            .newsletter-form {
                flex-direction: column;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .nav-bar {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .category-grid, .dishes-grid, .reviews-grid {
                grid-template-columns: 1fr;
            }
            
            .offer-banner {
                padding: 2rem 1rem;
            }
        }
    </style>
</body>
</html>