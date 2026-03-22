<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shipping & Delivery - Food Delivery</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <style>
        /* Reset and Global Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to bottom right, #f9f9f9, #e0f7fa);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            padding: 20px;
        }

        .form_container01 {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            padding: 30px 40px;
            width: 100%;
            max-width: 600px;
            text-align: left;
        }

        .font_styles h3 {
            font-size: 18px;
            color: rgb(169, 104, 210);
            margin-bottom: 10px;
        }

        .font_styles p {
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .Help_button {
            display: inline-block;
            text-decoration: none;
            font-size: 16px;
            font-weight: bold;
            color: white;
            background-color:rgb(169, 104, 210);
            padding: 10px 20px;
            border-radius: 5px;
            margin-top: 20px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .Help_button:hover {
            background-color: rgb(113, 5, 180);
            transform: scale(1.05);
        }

        .Help_button:active {
            transform: scale(0.95);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form_container01 {
                padding: 20px;
            }

            .font_styles h3 {
                font-size: 16px;
            }

            .font_styles p {
                font-size: 13px;
            }
        }
    </style>
</head>
<body>
    <!-- Shipping & Delivery Section -->
    <div class="form_container01">
        <div class="font_styles">
            <h3>When Will I Receive My Order?</h3>
            <p>
                Once you are done selecting your product and click on checkout, you <br>
                will be prompted to select a delivery slot.<br>
                Your order will be delivered to you on the day and slot selected by you.
            </p>
        
            <h3>How Are the Vegetables Packed?</h3>
            <p>
                Vegetables are hand-picked and hand-cleaned.<br>
                We ensure hygienic and careful handling of all our products. 
            </p>

            <h3>How Much Does Shipping and Delivery Cost?</h3>
            <p>
                No shipping cost.<br>
                Delivery is free.<br>
            </p>
        
            <h3>How Will the Delivery Be Done?</h3>
            <p>
                We have a dedicated team of delivery personnel and a fleet of vehicles <br>
                operating across the city, ensuring timely and accurate delivery to our customers.
            </p>
        
            <h3>What Is the Minimum Order for Delivery?</h3>
            <p>
                The minimum order is ₹300.<br>
            </p>
            
            <a href="Help.php" class="Help_button">Back</a>
        </div>
    </div>
</body>
</html>
