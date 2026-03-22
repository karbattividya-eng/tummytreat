<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing & Payment | FoodExpress</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 2rem;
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

        /* Main Container */
        .checkout-container {
            display: flex;
            max-width: 1200px;
            width: 100%;
            margin-top: 100px;
            box-shadow: var(--shadow-lg);
            border-radius: 15px;
            overflow: hidden;
            background-color: var(--white);
        }

        /* Billing Form Section */
        .billing-section {
            flex: 1;
            padding: 3rem;
            background-color: var(--white);
        }

        .section-title {
            font-size: 1.8rem;
            color: var(--primary-dark);
            margin-bottom: 2rem;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--primary-color);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark-gray);
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            font-size: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            transition: var(--transition);
            background-color: #f9f9f9;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(138, 43, 226, 0.2);
        }

        .form-control::placeholder {
            color: #999;
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* Payment Options */
        .payment-options {
            margin-top: 2rem;
        }

        .payment-method {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .payment-method:hover {
            border-color: var(--primary-color);
        }

        .payment-method input {
            margin-right: 1rem;
            accent-color: var(--primary-color);
        }

        .payment-icon {
            margin-right: 1rem;
            font-size: 1.5rem;
            color: var(--primary-color);
        }

        .payment-label {
            flex: 1;
        }

        .payment-label h4 {
            margin-bottom: 0.3rem;
            color: var(--dark-gray);
        }

        .payment-label p {
            font-size: 0.9rem;
            color: #777;
        }

        /* Order Summary Section */
        .order-summary {
            flex: 0 0 350px;
            padding: 3rem;
            background-color: #f5f5f5;
            border-left: 1px solid #eee;
        }

        .order-items {
            margin-bottom: 2rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }

        .order-item:last-child {
            border-bottom: none;
        }

        .item-name {
            font-weight: 500;
        }

        .item-price {
            color: var(--primary-color);
            font-weight: 600;
        }

        .order-total {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 2px solid var(--primary-color);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .grand-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-dark);
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            text-align: center;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: var(--white);
            width: 100%;
            margin-top: 1.5rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-secondary {
            background-color: #f0f0f0;
            color: var(--dark-gray);
            margin-right: 1rem;
        }

        .btn-secondary:hover {
            background-color: #e0e0e0;
        }

        .button-group {
            display: flex;
            margin-top: 2rem;
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .checkout-container {
                flex-direction: column;
                margin-top: 80px;
            }
            
            .order-summary {
                border-left: none;
                border-top: 1px solid #eee;
            }
        }

        @media (max-width: 576px) {
            .header {
                height: auto;
                padding: 0.5rem;
            }
            
            .billing-section, .order-summary {
                padding: 2rem;
            }
            
            .button-group {
                flex-direction: column;
            }
            
            .btn-secondary {
                margin-right: 0;
                margin-bottom: 1rem;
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
            <a href="cart.php">Cart</a>
            <a href="checkout.php" class="active">Checkout</a>
        </nav>
    </div>

    <!-- Main Checkout Container -->
    <div class="checkout-container animate__animated animate__fadeIn">
        <!-- Billing Form Section -->
        <section class="billing-section">
            <h2 class="section-title">Billing Details</h2>
            
            <form id="checkout-form">
                <div class="form-group">
                    <label for="first-name">First Name</label>
                    <input type="text" id="first-name" class="form-control" placeholder="First Name" required>
                </div>
                
                <div class="form-group">
                    <label for="last-name">Last Name</label>
                    <input type="text" id="last-name" class="form-control" placeholder="Last Name" required>
                </div>
                
                <div class="form-group">
                    <label for="address">Street Address</label>
                    <input type="text" id="address" class="form-control" placeholder="Street Address" required>
                </div>
                
                <div class="form-group">
                    <label for="city">Town/City</label>
                    <input type="text" id="city" class="form-control" placeholder="Town/City" required>
                </div>
                
                <div class="form-group">
                    <label for="state">State/County</label>
                    <input type="text" id="state" class="form-control" placeholder="State/County" required>
                </div>
                
                <div class="form-group">
                    <label for="postcode">Postcode/ZIP</label>
                    <input type="text" id="postcode" class="form-control" placeholder="Postcode/ZIP" required>
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="text" id="phone" class="form-control" placeholder="Phone" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" class="form-control" placeholder="Email Address" required>
                </div>
                
                <div class="form-group">
                    <label for="notes">Order Notes (Optional)</label>
                    <textarea id="notes" class="form-control" placeholder="Special instructions for delivery"></textarea>
                </div>
                
                <h2 class="section-title">Payment Method</h2>
                <div class="payment-options">
                    <div class="payment-method">
                        <input type="radio" id="cash-on-delivery" name="payment-method" checked>
                        <div class="payment-icon">
                            <i class='bx bx-money'></i>
                        </div>
                        <div class="payment-label">
                            <h4>Cash on Delivery</h4>
                            <p>Pay with cash upon delivery</p>
                        </div>
                    </div>
                    
                    <div class="payment-method">
                        <input type="radio" id="credit-card" name="payment-method">
                        <div class="payment-icon">
                            <i class='bx bx-credit-card'></i>
                        </div>
                        <div class="payment-label">
                            <h4>Razorpay</h4>
                            <p>Pay securely with credit/debit cards, UPI, net banking</p>
                        </div>
                    </div>
                </div>
                
                <div class="button-group">
                    <a href="cart.php" class="btn btn-secondary">Back to Cart</a>
                    <button type="submit" class="btn btn-primary">Place Order</button>
                </div>
            </form>
        </section>
        
        <!-- Order Summary Section -->
        <section class="order-summary">
            <h2 class="section-title">Your Order</h2>
            
            <div class="order-items">
                <div class="order-item">
                    <span class="item-name">Beef Sliders</span>
                    <span class="item-price">₹100</span>
                </div>
                <div class="order-item">
                    <span class="item-name">Chow Mein</span>
                    <span class="item-price">₹100</span>
                </div>
                <div class="order-item">
                    <span class="item-name">Thai Sliders</span>
                    <span class="item-price">₹80</span>
                </div>
            </div>
            
            <div class="order-total">
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span>₹280</span>
                </div>
                <div class="total-row">
                    <span>Delivery:</span>
                    <span>₹50</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span>₹330</span>
                </div>
            </div>
            
            <div class="coupon-form">
                <h3>Apply Coupon</h3>
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Enter coupon code">
                </div>
                <button class="btn btn-secondary" style="width: 100%;">Apply</button>
                <script>
    // Predefined coupon codes and their discounts
    const coupons = {
        "FAMILY25": 25, // 25% discount
        "WELCOME30": 30, // 30% discount
        "WEEKEND20": 20 // Flat ₹20 discount
    };

    // Function to apply a coupon
    function applyCoupon() {
        const couponInput = document.querySelector('.coupon-form input');
        const couponCode = couponInput.value.trim().toUpperCase();
        const subtotalElement = document.querySelector('.total-row span:nth-child(2)');
        const grandTotalElement = document.querySelector('.grand-total span:last-child');

        // Get the current subtotal and total
        let subtotal = parseFloat(subtotalElement.textContent.replace('₹', ''));
        let total = parseFloat(grandTotalElement.textContent.replace('₹', ''));

        // Validate the coupon code
        if (coupons[couponCode]) {
            const discount = coupons[couponCode];

            // Apply discount
            if (couponCode === "FREESHIP") {
                total -= discount; // Flat ₹50 discount
            } else {
                total -= (subtotal * discount) / 100; // Percentage discount
            }

            // Update the total in the summary
            grandTotalElement.textContent = `₹${total.toFixed(2)}`;

            // Show success message
            alert(`Coupon applied! You saved ${couponCode === "FREESHIP" ? `₹${discount}` : `${discount}%`} on your order.`);
        } else {
            // Show error message
            alert("Invalid coupon code. Please try again.");
        }

        // Clear the coupon input field
        couponInput.value = '';
    }

    // Add event listener to the "Apply" button
    document.querySelector('.coupon-form button').addEventListener('click', applyCoupon);
</script>
            </div>
        </section>
    </div>

    <script>
    // Function to calculate and display cart items and total
    function updateOrderSummary() {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        const orderItemsContainer = document.querySelector('.order-items');
        const grandTotalElement = document.querySelector('.grand-total span:last-child');

        // Clear existing items
        orderItemsContainer.innerHTML = '';

        let total = 0;

        // Loop through cart items and display them
        cart.forEach(item => {
            const orderItem = document.createElement('div');
            orderItem.classList.add('order-item');
            orderItem.innerHTML = `
                <span class="item-name">${item.name}</span>
                <span class="item-price">₹${item.price}</span>
            `;
            orderItemsContainer.appendChild(orderItem);

            // Add to total
            total += item.price * item.quantity;
        });

        // Add delivery fee (if applicable)
        const deliveryFee = 50; // Example delivery fee
        total += deliveryFee;

        // Update total in the summary
        grandTotalElement.textContent = `₹${total}`;
    }

    // Call the function on page load
    document.addEventListener('DOMContentLoaded', updateOrderSummary);

    // Form submission
    document.getElementById('checkout-form').addEventListener('submit', function (e) {
        e.preventDefault();

        // Get form values
        const firstName = document.getElementById('first-name').value;
        const lastName = document.getElementById('last-name').value;
        const address = document.getElementById('address').value;
        const city = document.getElementById('city').value;
        const state = document.getElementById('state').value;
        const postcode = document.getElementById('postcode').value;
        const phone = document.getElementById('phone').value;
        const email = document.getElementById('email').value;
        const notes = document.getElementById('notes').value;
        const paymentMethod = document.querySelector('input[name="payment-method"]:checked').id;

        // Get cart items and calculate total
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        let total = 0;
        cart.forEach(item => {
            total += item.price * item.quantity;
        });
        const deliveryFee = 50; // Example delivery fee
        total += deliveryFee;

        // Create order object
        const order = {
            firstName,
            lastName,
            address,
            city,
            state,
            postcode,
            phone,
            email,
            notes,
            paymentMethod,
            items: cart,
            total
        };

        // Save order to localStorage
        localStorage.setItem('currentOrder', JSON.stringify(order));

        // If payment method is credit-card (Razorpay), redirect to payment page
        if (paymentMethod === 'credit-card') {
            window.location.href = 'payment.php';
        } else if (paymentMethod === 'cash-on-delivery') {
            // Submit order data to server for COD
            const formData = new FormData();
            formData.append('firstName', firstName);
            formData.append('lastName', lastName);
            formData.append('address', address);
            formData.append('city', city);
            formData.append('state', state);
            formData.append('postcode', postcode);
            formData.append('phone', phone);
            formData.append('email', email);
            formData.append('notes', notes);
            formData.append('paymentMethod', 'COD');
            formData.append('totalAmount', total);
            formData.append('items', JSON.stringify(cart));

            // Send data to server
            fetch('process_order.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Clear cart after successful order
                    localStorage.removeItem('cart');
                    
                    // Redirect to confirmation page
                    window.location.href = 'order_confirmation.php?order_id=' + data.order_id;
                } else {
                    alert('Error: ' + data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing your order. Please try again.');
            });
        }
    });
</script>
</body>
</html>