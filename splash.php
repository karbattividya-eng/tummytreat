<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Splash Screen</title>
    <style>
        /* Reset styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            font-family: Arial, sans-serif;
        }

        /* Splash Screen Styles */
        .splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }

        .splash-screen h1 {
            color: white;
            font-size: 2.5rem;
            text-align: center;
            animation: fade-in 1.5s ease-in-out;
        }

        /* Animation for fade-in effect */
        @keyframes fade-in {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>

<!-- Splash Screen -->
<div class="splash-screen" id="splashScreen">
    <h1>Welcome to My Website</h1>
</div>

<script>
    // JavaScript to control splash screen behavior
    document.addEventListener("DOMContentLoaded", () => {
        const splashScreen = document.getElementById("splashScreen");

        // Simulate a delay (e.g., 4 seconds) for the splash screen
        setTimeout(() => {
            splashScreen.style.display = "none"; // Hide splash screen

            // Redirect to sign_up.php after 4 seconds
            window.location.href = "registration.php";
        }, 4000); // Adjust the delay time as needed (in milliseconds)
    });
</script>

</body>
</html>
