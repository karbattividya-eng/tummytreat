<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lunch Menu | FoodExpress</title>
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
            padding: 3rem 5%;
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

        /* Menu Grid */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
        }

        /* Menu Item */
        .menu-item {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
        }

        .menu-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .menu-item-badge {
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

        .menu-item-img-container {
            height: 200px;
            overflow: hidden;
        }

        .menu-item-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .menu-item:hover .menu-item-img {
            transform: scale(1.1);
        }

        .menu-item-content {
            padding: 1.5rem;
        }

        .menu-item-title {
            font-size: 1.3rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .menu-item-price {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .menu-item-desc {
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }

        .add-to-cart-btn {
            width: 100%;
            padding: 0.8rem;
            background: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .add-to-cart-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .add-to-cart-btn i {
            font-size: 1.2rem;
        }

        /* Category Filter */
        .category-filter {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.6rem 1.5rem;
            background: var(--white);
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 50px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 500;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-color);
            color: var(--white);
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
            
            .menu-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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
            
            .filter-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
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
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php" class="active">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <h1 class="section-title animate__animated animate__fadeIn">Lunch Menu</h1>
        
        <div class="category-filter animate__animated animate__fadeIn">
            <button class="filter-btn active">All Items</button>
            <button class="filter-btn">Popular</button>
            <button class="filter-btn">Healthy</button>
            <button class="filter-btn">Special Offers</button>
        </div>
        
        <div class="menu-grid">
            <!-- Beef Sliders -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-badge">Popular</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch0.png" alt="Beef Sliders" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Beef Sliders</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Juicy beef patties with cheese, served on mini buns with our special sauce</p>
                    <button class="add-to-cart-btn" onclick="addToCart(23)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Chow Mein -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch10.png" alt="Chow Mein" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Chow Mein</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Stir-fried noodles with fresh vegetables and your choice of protein</p>
                    <button class="add-to-cart-btn" onclick="addToCart(24)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Thai Sliders -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-badge">New</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch3.jpeg" alt="Thai Sliders" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Thai Sliders</h3>
                    <div class="menu-item-price">₹80</div>
                    <p class="menu-item-desc">Flavorful Thai-inspired mini burgers with a spicy peanut sauce</p>
                    <button class="add-to-cart-btn" onclick="addToCart(25)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Mix Veg -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch4.png" alt="Mix Veg" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Mix Veg</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Seasonal vegetables cooked to perfection with aromatic spices</p>
                    <button class="add-to-cart-btn" onclick="addToCart(26)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Momo Chowilla -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-badge">Best Seller</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch5.png" alt="Momo Chowilla" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Momo Chowilla</h3>
                    <div class="menu-item-price">₹65</div>
                    <p class="menu-item-desc">Delicious steamed dumplings served with spicy tomato chutney</p>
                    <button class="add-to-cart-btn" onclick="addToCart(27)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Peanut Sadheko -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch6.png" alt="Peanut Sadheko" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Peanut Sadheko</h3>
                    <div class="menu-item-price">₹125</div>
                    <p class="menu-item-desc">Spicy peanut salad with onions, tomatoes and traditional Nepali spices</p>
                    <button class="add-to-cart-btn" onclick="addToCart(28)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Vegetarian Wraps -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch7.png" alt="Vegetarian Wraps" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Vegetarian Wraps</h3>
                    <div class="menu-item-price">₹70</div>
                    <p class="menu-item-desc">Fresh veggies wrapped in soft tortilla with hummus and tahini sauce</p>
                    <button class="add-to-cart-btn" onclick="addToCart(29)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Lasagne -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-badge">Special</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch8.png" alt="Lasagne" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Lasagne</h3>
                    <div class="menu-item-price">₹50</div>
                    <p class="menu-item-desc">Layers of pasta, rich meat sauce, and melted cheese baked to perfection</p>
                    <button class="add-to-cart-btn" onclick="addToCart(30)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Crispy Mono -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-img-container">
                    <img src="assets/images/lunch9.png" alt="Crispy Mono" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Crispy Mono</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Fried dumplings with a crispy exterior and juicy filling inside</p>
                    <button class="add-to-cart-btn" onclick="addToCart(31)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script>
// Add to cart functionality
function addToCart(productId) {
    // Find the menu item element
    const productElement = event.target.closest('.menu-item');
    
    // Extract product details
    const productName = productElement.querySelector('.menu-item-title').textContent;
    const productPrice = parseInt(productElement.querySelector('.menu-item-price').textContent.replace('₹', ''));
    const productImage = productElement.querySelector('.menu-item-img').src;

    // Create product object
    const product = {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage,
        quantity: 1
    };

    // Get existing cart or initialize empty array
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Check if product already exists in cart
    const existingItemIndex = cart.findIndex(item => item.id === productId);

    if (existingItemIndex !== -1) {
        // Update quantity if product exists
        cart[existingItemIndex].quantity += 1;
        showNotification(`${productName} quantity updated in cart`);
    } else {
        // Add new product to cart
        cart.push(product);
        showNotification(`${productName} added to cart`);
    }

    // Save updated cart to localStorage
    localStorage.setItem('cart', JSON.stringify(cart));

    // Redirect to cart page after a brief delay
    setTimeout(() => {
        window.location.href = 'cart.php';
    }, 1500);
}

// Show notification
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'animate__animated animate__fadeInUp';
    notification.style.position = 'fixed';
    notification.style.bottom = '20px';
    notification.style.right = '20px';
    notification.style.backgroundColor = 'var(--primary-color)';
    notification.style.color = 'white';
    notification.style.padding = '1rem 1.5rem';
    notification.style.borderRadius = '8px';
    notification.style.boxShadow = 'var(--shadow-lg)';
    notification.style.zIndex = '1000';
    notification.style.display = 'flex';
    notification.style.alignItems = 'center';
    notification.style.gap = '0.5rem';
    notification.innerHTML = `<i class='bx bx-check-circle'></i> ${message}`;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.classList.remove('animate__fadeInUp');
        notification.classList.add('animate__fadeOutDown');
        setTimeout(() => notification.remove(), 500);
    }, 3000);
}

// Filter functionality
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Remove active class from all buttons
        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('active');
        });
        
        // Add active class to clicked button
        this.classList.add('active');
        
        // Filter logic would go here
        // For now, we'll just show all items
        document.querySelectorAll('.menu-item').forEach(item => {
            item.style.display = 'block';
        });
    });
});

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
});
</script>