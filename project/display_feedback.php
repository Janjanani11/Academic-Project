<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve top 3 best products
$topProductsQuery = "SELECT * FROM products 
                    WHERE totalRatings > 0
                    ORDER BY (0.7 * averageRating + 0.3 * totalRatings) DESC 
                    LIMIT 3";

$result = $conn->query($topProductsQuery);

if ($result->num_rows > 0) {
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Top 3 Best Products</title>
        <style>
            body {
                font-family: 'Arial', sans-serif;
                text-align: center;
                margin: 0;
                padding: 0;font-size:20px;
                box-sizing: border-box;background: linear-gradient(to right, white, #4169E1);
            }

            .products-container {
                display: flex;
                justify-content: center;
                align-items: center;
                overflow-x: auto;
                margin-top: 50px;
                padding: 20px;
            }

            .product-container {
                width: 350px;height:600px;
                margin: 0 10px;
                padding: 20px;
                background-color: #fff;
                box-shadow: 0 4px 8px rgba(0, 0.3, 0, 0.3);
                border-radius: 8px;
                overflow: hidden;
                transition: transform 0.3s ease;
            }

            .product-container:hover {
                transform: translateY(-40px);
            }

            .product-image {
                max-width: 100%;
                height: auto;
                border-radius: 10px;
            }

            .product-details {
                text-align: left;
                margin-top: 20px;
            }

            h2 {
                color: red;
            }

            p {
                margin: 10px 0;
                color: #555;
            }
        </style>
    </head>
    <body>
        <div class='products-container'>
    ";

    while ($row = $result->fetch_assoc()) {
        $imageUrl = $row['ImageURL'];
        echo "
        <div class='product-container'>
            <img src='$imageUrl' alt='Product Image' class='product-image'>
            <h2>{$row['Name']}</h2>
            <div class='product-details'>
                <p><strong>Description:</strong> {$row['Description']}</p>
                <p><strong>Price:</strong> {$row['Cost']}</p>
                <p><strong>Quantity:</strong> {$row['Quantity']}</p>
                <!-- Add more details as needed -->
            </div>
        </div>
        ";
    }

    echo "
        </div>
    </body>
    </html>
    ";
} else {
    echo "No feedback data available.";
}

// Close the database connection
$conn->close();
?>
