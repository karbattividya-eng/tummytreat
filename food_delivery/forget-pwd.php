<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery</title>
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
            background: linear-gradient(135deg, #f8fafc, #e3f2fd);
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            flex-direction: column;
            padding-top: 100px; /* Space for fixed header */
        }

        /* Header styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color:rgb(169, 104, 210);
            padding: 15px 0;
            text-align: center;
            color: white;
            z-index: 1000;
            height: 100px;
        }

        .header img {
            height: 60px;
        }

        .nav-bar {
            margin-top: 10px;
        }

        .nav-bar a {
            text-decoration: none;
            color: white;
            margin: 0 15px;
            padding: 8px 15px;
            border: 2px solid white;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease, color 0.3s ease;
        }

        .nav-bar a:hover {
            background-color: white;
            color: rgb(113, 5, 180);
        }

        /* Form container styles */
        .form_container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 100%;
            max-width: 400px;
            margin-top: 120px; /* Adjust space below header */
        }

        .form_container h3 {
            font-size: 28px;
            font-weight: bold;
            color: rgb(169, 104, 210);
            margin-bottom: 25px;
        }

        .form_input_txt {
            width: 100%;
            padding: 12px 18px;
            margin: 12px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
            background: #f9f9f9;
            transition: all 0.3s ease;
        }

        .form_input_txt:focus {
            border-color: rgb(169, 104, 210);
            background: #fff;
            outline: none;
            box-shadow: 0 0 8px rgba(39, 174, 96, 0.3);
        }

        .form_button {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            background:rgb(169, 104, 210);
            border: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form_button:hover {
            background: rgb(113, 5, 180);
            box-shadow: 0 5px 10px rgba(30, 132, 73, 0.3);
        }

        /* Forget password link styles */
        .forget_pwd_link {
            display: inline-block;
            margin-top: 15px;
            color: rgb(169, 104, 210);
            text-decoration: none;
            font-size: 14px;
        }

        .forget_pwd_link:hover {
            text-decoration: underline;
        }

        /* Page Heading Styles */
        .page_heading {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            text-align: center;
            margin-bottom: 40px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .form_container {
                padding: 20px 25px;
            }

            .form_input_txt, .form_button {
                font-size: 14px;
            }

            .header img {
                height: 50px;
            }

            .nav-bar a {
                font-size: 14px;
                margin: 5px;
                padding: 5px 10px;
            }
        }
    </style>
</head>
<body>

    <!-- Header Section -->
    <div class="header" role="banner">
       
        <nav class="nav-bar" role="navigation" aria-label="Main Navigation">
            <a href="index.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </nav>
    </div>

    <!-- Request Password Form Section -->
    <div class="form_container">
        <h3>Request Password</h3>
        <form action="registration.php" method="POST">
            <input type="number" name="mob_no" id="mob_no" class="form_input_txt" placeholder="Enter Your Mobile Number" required>
            <input type="submit" name="submit_btn" value="Send My Password" class="form_button">
            <a href="login.php" class="forget_pwd_link">Already know your password? Login Here</a>
        </form>
    </div>

</body>
</html>
