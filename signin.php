<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Delivery</title>
    <link rel="stylesheet" type="text/css" href="css/style.css" />
	<style>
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

	</style>
</head>
<body>
    <!-- Header Section -->
  <div class="header">
        <img src="assets/images/logo5.png" alt="Vegetables Logo">
        <div class="nav-bar">
           <a href="index.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="Blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </div>
    </div>

    
    <!--mid_section-->
    <div class="mid_container">
        <h1 class="page_heading">Registre Yourself</h1>
    </div>



    <?php
		
        require_once('web_footer.php');
		
	    ?>

</body>
</html>
