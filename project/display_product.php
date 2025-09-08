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
    $username = $_POST["username"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];
    $additionalComments = $_POST["additionalComments"];
    $products = $_POST["products"];

    $stmtUser = $conn->prepare("INSERT INTO purchased_users (Username, Address, PhoneNumber, AdditionalComments) VALUES (?, ?, ?, ?)");
    $stmtUser->bind_param("ssss", $username, $address, $phone, $additionalComments);

    if ($stmtUser->execute()) {
        echo "User details added successfully!\n";
    } else {
        echo "Error adding user details: " . $stmtUser->error . "\n";
    }

    $stmtUser->close();

    foreach ($products as $product) {
        $productName = $product["name"];
        $quantity = $product["quantity"];
        $cost = $product["cost"];

        $stmtProduct = $conn->prepare("INSERT INTO purchased_products (ProductName, Quantity, Cost) VALUES (?, ?, ?)");
        $stmtProduct->bind_param("sid", $productName, $quantity, $cost);

        if ($stmtProduct->execute()) {
            echo "Product details added successfully!\n";
        } else {
            echo "Error adding product details: " . $stmtProduct->error . "\n";
        }

        $stmtProduct->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <!-- Add Bootstrap CDN link -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        /* Your existing styles */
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

        /* Add more styles as needed */
    </style>
</head>

<body style="background: linear-gradient(to right, #4169E1, white, #4169E1)">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <h2 class="mb-4">Product List</h2>
            </div>

            <?php
            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-4">
                        <div class="product-box">
                            <img src='<?php echo $row["ImageURL"]; ?>' alt='Product Image' class='product-image'>
                            <div class='product-details'>
                                <h5 class='mb-1'><?php echo htmlspecialchars($row["Name"]); ?></h5>
                                <p class='mb-1 product-description'><?php echo $row["Description"]; ?></p>
                                <p class='mb-1'><strong>Cost:</strong> $<?php echo $row["Cost"]; ?></p>
                                <button class='btn btn-secondary'
                                    onclick='buyNow("<?php echo $row["Name"]; ?>", <?php echo $row["Cost"]; ?>, <?php echo $row["ProductID"]; ?>)'>BUY
                                    NOW</button>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }
            ?>
        </div>
    </div>

    <div class="bg-light p-3">
        <div class="mt-4">
            <h4>Shopping Cart</h4>
            <div id="cartContent" class="mt-2"></div>
        </div>
        <div id="totalCostDisplay" class="mr-3"></div>
        <button class="btn btn-success mt-3" onclick="confirmPayment()">Pay Now</button>
    </div>

    <!-- Bootstrap JS and other scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Your existing JavaScript code for shopping cart functionality
