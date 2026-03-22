<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Food Delivery</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            background-color: #f4f4f4;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            height: 100vh; /* Centering the form vertically */
        }

        .contact-form {
            width: 600px;  /* A fixed width for the form */
            background: white;
            padding: 30px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px; /* Rounded corners for the form */
        }

        .info-text {
            background: rgb(169, 104, 210);
            color: white;
            padding: 10px;
            border-radius: 5px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-top: 10px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .send-btn {
            background:rgb(169, 104, 210);
            color: white;
            border: none;
            padding: 10px;
            margin-top: 10px;
            cursor: pointer;
        }

        .send-btn:hover {
            background-color: rgb(113, 5, 180);/* Slight hover effect */
        }
		 /* Header styles */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: rgb(169, 104, 210);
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
            color: rgb(113, 5, 180);
        }

        /* Title styles */
        .title {
            text-align: center;
            font-size: 24px;
            font-weight: bold;
            margin: 20px 0;
            font-size: 28px;
            color: rgb(169, 104, 210);
            margin-bottom: 20px;
        }
        
    </style>
</head>
<body>
<div class="header">
       
        <div class="nav-bar">
           <a href="home.php">Home</a>
            <a href="about_us.php">About Us</a>
            <a href="contact_us.php">Contact Us</a>
            <a href="Blog.php">Blog</a>
            <a href="registration.php">Sign Up</a>
            <a href="login.php">Sign In</a>
            <a href="cart.php">Cart</a>
        </div>
    </div>
<br/>
<br/>
<br/>
<br/>
    <div class="container">
	<br/>
<br/>
<br/>
<br/>
        <!-- Form centered with fixed width -->
        <main class="contact-form">
            <h2>Feedback - Send Message</h2>
            <p class="info-text">We would <em>love</em> to hear from you!<br> Please use the <strong>Contact Form</strong> to send us a message.</p>
            
            <form id="contactForm">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>

                <label for="message">Message:</label>
                <textarea id="message" name="message" required></textarea>

                <label for="email">Your Email Address:</label>
                <input type="email" id="email" name="email" required>

                <button type="submit" class="send-btn">Send</button>
            </form>
        </main>
    </div>

    <script>
        document.getElementById("contactForm").addEventListener("submit", function(event) {
            event.preventDefault(); // Prevent default form submission

            let name = document.getElementById("name").value;
            let message = document.getElementById("message").value;
            let email = document.getElementById("email").value;

            let subject = `Message from ${name}`;
            let body = `Name: ${name}%0D%0AEmail: ${email}%0D%0AMessage: ${message}`;

            window.location.href = `mailto:bhaktiavatade8@gmail.com?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
        });
    </script>

</body>
</html>
