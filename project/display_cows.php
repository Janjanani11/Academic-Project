<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Cows</title>
    <style>

        body {
            background: #f5f5f5;
            font-family: 'Arial', sans-serif;
            margin: 20px;
            padding: 0;
        }

        .cow-card {
            margin: 20px;
            padding: 30px;
            background: linear-gradient(45deg, #ff99cc, #66ccff);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 15px;
            text-align: left;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transform: translateY(0);
            transition: transform 0.3s;
            flex-basis: calc(50% - 40px); /* Show two items per row */
            max-width: 800px; /* Increased max-width */
            margin: 0 auto;
        }

        .cow-image {
            width: 350px; /* Increased photo size */
            height: 280px; /* Increased photo size */
            object-fit: cover;
            border-radius: 70%;
            margin-right: 20px;
            border: 9px solid #fff;
            box-shadow: 0 0 10px rgba(0.3, 0.6, 0, 0.7);
        }

        .cow-details {
            color: #fff;
            max-width: 400px;
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }
      /* Your CSS styling goes here */
        .place-order-btn {
            background-color: #4CAF50;
            color: #fff;
            padding: 8px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .place-order-btn:hover {
            background-color: #45a049;
        }    </style>
</head>
<body>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM cows";
$result = $conn->query($sql);

// Display "Place Order" button at the top
echo '<a href="cowbuyform.php" class="place-order-btn">Place Order</a>';


if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="cow-card">';
        echo '<img class="cow-image" src="' . $row['cowImage'] . '" alt="Cow Image">';
        echo '<div class="cow-details">';
        echo '<h2>' . $row['cowBreed'] . '</h2>';
        echo '<p>Age: ' . $row['cowAge'] . '</p>';
        echo '<p>Cow ID: ' . $row['id'] . '</p>'; // Display Cow ID
        echo '<p>Seller ID: ' . $row['seller_id'] . '</p>'; // Display Seller ID
        echo '<p>Color: ' . $row['cowColor'] . '</p>';
        echo '<p>Weight: ' . $row['cowWeight'] . '</p>';
        echo '<p>Milk Quantity: ' . $row['milkQuantity'] . '</p>';
        echo '<p>Description: ' . $row['cowDescription'] . '</p>';
        echo '</div>';
        echo '</div>';
    }
} else {
    echo "No cows found in the database.";
}

$conn->close();
?>
</body>
</html>