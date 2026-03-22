<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart - Food Delivery</title>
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
            min-height: calc(100vh - 180px);
        }

        /* Cart Container */
        .cart-container {
            background: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow-md);
            padding: 2.5rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .cart-container:hover {
            box-shadow: var(--shadow-lg);
        }

        .cart-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
        }

        .cart-title {
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            text-align: center;
        }

        .cart-title::after {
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

        /* Cart Table */
        .cart-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 2rem;
        }

        .cart-table th {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            padding: 1rem;
            text-align: left;
            font-weight: 600;
        }

        .cart-table td {
            padding: 1rem;
            border-bottom: 1px solid var(--light-gray);
            vertical-align: middle;
        }

        .cart-table tr:last-child td {
            border-bottom: none;
        }

        .cart-item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--light-gray);
            transition: var(--transition);
        }

        .cart-item-img:hover {
            transform: scale(1.05);
            border-color: var(--primary-color);
        }

        .cart-item-name {
            font-weight: 500;
            color: var(--primary-dark);
        }

        .quantity-input {
            width: 60px;
            padding: 0.5rem;
            border: 1px solid var(--light-gray);
            border-radius: 4px;
            text-align: center;
            transition: var(--transition);
        }

        .quantity-input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 2px rgba(169, 104, 210, 0.2);
        }

        .remove-btn {
            background-color: #ff5252;
            color: var(--white);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .remove-btn:hover {
            background-color: #d32f2f;
            transform: translateY(-2px);
        }

        /* Cart Summary */
        .cart-summary {
            background-color: var(--primary-light);
            padding: 1.5rem;
            border-radius: 8px;
            margin-top: 2rem;
        }

        .total-price {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--primary-dark);
            text-align: right;
            margin-bottom: 1.5rem;
        }

        .discount-badge {
            background-color: var(--secondary-color);
            color: var(--white);
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            display: inline-block;
            margin-left: 0.5rem;
        }

        /* Cart Actions */
        .cart-actions {
            display: flex;
            justify-content: space-between;
            margin-top: 2rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .cart-btn {
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn {
            background-color: var(--light-gray);
            color: var(--text-color);
            border: none;
        }

        .back-btn:hover {
            background-color: #e0e0e0;
            transform: translateY(-2px);
        }

        .clear-btn {
            background-color: #ff5252;
            color: var(--white);
            border: none;
        }

        .clear-btn:hover {
            background-color: #d32f2f;
            transform: translateY(-2px);
        }

        .checkout-btn {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
        }

        .checkout-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Empty Cart */
        .empty-cart {
            text-align: center;
            padding: 3rem 0;
        }

        .empty-cart-icon {
            font-size: 5rem;
            color: var(--primary-light);
            margin-bottom: 1.5rem;
        }

        .empty-cart-text {
            font-size: 1.2rem;
            color: var(--dark-gray);
            margin-bottom: 1.5rem;
        }

        .shop-btn {
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .shop-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .cart-table th, 
            .cart-table td {
                padding: 0.8rem;
            }
            
            .cart-item-img {
                width: 60px;
                height: 60px;
            }
        }

        @media (max-width: 768px) {
            .cart-container {
                padding: 1.5rem;
            }
            
            .cart-table {
                display: block;
                overflow-x: auto;
            }
            
            .cart-actions {
                flex-direction: column;
            }
            
            .cart-btn {
                width: 100%;
                justify-content: center;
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
            
            .cart-title {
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
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php" class="active">Cart</a>
        </nav>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="cart-container animate__animated animate__fadeIn">
            <h1 class="cart-title">Your Shopping Cart</h1>
            <div id="cart-content"></div>
        </div>
    </main>

    <script>
        // Display cart items
        function displayCart() {
            const cartContent = document.getElementById("cart-content");
            const cart = JSON.parse(localStorage.getItem("cart")) || [];

            if (cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="empty-cart">
                        <i class='bx bx-cart empty-cart-icon'></i>
                        <p class="empty-cart-text">Your cart is empty</p>
                        <a href="home.php" class="shop-btn">
                            <i class='bx bx-store'></i> Continue Shopping
                        </a>
                    </div>
                `;
                return;
            }

            // Generate cart table
            let cartHTML = `
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>`;

            cart.forEach((item, index) => {
                const total = item.price * item.quantity;
                cartHTML += `
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 1rem;">
                                <img src="${item.image}" alt="${item.name}" class="cart-item-img">
                                <span class="cart-item-name">${item.name}</span>
                            </div>
                        </td>
                        <td>₹${item.price.toFixed(2)}</td>
                        <td>
                            <input type="number" class="quantity-input" 
                                   value="${item.quantity}" min="1" 
                                   onchange="updateQuantity(${index}, this.value)">
                        </td>
                        <td>₹${total.toFixed(2)}</td>
                        <td>
                            <button class="remove-btn" onclick="removeItem(${index})">
                                <i class='bx bx-trash'></i> Remove
                            </button>
                        </td>
                    </tr>`;
            });

            cartHTML += `</tbody></table>`;

            // Add cart summary and actions
            cartHTML += `
                <div class="cart-summary">
                    <div class="total-price" id="total-price">Total: ₹0.00</div>
                    <div class="cart-actions">
                        <a href="home.php" class="cart-btn back-btn">
                            <i class='bx bx-arrow-back'></i> Continue Shopping
                        </a>
                        <button class="cart-btn clear-btn" onclick="clearCart()">
                            <i class='bx bx-trash'></i> Clear Cart
                        </button>
                        <form action="order.php" method="POST" style="display: inline;">
                            <button type="submit" class="cart-btn checkout-btn" name="checkout">
                                <i class='bx bx-credit-card'></i> Proceed to Checkout
                            </button>
                        </form>
                    </div>
                </div>
            `;

            cartContent.innerHTML = cartHTML;
            updateTotalPrice();
        }

        // Update item quantity
        function updateQuantity(index, quantity) {
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            quantity = parseInt(quantity);
            
            if (quantity > 0) {
                cart[index].quantity = quantity;
                localStorage.setItem("cart", JSON.stringify(cart));
                updateTotalPrice();
            } else {
                // Reset to 1 if invalid quantity
                document.querySelectorAll('.quantity-input')[index].value = cart[index].quantity;
            }
        }

        // Remove item from cart
        function removeItem(index) {
            let cart = JSON.parse(localStorage.getItem("cart")) || [];
            cart.splice(index, 1);
            localStorage.setItem("cart", JSON.stringify(cart));
            displayCart();
            
            // Show notification
            showNotification('Item removed from cart');
        }

        // Clear entire cart
        function clearCart() {
            if (confirm('Are you sure you want to clear your cart?')) {
                localStorage.removeItem("cart");
                displayCart();
                showNotification('Cart cleared successfully');
            }
        }

        // Update total price
        function updateTotalPrice() {
            const cart = JSON.parse(localStorage.getItem("cart")) || [];
            let subtotal = 0;
            
            cart.forEach(item => {
                subtotal += item.price * item.quantity;
            });

            // Apply discount if applicable
            let discount = 0;
            let total = subtotal;
            let discountMessage = '';
            
            if (subtotal > 500) {
                discount = subtotal * 0.20;
                total = subtotal - discount;
                discountMessage = `<span class="discount-badge">20% OFF</span>`;
            }

            document.getElementById("total-price").innerHTML = `
                Subtotal: ₹${subtotal.toFixed(2)}<br>
                ${discount > 0 ? `Discount: -₹${discount.toFixed(2)}<br>` : ''}
                <strong>Total: ₹${total.toFixed(2)}</strong> ${discountMessage}
            `;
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

        // Initialize cart display
        window.onload = displayCart;
    </script>
</body>
</html>