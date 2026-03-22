<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page - TummyTreat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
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

        .container {
            max-width: 800px;
            margin: 80px auto;
            padding: 2rem;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: var(--shadow-lg);
        }

        .header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .header h1 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .header p {
            color: var(--dark-gray);
            font-size: 1rem;
        }

        .payment-summary {
            background-color: var(--light-gray);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.8rem;
        }

        .summary-row:last-child {
            margin-bottom: 0;
            padding-top: 0.8rem;
            border-top: 1px solid #ddd;
            font-weight: 700;
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .payment-method {
            display: flex;
            align-items: center;
            padding: 1rem;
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
        }

        .payment-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: var(--primary-light);
            color: var(--white);
            border-radius: 50%;
            margin-right: 1rem;
        }

        .payment-icon i {
            font-size: 1.2rem;
        }

        .payment-details {
            flex: 1;
        }

        .payment-details h3 {
            font-size: 1rem;
            margin-bottom: 0.3rem;
        }

        .payment-details p {
            font-size: 0.9rem;
            color: #777;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.5rem;
            background-color: var(--primary-color);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            width: 100%;
            text-align: center;
        }

        .btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1rem;
            color: var(--primary-color);
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 768px) {
            .container {
                margin: 60px 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="container animate__animated animate__fadeIn">
        <div class="header">
            <h1>Complete Your Payment</h1>
            <p>Choose your preferred payment method to complete your order</p>
        </div>

        <div class="payment-summary">
            <h2>Order Summary</h2>
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="subtotal">₹0.00</span>
            </div>
            <div class="summary-row">
                <span>Delivery Fee</span>
                <span>₹50.00</span>
            </div>
            <div class="summary-row">
                <span>Tax (5%)</span>
                <span id="tax">₹0.00</span>
            </div>
            <div class="summary-row">
                <span>Total</span>
                <span id="total">₹0.00</span>
            </div>
        </div>

        <div class="payment-methods">
            <div class="payment-method" id="razorpay-option">
                <input type="radio" name="payment-method" id="razorpay" checked>
                <div class="payment-icon">
                    <i class='bx bx-credit-card'></i>
                </div>
                <div class="payment-details">
                    <h3>Pay with Razorpay</h3>
                    <p>Secure payment via credit/debit cards, UPI, net banking</p>
                </div>
            </div>
            
            <div class="payment-method" id="cod-option">
                <input type="radio" name="payment-method" id="cod">
                <div class="payment-icon">
                    <i class='bx bx-money'></i>
                </div>
                <div class="payment-details">
                    <h3>Cash on Delivery</h3>
                    <p>Pay cash at the time of delivery</p>
                </div>
            </div>
        </div>

        <button class="btn" id="pay-button">Proceed to Pay</button>
        <a href="cart.php" class="back-link">Back to Cart</a>
    </div>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        // Get order details from localStorage
        const order = JSON.parse(localStorage.getItem('currentOrder') || '{}');
        let subtotal = 0;
        
        if (order && order.items) {
            // Calculate subtotal
            order.items.forEach(item => {
                subtotal += item.price * item.quantity;
            });
        }
        
        // Calculate tax and total
        const deliveryFee = 50;
        const taxRate = 0.05;
        const tax = subtotal * taxRate;
        const total = subtotal + deliveryFee + tax;
        
        // Update the display
        document.getElementById('subtotal').textContent = `₹${subtotal.toFixed(2)}`;
        document.getElementById('tax').textContent = `₹${tax.toFixed(2)}`;
        document.getElementById('total').textContent = `₹${total.toFixed(2)}`;
        
        // Handle payment button click
        document.getElementById('pay-button').addEventListener('click', function() {
            const paymentMethod = document.querySelector('input[name="payment-method"]:checked').id;
            
            if (paymentMethod === 'cod') {
                // Handle COD payment - redirect to process_order.php
                processOrder('COD');
            } else if (paymentMethod === 'razorpay') {
                // Handle Razorpay payment
                initiateRazorpayPayment();
            }
        });
        
        // Function to initiate Razorpay payment
        function initiateRazorpayPayment() {
            const options = {
                key: 'rzp_test_TpvzlvEgINGWPh', // Your Razorpay Key ID
                amount: total * 100, // Amount in paise
                currency: 'INR',
                name: 'TummyTreat',
                description: 'Food Order Payment',
                image: 'assets/images/logo.png', // Replace with your logo
                handler: function(response) {
                    // On successful payment
                    const paymentId = response.razorpay_payment_id;
                    processOrder('Razorpay', paymentId);
                },
                prefill: {
                    name: order.firstName + ' ' + order.lastName,
                    email: order.email,
                    contact: order.phone
                },
                notes: {
                    address: order.address
                },
                theme: {
                    color: '#8a2be2'
                }
            };
            
            const rzp = new Razorpay(options);
            rzp.open();
        }
        
        // Function to process the order
        function processOrder(paymentMethod, paymentId = null) {
            // Create form data for submission
            const formData = new FormData();
            formData.append('firstName', order.firstName);
            formData.append('lastName', order.lastName);
            formData.append('address', order.address);
            formData.append('city', order.city);
            formData.append('state', order.state);
            formData.append('postcode', order.postcode);
            formData.append('phone', order.phone);
            formData.append('email', order.email);
            formData.append('notes', order.notes);
            formData.append('paymentMethod', paymentMethod);
            formData.append('totalAmount', total);
            formData.append('items', JSON.stringify(order.items));
            
            if (paymentId) {
                formData.append('paymentId', paymentId);
            }
            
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
                    localStorage.removeItem('currentOrder');
                    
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
    </script>
</body>
</html>
