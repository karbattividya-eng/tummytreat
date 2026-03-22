<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment, Pricing & Promotions - order_detail</title>
    <!-- Link to External CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        /* Reset and global styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #f7f8fa, #e4eefc);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .page_heading {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color:rgb(169, 104, 210);
            margin-bottom: 20px;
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
            font-size: 20px;
            font-weight: bold;
            color: rgb(169, 104, 210);
            margin-bottom: 10px;
        }

        .font_styles p {
            font-size: 16px;
            color: #555;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .Help_button {
            display: inline-block;
            padding: 12px 20px;
            margin-top: 20px;
            background-color: rgb(169, 104, 210);
            border: none;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            text-decoration: none;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .Help_button:hover {
            background-color: rgb(113, 5, 180);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form_container01 {
                padding: 20px 30px;
            }

            .font_styles h3 {
                font-size: 18px;
            }

            .font_styles p {
                font-size: 14px;
            }

            .Help_button {
                font-size: 14px;
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Main Section -->
    <div>
        <h1 class="page_heading">Payment, Pricing & Promotions</h1>
        <div class="form_container01">
            <div class="font_styles">                
                <h3>What are the modes of payment?</h3>
                <p>
                    1. Cash on Delivery<br>
                    2. PhonePe<br>
                </p>
        
                <h3>What is the meaning of cash on delivery?</h3>
                <p>
                    Cash on delivery means that you can pay for your order<br>
                    at the time of delivery at your doorstep.
                </p>
                <a href="help.php" class="Help_button">Back</a>
            </div>
        </div>
    </div>
</body>
</html>
