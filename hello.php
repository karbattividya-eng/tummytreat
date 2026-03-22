<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Billing and Payment Details</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            width: 90%;
            max-width: 700px;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            color: #333;
            text-align: center; /* Center align image and form content */
        }

        /* Logo Styling */
        .container img {
            width: 100%;
            max-width: 100px; /* Smaller max-width for the logo */
            margin-bottom: 20px;
            border-radius: 10px;
        }

        h2 {
            font-size: 24px;
            color: #4CAF50;
            margin-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 5px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        .form-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .form-group label {
            font-size: 14px;
            color: #333;
            display: block;
            width: 120px; /* Fixed width for labels */
            text-align: right;
            padding-right: 10px;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 12px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #f9f9f9;
            transition: border-color 0.3s;
            placeholder: #999;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            border-color: #4CAF50;
            outline: none;
        }

        input::placeholder,
        textarea::placeholder {
            color: #999;
        }

        textarea {
            resize: none;
            height: 80px;
        }

        .checkbox-group, .payment-option {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 14px;
            color: #333;
        }

        .checkbox-group input, .payment-option input {
            margin-right: 8px;
            accent-color: #4CAF50;
        }

        .payment-option {
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }

        .payment-option:last-child {
            border-bottom: none;
        }

        .button-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .place-order-btn {
            padding: 14px;
            width: 100%;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            background-color: #4CAF50;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            text-align: center;
        }

        .place-order-btn:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo Image -->
        <img src="assets/images/logo5.PNG" alt="Logo">

        <form>
            <h2>Order Details</h2>
            
            <div class="form-group">
                <label for="first-name">First Name*</label>
                <input type="text" id="first-name" required placeholder="Enter your first name">
            </div>
            <div class="form-group">
                <label for="last-name">Last Name*</label>
                <input type="text" id="last-name" required placeholder="Enter your last name">
            </div>

            <div class="form-group">
                <label for="address">Address*</label>
                <input type="text" id="address" required placeholder="House number and street name">
            </div>

            <div class="form-group">
                <label for="city">Town*</label>
                <input type="text" id="city" required placeholder="Enter your town/city">
            </div>

            <div class="form-group">
                <label for="county">County*</label>
                <input type="text" id="county" required placeholder="Enter your county">
            </div>

            <div class="form-group">
                <label for="postcode">Pincode*</label>
                <input type="text" id="postcode" required placeholder="Enter your pincode">
            </div>

            <div class="form-group">
                <label for="phone">Phone*</label>
                <input type="text" id="phone" required placeholder="Enter your phone number">
            </div>

            <div class="form-group">
                <label for="email">Email Address*</label>
                <input type="email" id="email" required placeholder="Enter your email address">
            </div>

            <div class="form-group">
                <label for="order-notes">Order Notes</label>
                <textarea id="order-notes" placeholder="Special instructions for delivery"></textarea>
            </div>

            <h2>Payment Options</h2>
            <div class="payment-option">
                <input type="checkbox" id="check-payments">
                <label for="check-payments">Check Payments</label>
            </div>

            <div class="payment-option">
                <input type="checkbox" id="cash-on-delivery">
                <label for="cash-on-delivery">Cash On Delivery</label>
            </div>

            <div class="button-container">
                <button class="place-order-btn" type="submit">Place Order</button>
            </div>
        </form>
    </div>
</body>
</html>
