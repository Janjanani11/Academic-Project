<?php
$servername = "localhost";
$username = "users";
$password = ""; // Empty string since there's no password
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

// Fetch messages and files from the database
$sql = "SELECT content, advertisement_image, advertisement_video FROM messages";
$result = $conn->query($sql);

// Close the database connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages and Files</title>
    <style>
        /* Add your CSS styles for better formatting */
        div {
            border: 1px solid #ddd;
            padding: 10px;
            margin-bottom: 10px;
        }

        img, video {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body>
    <h1>Messages and Files</h1>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $content = $row["content"];
            $image = $row["advertisement_image"];
            $video = $row["advertisement_video"];

            echo "<div>";
            echo "<p><strong>Content:</strong> $content</p>";

            if (!empty($image)) {
                echo "<p><strong>Advertisement Image:</strong></p>";
                echo "<img src='$image' alt='Advertisement Image'>";
            }

            if (!empty($video)) {
                echo "<p><strong>Advertisement Video:</strong></p>";
                echo "<video width='300' height='200' controls>";
                echo "<source src='$video' type='video/mp4'>";
                echo "Your browser does not support the video tag.";
                echo "</video>";
            }

            echo "</div>";
        }
    } else {
        echo "<p>No messages found.</p>";
    }
    ?>
</body>

</html>