var shoppingCart = [];

        function findCartItemIndex(productName) {
            return shoppingCart.findIndex(item => item.name === productName);
        }

        function addToCart(productName, quantity, totalCost) {
            var existingItemIndex = shoppingCart.findIndex(item => item.name === productName);

            if (existingItemIndex !== -1) {
                // Update quantity and total cost if the item already exists in the cart
                shoppingCart[existingItemIndex].quantity += quantity;
                shoppingCart[existingItemIndex].cost += totalCost;
            } else {
                // Add the item to the cart if it doesn't exist
                shoppingCart.push({ name: productName, quantity: quantity, cost: totalCost });
            }

            updateCartDisplay();
        }

        function deleteCartItem(productName) {
            var index = findCartItemIndex(productName);
            if (index !== -1) {
                shoppingCart.splice(index, 1);
                updateCartDisplay();
            }
        }

        function updateCartDisplay() {
            var cartContentDiv = document.getElementById("cartContent");
            var totalCostDisplay = document.getElementById("totalCostDisplay");

            var cartContentHTML = '<strong>Shopping Cart:</strong><br>';

            if (shoppingCart.length > 0) {
                for (var i = 0; i < shoppingCart.length; i++) {
                    cartContentHTML += shoppingCart[i].quantity + ' ' + shoppingCart[i].name +
                        ' - Total Cost: $' + shoppingCart[i].cost.toFixed(2) +
                        ' <button onclick="deleteCartItem(\'' + shoppingCart[i].name + '\')">Delete</button><br>';
                }
                totalCostDisplay.innerHTML = "<strong>Total Cost:</strong> $" + calculateTotalCost().toFixed(2);
            } else {
                cartContentHTML += 'Your shopping cart is empty.';
                totalCostDisplay.innerHTML = '';
            }

            cartContentDiv.innerHTML = cartContentHTML;
        }

        function calculateTotalCost() {
            var totalCost = 0;
            for (var i = 0; i < shoppingCart.length; i++) {
                totalCost += shoppingCart[i].cost;
            }
            return totalCost;
        }

        function proceedToCheckout() {
            var totalCost = calculateTotalCost().toFixed(2);
            document.getElementById("totalCostDisplay").innerHTML = "<strong>Total Cost:</strong> $" + totalCost;
            alert('Proceeding to checkout. Total Cost: $' + totalCost);
        }

        updateCartDisplay();

        function buyNow(productName, cost, productId) {
            var existingItemIndex = findCartItemIndex(productName);

            if (existingItemIndex !== -1) {
                // Product is already in the cart, ask for quantity update
                var orderQuantity = prompt("Enter the order quantity for " + productName);
                if (orderQuantity !== null) {
                    orderQuantity = parseInt(orderQuantity);
                    var totalCost = orderQuantity * cost;
                    // Update the quantity and total cost
                    shoppingCart[existingItemIndex].quantity = orderQuantity;
                    shoppingCart[existingItemIndex].cost = totalCost;

                    // Display the ordered quantity and clear updating quantity
                    var orderedQuantity = document.getElementById('orderedQuantity' + productId);

                    orderedQuantity.innerHTML = orderQuantity;

                    updateCartDisplay();
                }
            } else {
                // Product is not in the cart, proceed as before
                var orderQuantity = prompt("Enter the order quantity for " + productName);
                if (orderQuantity !== null) {
                    orderQuantity = parseInt(orderQuantity);
                    var totalCost = orderQuantity * cost;
                    addToCart(productName, orderQuantity, totalCost);
                }
            }
        }
// ...
    // In the payNow() function
   function generateBill() {
    var billContent = "<h1>Order Bill</h1>";
    billContent += "<strong>Items:</strong><br>";

    for (var i = 0; i < shoppingCart.length; i++) {
        billContent += shoppingCart[i].quantity + ' ' + shoppingCart[i].name +
            ' - Total Cost: $' + shoppingCart[i].cost.toFixed(2) + '<br>';
    }

    billContent += "<br><strong>Total Cost:</strong> $" + calculateTotalCost().toFixed(2);

    // Create a Blob containing the HTML content
    var blob = new Blob([billContent], { type: 'text/html' });

    // Create a download link
    var link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'order_bill.html';

    // Append the link to the document and trigger a click event
    document.body.appendChild(link);
    link.click();

    // Clean up by removing the link
    document.body.removeChild(link);
}
        // New JavaScript code for payment flow
        function confirmPayment() {
            // Create a Bootstrap modal for user information
            var userInformationModal = `
                <div class="modal" id="userInformationModal">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">Enter User Information</h4>
                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                            </div>
                            
                            <!-- Modal Body -->
                            <div class="modal-body">
                                <form id="userInformationForm">
                                    <div class="form-group">
                                        <label for="username">Username:</label>
                                        <input type="text" class="form-control" id="username" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="address">Address:</label>
                                        <input type="text" class="form-control" id="address" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="phone">Phone Number:</label>
                                        <input type="text" class="form-control" id="phone" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="additionalComments">Additional Comments or Preferences:</label>
                                        <textarea id="additionalComments" name="additionalComments" rows="4" cols="50"></textarea>
                                    </div>
                                    <button class="btn btn-success mt-3" onclick="calculateTotalCost()">Calculate Total Cost</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            // Append the modal to the document
            document.body.insertAdjacentHTML('beforeend', userInformationModal);

            // Initialize the Bootstrap modal
            $('#userInformationModal').modal('show');
        }

        function calculateTotalCost() {
            // Retrieve product details and calculate total cost
            var totalCost = calculateTotalCost().toFixed(2);

            // Display the total cost
            var totalCostDisplay = "<strong>Total Cost:</strong> $" + totalCost;
            document.getElementById("totalCostDisplay").innerHTML = totalCostDisplay;

            // Proceed with the payment
            alert('Total Cost: $' + totalCost + '\nProceeding with the payment.');

            // Close the modal after payment
            $('#userInformationModal').modal('hide');
        }
    </script>
</body>

</html>
