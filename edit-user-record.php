<?php
    //include function file 
    require_once('lib/functions.php');
	
	//create object of class to access functions of class
	$db = new db_functions();
	
	
	$flag = 0;
	//$var_edit_id="";
	if(isset($_GET['edit_id']))
	{
		 $var_edit_id	=	$_GET['edit_id'];
		
		$_SESSION['edit_id']	=	$var_edit_id;
	}
	else if(isset($_SESSION['edit_id']))
	{
		 $var_edit_id	=	$_SESSION['edit_id'];
	}
	
		$flag = 0;
	
   //Check if form is submitted	
   if(isset($_POST['submit_btn']))
   {
	    $full_name =  $_POST['full_name'];
	    $mobile_no =  $_POST['mobile_no'];
	    $email_id  =  $_POST['email_id'];
	    $password  =  $_POST['password'];
	    $city      =  $_POST['city'];
		
		 $var_edit_id;

       //call function of database class
	if($db->update_registration($full_name,$mobile_no,$email_id,$password,$city,$var_edit_id))
		{
			$flag = 1;
		}
		else
		{
			$flag = 2;
		}
	}
	
	   
   
		$user_record_data	=	array();
		$user_record_data	=	$db->get_registration_from_id($var_edit_id);

	if(!empty($user_record_data))
	{
		       $id	       =  $user_record_data[0];
			   $full_name  =  $user_record_data[1]; 
			   $mobile_no  =  $user_record_data[2];
			   $email_id   =  $user_record_data[3];
			   $password   =  $user_record_data[4];
               $city       =  $user_record_data[5];			   
			   $date       =  $user_record_data[6];
			   $time       =  $user_record_data[7];
	}
?> <!DOCTYPE html>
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

        /* Middle container styles */
        .mid_container {
            width: 100%;
            max-width: 500px;
            background: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-top: 80px; /* Adjust space below header */
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            color: #27ae60;
            margin-bottom: 25px;
        }

        /* Form styles */
        .form_container {
            display: flex;
            flex-direction: column;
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

        .form_button01 {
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

        .form_button01:hover {
            background: #1e8449;
            box-shadow: 0 5px 10px rgba(30, 132, 73, 0.3);
        }

        select.form_input_txt {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            padding-right: 30px;
            background: url('data:image/svg+xml;charset=US-ASCII,%3csvg xmlns%3d%22http%3a//www.w3.org/2000/svg%22 viewBox%3d%220 0 4 5%22%3e%3cpath fill%3d%22%23333%22 d%3d%22M2 0L0 2h4L2 0zm0 5L0 3h4L2 5z%22/%3e%3c/svg%3e') no-repeat right 12px center;
            background-size: 12px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .mid_container {
                padding: 20px 25px;
            }

            .form_input_txt, .form_button01 {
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
        <img src="assets/images/logo.png" alt="Online Sabzi Market Logo">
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
  

    


    <!-- Middle Section -->
    <div class="mid_container">
        <h3 class="title">Register Yourself</h3>
             <?php

		
		if($flag==1)
		    {
	    ?>
			  <div class="success_msg">Record Updated Successfully</div>
	    <?php
		    }
		else if($flag==2)
		    {
		?>
			   <div class="failed_msg">Failed To Update</div>

        <?php
		    }
		
		?>
       <div class="form_container">
            <form action="registration.php" method="POST">
                <input type="text" name="full_name" id="full_name" class="form_input_txt" placeholder="Enter Your Full Name" required>
                <input type="number" name="mobile_no" id="mobile_no" class="form_input_txt" placeholder="Enter Your Mobile Number" required>
                <input type="email" name="email_id" id="email_id" class="form_input_txt" placeholder="Enter Email ID" required>
                <input type="password" name="password" id="password" class="form_input_txt" placeholder="Enter Password" required>

                <select name="city" id="city" class="form_input_txt" required>
                    <option value="">Select City</option>
                    <option value="Solapur">Solapur</option>
                    <option value="Pune">Pune</option>
                    <option value="Mumbai">Mumbai</option>
                    <option value="Nagpur">Nagpur</option>
                </select>

                <input type="submit" name="submit_btn" value="Create My Account" class="form_button01">
            </form>
        </div>
    </div>

</body>
</html>
