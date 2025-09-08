<?php
// Retrieve parameters from the URL
$messageId = isset($_GET['id']) ? $_GET['id'] : null;

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

$query = "SELECT content, advertisement_image, advertisement_video FROM messages WHERE id = $messageId";
$result = mysqli_query($conn, $query);

// Initialize variables to avoid undefined variable warnings
$content = $advertisementImage = $advertisementVideo = "";

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);

    // Store the values in variables
    $content = $row['content'];
    $advertisementImage = $row['advertisement_image'];
    $advertisementVideo = $row['advertisement_video'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Details</title>
    <!-- Include SweetAlert2 CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.20/dist/sweetalert2.min.css">
    <!-- Include FontAwesome CSS (you can replace this with your preferred icon library) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #fafafa;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .container {
            width: 80%;
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0.2, 0.7);
            text-align: left;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        .content-container,
        .advertisement-container {
            margin-bottom: 30px;
        }

        .content-container p {
            line-height: 1.6;
            color: #666;
            text-align: justify;
        }

        .advertisement-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }

        .advertisement-image img {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .advertisement-video video {
            width: 100%;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
        }

        .no-details {
            color: #f00;
            font-weight: bold;
        }

        .icons-container {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }

        .random-icon {
            font-size: <?php echo rand(24, 48); ?>px;
            animation: rotateAndChangeColor <?php echo rand(4, 8); ?>s infinite linear;
        }

        @keyframes rotateAndChangeColor {
            0% {
                transform: rotate(0deg);
                color: <?php echo getRandomColor(); ?>;
            }

            100% {
                transform: rotate(360deg);
                color: <?php echo getRandomColor(); ?>;
            }
        }

        <?php
        function getRandomColor()
        {
            $letters = '0123456789ABCDEF';
            $color = '#';
            for ($i = 0; $i < 6; $i++) {
                $color .= $letters[rand(0, 15)];
            }
            return $color;
        }
        ?>
    </style>
</head>

<body>
    <div class="container">
        <div class="icons-container">
            <!-- Add more random icons here -->
            <i class="random-icon fas fa-star"></i>
            <i class="random-icon fas fa-heart"></i>
            <i class="random-icon fas fa-smile"></i>
            <!-- Add more icons as needed -->
        </div>

        <div class="content-container">
            <h2>Content</h2>
            <?php
            if ($content) {
                echo "<p>$content</p>";
            } else {
                echo "<p class='no-details'>No details found for the selected message.</p>";
            }
            ?>
        </div>

        <div class="advertisement-container">
            <h2>Advertisement</h2>
            <?php
            if ($advertisementImage) {
                echo "<div class='advertisement-image'>
                        <img src='$advertisementImage' alt='Advertisement Image'>
                    </div>";
            }

            if ($advertisementVideo) {
                echo "<div class='advertisement-video'>
                        <video controls>
                            <source src='$advertisementVideo' type='video/mp4'>
                            Your browser does not support the video tag.
                        </video>
                    </div>";
            }
            ?>
        </div>

        <div class="icons-container">
            <!-- Add more random icons here -->
            <i class="random-icon fas fa-thumbs-up"></i>
            <i class="random-icon fas fa-coffee"></i>
            <i class="random-icon fas fa-music"></i>
            <!-- Add more icons as needed -->
        </div>
    </div>
</body>

</html>
