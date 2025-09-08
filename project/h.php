<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat&display=swap">

    <title>Welcome to Your Website</title>
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            margin: 0;
            overflow: hidden;
            display: flex;
            height: 100vh;
            color: #ffffff;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to top, #00ffff, white);
            background-size: cover;
            background-attachment: fixed;
            position: relative;
        }

        .slideshow-container {
            overflow: hidden;
            border-radius: 50%;
            position: relative;
            width: 80vmin;
            height: 80vmin;
        }

        .mySlides {
            display: none;
            background-size: cover;
            background-position: center;
            height: 100%;
            width: 100%;
            border-radius: 50%;
            position: absolute;
            animation: fadeInRotate 1s ease-in-out;
        }

        @keyframes fadeInRotate {
            from {
                opacity: 0;
                transform: rotate(45deg) scale(0.8);
            }
            to {
                opacity: 1;
                transform: rotate(0deg) scale(1);
            }
        }

        .slide-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            padding: 20px;
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
        }

        .slide-content h1 {
            color: #2e2e2e;
            margin-bottom: 20px;
        }

        .slide-content p {
            color: #474747;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .login-link {
            position: absolute;
            top: 20px;
            right: 30px;
            z-index: 1;
            animation: jump 0.5s infinite alternate; /* Faster jumping animation */
        }

        @keyframes jump {
            from {
                transform: translateY(0);
            }
            to {
                transform: translateY(-20px);
            }
        }

        .login-link a {
            background: linear-gradient(to right, #ff9a9e, #fad0c4);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 10px 20px;
            font-size: 20px;
            border-radius: 7px;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
            display: flex;
            align-items: center;
        }

        .login-link a:hover {
            background-color: cyan;
            color: #2e2e2e;
        }

        .login-link a span {
            margin-left: 5px;
        }

        .logo {
            position: absolute;
            top: 20px;
            left: 20px;
            max-width: 100px;
            max-height: 100px;
            transition: transform 0.3s ease-in-out;
        }

        .logo:hover {
            transform: scale(1.1);
        }
    </style>
</head>

<body>
    <img src="logo.jpg" alt="Your Logo" class="logo">

    <div class="slideshow-container">
        <?php
        $slides = array(
            array("milk", "Welcome to E-TAILING DAIRY COMMERCE & FARM ENGAGEMENT HUBE Website", "Cow milk is a great way to start your day. Start with the best"),
            array("pic4.jpg", "Cow milk is a great way to start your day. Start with the best", "Cow’s milk is the most natural and complete source of protein, vitamins and minerals."),
            array("m1", "The milk that changed the world.", "The secret to a good sleep? Fresh milk."),
            array("oreomilkshake", "Login to Your Account", "Access exclusive features by logging in.")
        );

        foreach ($slides as $index => $slide) {
            echo '<div class="mySlides" style="background-image: url(' . $slide[0] . ');">';
            echo '<div class="slide-content">';
            echo '<h1>' . $slide[1] . '</h1>';
            echo '<p>' . $slide[2] . '</p>';
            echo '</div>';
            echo '</div>';
        }
        ?>
    </div>

    <div class="login-link">
        <a href="login5.php">
            Login
            <span>&#x1F511;</span>
        </a>
    </div>

    <script>
        let slideIndex = 0;

        function showSlides() {
            const slides = document.getElementsByClassName("mySlides");

            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";
            }

            slideIndex++;

            if (slideIndex > slides.length) {
                slideIndex = 1;
            }

            slides[slideIndex - 1].style.display = "block";

            setTimeout(showSlides, 2000);
        }

        document.addEventListener("DOMContentLoaded", function () {
            showSlides();
        });
    </script>
</body>

</html>
