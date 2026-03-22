<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Breakfast Menu - Food Delivery</title>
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
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <h1 class="section-title animate__animated animate__fadeIn">Breakfast Menu</h1>
        
        <div class="category-filter animate__animated animate__fadeIn">
            <button class="filter-btn active">All Items</button>
            <button class="filter-btn">Popular</button>
            <button class="filter-btn">Healthy</button>
            <button class="filter-btn">Special Offers</button>
        </div>
        
        <div class="menu-grid">
            <!-- Sandwich -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast1.png" alt="Sandwich" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Sandwich</h3>
                    <div class="menu-item-price">₹70</div>
                    <p class="menu-item-desc">Freshly made sandwich with vegetables and cheese</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Falafel -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-badge">Popular</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast2.png" alt="Falafel" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Falafel</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Crispy falafel with tahini sauce</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Vermicelli Upama -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-badge">Healthy</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast3.png" alt="Vermicelli Upama" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Vermicelli Upama</h3>
                    <div class="menu-item-price">₹80</div>
                    <p class="menu-item-desc">Light and nutritious vermicelli breakfast</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Pancakes -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast4.png" alt="Pancakes" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Pancakes</h3>
                    <div class="menu-item-price">₹150</div>
                    <p class="menu-item-desc">Fluffy pancakes with maple syrup</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Upama -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast5.png" alt="Upama" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Upama</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Traditional Indian breakfast dish</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Omelet -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-badge">Popular</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast6.png" alt="Omelet" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Omelet</h3>
                    <div class="menu-item-price">₹125</div>
                    <p class="menu-item-desc">Fluffy omelet with vegetables</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Spinach -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-badge">Healthy</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast7.png" alt="Spinach" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Spinach</h3>
                    <div class="menu-item-price">₹150</div>
                    <p class="menu-item-desc">Healthy spinach breakfast option</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Rava Halawa -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-1s">
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast8.png" alt="Rava Halawa" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Rava Halawa</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Sweet semolina pudding</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Blueberry Pancake -->
            <div class="menu-item animate__animated animate__fadeInUp animate__delay-2s">
                <div class="menu-item-badge">Special</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast9.png" alt="Blueberry Pancake" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Blueberry Pancake</h3>
                    <div class="menu-item-price">₹100</div>
                    <p class="menu-item-desc">Pancakes with fresh blueberries</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
            
            <!-- Idli -->
            <div class="menu-item animate__animated animate__fadeInUp">
                <div class="menu-item-badge">Popular</div>
                <div class="menu-item-img-container">
                    <img src="assets/images/breakfast11.JPG" alt="Idli" class="menu-item-img">
                </div>
                <div class="menu-item-content">
                    <h3 class="menu-item-title">Idli</h3>
                    <div class="menu-item-price">₹50</div>
                    <p class="menu-item-desc">Traditional South Indian steamed rice cakes</p>
                    <button class="add-to-cart-btn" onclick="addToCart(this)">
                        <i class='bx bx-cart'></i> Add to Cart
                    </button>
                </div>
            </div>
        </div>
    </main>

    <script>
        // Add to cart functionality
        function addToCart(buttonElement) {
            // Get the parent menu item
            const menuItem = buttonElement.closest('.menu-item');

            // Extract product details from the menu item
            const productName = menuItem.querySelector('.menu-item-title').textContent;
            const productPrice = parseInt(menuItem.querySelector('.menu-item-price').textContent.replace('₹', ''));
            const productImage = menuItem.querySelector('.menu-item-img').src;
            const productId = Array.from(document.querySelectorAll('.menu-item')).indexOf(menuItem) + 1;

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
</body>
</html>