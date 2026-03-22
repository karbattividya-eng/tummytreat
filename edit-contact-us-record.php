<?php
    //include function file 
    require_once('lib/functions.php');
	
	//create object of class to access functions of class
	$db = new db_functions();
	
	
	
	
   //Check if form is submitted	
   if(isset($_POST['submit_btn']))
   {
	    $full_name =  $_POST['full_name'];
		$mobile_no =  $_POST['mobile_no'];
	    $address   =  $_POST['address'];
	    $massage   =  $_POST['massage '];
	    
		
		echo $var_edit_id;

      
	
   
		
?> 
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
            justify-content: center; /* Horizontally center the content */
            align-items: center; /* Vertically center the content */
            min-height: 100vh;
            flex-direction: column;
            padding-top: 0; /* Remove padding-top since the header is fixed */
        }

        /* Header styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #28a745;
            padding: 15px 0;
            text-align: center;
            color: white;
            z-index: 1000;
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
            color: #27ae60;
        }

        /* Contact Form styles */
        .form_container {
            width: 100%;
            max-width: 500px;
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .form_container h3 {
            font-size: 28px;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 30px;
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
            border-color: #27ae60;
            background: #fff;
            outline: none;
            box-shadow: 0 0 8px rgba(39, 174, 96, 0.3);
        }

        .form_button {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            background: #27ae60;
            border: none;
            color: white;
            font-size: 18px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .form_button:hover {
            background: #1e8449;
            box-shadow: 0 5px 10px rgba(30, 132, 73, 0.3);
        }

        /* Button Styling for Help Button */
        .form_button[type="button"] {
            background-color: #f39c12;
        }

        .form_button[type="button"]:hover {
            background-color: #e67e22;
        }
    /* Header styles */
        .header {
            background-color: #28a745;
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
            color: #28a745;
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
    <div class="header">
        <img src="assets/images/logo5.png" alt="Food Delivery Logo">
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
    <br> <br> <br>   <br> <br> <br> <br> <br> <br>
    <!-- Contact Us Form Section -->
    <div class="form_container">
        <h3>Contact Us</h3>
        <form action="payment.php" method="POST">
            <input type="text" name="full_name" id="full_name" class="form_input_txt" placeholder="Enter Your Full Name" required>
            <input type="number" name="mobile_no" id="mobile_no" class="form_input_txt" placeholder="Enter Your Mobile Number" required>
            <input type="text" name="address" id="address" class="form_input_txt" placeholder="Enter Your Address" required>
            <input type="text" name="msg" id="msg" class="form_input_txt" placeholder="Message (Optional)">
            <input type="submit" name="submit_btn" value="Contact Us" class="form_button">
            <input type="button" name="help_btn" value="Help" class="form_button" onclick="redirectToHelpPage()">
        </form>
    </div>

    
</body>
</html>