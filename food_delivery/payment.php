<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="payment-container">
        <h2>Payment Page</h2>
        <form class="payment-form" id="paymentForm">
            <label for="name">Full Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter your name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" placeholder="Enter your email" required>

            <label for="phone">Phone Number:</label>
            <input type="tel" id="phone" name="phone" placeholder="Enter your phone number" required>

            <label for="amount">Amount:</label>
            <input type="number" id="amount" name="amount" placeholder="Enter amount to pay" required>

            <button type="submit">Proceed to Payment</button>
        </form>

        <div class="qr-section">
            <h3>Scan the QR Code to Complete Payment</h3>
            <img src="your-qr-code.png" alt="QR Code" class="qr-code">
            <p>Scan the QR code using any UPI-compatible app to complete the payment.</p>
        </div>
    </div>

    


    <script>
        document.getElementById("paymentForm").addEventListener("submit", function(event) {
            event.preventDefault();
            document.querySelector(".qr-section").style.display = "block";
        });
    </script>

</body>
</html>
