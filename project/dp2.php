<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .container {
            background: linear-gradient(to top, white, #4169E1);
            padding: 20px;
        }

        .product-box {
            display: flex;
            overflow: hidden;
            margin-bottom: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(3, 3, 2, 0.2);
        }

        .product-image {
            width: 200px;
            height: 250px;
            object-fit: cover;
            border-radius: 15px 0 0 15px;
        }

        .product-details {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 10px;
            background: white;
            color: #333;
            border-radius: 0 15px 15px 0;
        }
    </style>
</head>

<body style="background: linear-gradient(to right, #4169E1, white, #4169E1)">
    <div class="container mt-5">
        <div class="container mt-4">
            <h2 class="mb-4">Product List</h2>
            <form method="post" action="process_purchase.php">
                <?php
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "mydb";

                $conn = new mysqli($servername, $username, $password, $dbname);

                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT * FROM products"; // Update the table name if needed
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<div class="col-md-12">
                            <div class="product-box">
                                <img src="' . $row["ImageURL"] . '" alt="Product Image" class="product-image">
                                <div class="product-details">
                                    <h5 class="mb-1">' . htmlspecialchars($row["Name"]) . '</h5>';
                        if (strpos($row["Description"], 'Nutrition Facts') !== false) {
                            echo '<p class="mb-1 nutrition-facts">' . $row["Description"] . '</p>';
                        } else {
                            echo '<p class="mb-1 product-description">' . $row["Description"] . '</p>';
                        }
                        echo '<p class="mb-1"><strong>Cost:</strong> $' . $row["Cost"] . '</p>
                                    <p class="mb-1"><strong>Quantity:</strong> ' . $row["Quantity"] . '</p>
                                    <input type="hidden" name="products[' . $row["ProductID"] . '][product_id]" value="' . $row["ProductID"] . '">
                                    <input type="hidden" name="products[' . $row["ProductID"] . '][product_name]" value="' . $row["Name"] . '">
                                    <input type="hidden" name="products[' . $row["ProductID"] . '][product_cost]" value="' . $row["Cost"] . '">
                                    <div class="form-group">
                                        <label for="quantity">Quantity:</label>
                                        <input type="number" class="form-control" name="products[' . $row["ProductID"] . '][quantity]" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">BUY NOW</button>
                                </div>
                            </div>
                        </div>';
                    }
                } else {
                    echo "<p>No products found.</p>";
                }

                $conn->close();
                ?>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
