<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if the "products" array is set
    if (isset($_POST["products"]) && is_array($_POST["products"])) {
        // Retrieve data from the form
        $products = $_POST["products"];

        // Initialize total purchase cost
        $totalCost = 0;

        // Loop through each product
        foreach ($products as $product) {
            // Check if the product is an array
            if (is_array($product)) {
                // Retrieve product details
                $product_id = $product["product_id"];
                $product_name = $product["product_name"];
                $product_cost = $product["product_cost"];
                $quantity = $product["quantity"];

                // Calculate total cost for each product
                $total_product_cost = $product_cost * $quantity;

                // Add total cost to the overall purchase cost
                $totalCost += $total_product_cost;

                // Insert purchase details into the database (you may need to modify this based on your database schema)
                $stmt = $conn->prepare("INSERT INTO purchases (product_id, product_name, quantity, total_cost) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("isid", $product_id, $product_name, $quantity, $total_product_cost);

                if ($stmt->execute()) {
                    // Purchase successful for the current product
                    echo "Purchase successful for $product_name! Total Cost: $" . $total_product_cost . "<br>";
                } else {
                    echo "Error processing purchase for $product_name: " . $stmt->error . "<br>";
                }

                $stmt->close();
            } else {
                echo "Invalid product format: " . print_r($product, true) . "<br>";
            }
        }

        echo "Total Purchase Cost: $" . $totalCost;
    } else {
        echo "No products received in the request.<br>";
    }
} else {
    echo "Invalid request method";
}

$conn->close();
?>
