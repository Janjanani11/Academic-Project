<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Orders</title>
    <!-- Add Bootstrap CDN link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Your existing styles */

        .container {
            background: linear-gradient(to top, white, #4169E1);
            padding: 20px;
        }

        .product-orders {
            margin-top: 20px;
        }

        .pay-now-btn {
            margin-top: 10px;
        }
    </style>
</head>

<body style="background: linear-gradient(to right, #4169E1, white, #4169E1)">
    <div class="container mt-5">
        <h2 class="mb-4">Product Orders</h2>

        <div class="product-orders">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Pay Now</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Assuming $products is an array of products from your database
                    foreach ($products as $product) {
                        echo "<tr>";
                        echo "<td>{$product['Name']}</td>";
                        echo "<td>{$product['Quantity']}</td>";
                        echo "<td><button class='btn btn-primary pay-now-btn' onclick='payNow({$product['ProductID']})'>Pay Now</button></td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Your existing scripts and payNow function -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function payNow(productId) {
            // Handle the Pay Now functionality, e.g., redirect to a payment page or perform payment processing
            console.log("Product ID:", productId);
        }
    </script>
</body>

</html>
