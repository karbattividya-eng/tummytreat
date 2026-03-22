<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help - Food Delivery</title>
    <link rel="stylesheet" href="css/style.css" />
    <style>
        /* Reset and Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #f7faff, #cbeef5);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        .help_wall {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            padding: 30px;
            width: 90%;
            max-width: 600px;
        }

        .help_wall img {
            width: 100%;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .page_heading {
            font-size: 26px;
            font-weight: bold;
            color: rgb(169, 104, 210);
            margin-bottom: 20px;
        }

        .form_container5 {
            margin-top: 20px;
        }

        .form_button02, .Help_button1 {
            display: block;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
            color: #fff;
            background-color:rgb(169, 104, 210);
            padding: 12px 20px;
            border-radius: 8px;
            margin: 10px auto;
            transition: background-color 0.3s ease, transform 0.2s ease;
            max-width: 90%;
        }

        .form_button02:hover, .Help_button1:hover {
            background-color:rgb(113, 5, 180);
            transform: scale(1.02);
        }

        .form_button02:active, .Help_button1:active {
            transform: scale(0.98);
        }
		        /* Header styles */
        .header {
            background-color: rgb(169, 104, 210);
            padding: 10px 0;
            text-align: center;
        }

        .header img {
            height: 50px;
        }

        .nav-bar {
            margin-top: 10px;
        }

        .nav-bar a {
            text-decoration: none;
            color: white;
            margin: 0 10px;
            padding: 8px 15px;
            border: 2px solid white;
            border-radius: 5px;
            font-weight: bold;
        }

        .nav-bar a:hover {
            background-color: white;
            color: rgb(113, 5, 180);
        }


        /* Responsive Design */
        @media (max-width: 768px) {
            .help_wall {
                padding: 20px;
            }

            .form_button02, .Help_button1 {
                font-size: 16px;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>

    <!-- Help Section -->
    <div class="help_wall">
        <img src="assets/images/wallpaper.png" alt="Help Wallpaper" />
        <h1 class="page_heading">Need Help?</h1>
        <div class="form_container5">
            <a href="shippingAndDelivery.php" class="form_button02">Shipping & Delivery</a>
            <a href="payment_promotion.php" class="form_button02">Payment & Promotion</a>
            <a href="customer_support.php" class="form_button02">Customer Support</a>
            <a href="contact_us.php" class="Help_button1">Back</a>
        </div>
    </div>
</body>
</html>









