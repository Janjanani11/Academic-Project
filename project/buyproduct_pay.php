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

        .cart-buttons {
            position: fixed;
            top: 10px;
            right: 10px;
            z-index: 999;
            margin-top: 20px;
        }

        .cart-icon {
            width: 20px;
            height: 20px;
            margin-right: 5px;
        }

        .buy-now-form {
            margin-top: 10px;
        }
    </style>
</head>

<body style="background: linear-gradient(to right, #4169E1, white, #4169E1)">
    <div class="container mt-5">
        <div class="modal" id="userInputModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Enter Quantity</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form id="userInputForm">
                            <label for="productId">productId:</label>
                            <input type="show" id="productId" readonly>
                             <label for="productName">productName:</label>
                            <input type="show" id="productName" readonly>
                             <label for="productCost">productCost:</label>
                            <input type="show" id="productCost" readonly>
                            <div class="form-group">
                                <label for="quantity">Quantity:</label>
                                <input type="number" class="form-control" id="quantity" required>
                            </div>
                           <button class='btn btn-secondary' data-toggle="modal" data-target="#userInputModal"
    onclick='showUserInputModal(<?php echo $row["ProductID"]; ?>, "<?php echo $row["Name"]; ?>", <?php echo $row["Cost"]; ?>)'>Add to Cart</button>

                            <button type="button" class="btn btn-primary" onclick="proceedToPayment()">Proceed to Payment</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal" id="cartModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Shopping Cart</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div id="cartContentModal"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="proceedToPayment()">Proceed to Payment</button>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="mb-4">Product List</h2>
        <div class="row">
        

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "mydb";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?> 
                 <?php

            $sql = "SELECT * FROM products";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-md-12">
                        <div class="product-box">
                            <img src='<?php echo $row["ImageURL"]; ?>' alt='Product Image' class='product-image'>
                            <div class='product-details'>
                                <h5 class='mb-1'><?php echo htmlspecialchars($row["Name"]); ?></h5>
                                <?php
                                if (strpos($row["Description"], 'Nutrition Facts') !== false) {
                                    echo "<p class='mb-1 nutrition-facts'>" . $row["Description"] . "</p>";
                                } else {
                                    echo "<p class='mb-1 product-description'>" . $row["Description"] . "</p>";
                                }
                                ?>
                                <p class='mb-1'><strong>Ordered Quantity:</strong> <span
                                        id='orderedQuantity<?php echo $row["ProductID"]; ?>'></span></p>
                                <p class='mb-1'><strong>Cost:</strong> $<?php echo $row["Cost"]; ?></p>
                                <p class='mb-1'><strong>Manufacturing date:</strong> <?php echo $row["ManufactureDate"]; ?>
                                </p>
                                <p class='mb-1'><strong>Exp_date:</strong> <?php echo $row["ExpiryDate"]; ?></p>

                                <div class='d-flex justify-content-between'>
                                   <button class='btn btn-secondary addToCartBtn' data-toggle="modal" data-target="#userInputModal"
    data-productid="<?php echo $row["ProductID"]; ?>"
    data-productname="<?php echo $row["Name"]; ?>"
    data-productcost="<?php echo $row["Cost"]; ?>">Add to Cart</button>

                                </div>

                                <div id='totalCost<?php echo $row["ProductID"]; ?>' class='mt-2'></div>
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

   <script>
    var shoppingCart = [];

    function addToCart() {
        var productId = document.getElementById('productId').value;
        var productName = document.getElementById('productName').value;
        var productCost = parseFloat(document.getElementById('productCost').value);
        var quantity = parseInt(document.getElementById('quantity').value);

        if (isNaN(quantity) || quantity <= 0) {
            alert('Please enter a valid quantity.');
            return;
        }

        var existingItemIndex = findCartItemIndex(productName);

        if (existingItemIndex !== -1) {
            shoppingCart[existingItemIndex].quantity += quantity;
            shoppingCart[existingItemIndex].cost += productCost * quantity;
        } else {
            shoppingCart.push({ name: productName, quantity: quantity, cost: productCost * quantity });
        }

        updateCartDisplay();
        $('#userInputModal').modal('hide');
    }

    function updateCartDisplay() {
        var cartContentDiv = document.getElementById("cartContentModal");

        var cartContentHTML = '<strong>Shopping Cart:</strong><br>';

        if (shoppingCart.length > 0) {
            for (var i = 0; i < shoppingCart.length; i++) {
                cartContentHTML += shoppingCart[i].quantity + ' ' + shoppingCart[i].name +
                    ' - Total Cost: $' + shoppingCart[i].cost.toFixed(2) +
                    ' <button onclick="deleteCartItem(\'' + shoppingCart[i].name + '\')">Delete</button>' +
                    ' <button onclick="editCartItem(\'' + shoppingCart[i].name + '\', ' + shoppingCart[i].quantity + ')">Edit</button><br>';
            }
        } else {
            cartContentHTML += 'Your shopping cart is empty.';
        }

        cartContentDiv.innerHTML = cartContentHTML;
    }

    function deleteCartItem(productName) {
        var index = findCartItemIndex(productName);
        if (index !== -1) {
            shoppingCart.splice(index, 1);
            updateCartDisplay();
        }
    }

    function editCartItem(productName, currentQuantity) {
        var newQuantity = prompt('Enter the new quantity for ' + productName, currentQuantity);

        if (newQuantity !== null && newQuantity > 0) {
            var index = findCartItemIndex(productName);
            if (index !== -1) {
                shoppingCart[index].quantity = parseInt(newQuantity);
                shoppingCart[index].cost = shoppingCart[index].quantity * selectedProductCost;
                updateCartDisplay();
            }
        }
    }

    function proceedToPayment() {
        $('#cartModal').modal('show');
    }

    function findCartItemIndex(productName) {
        return shoppingCart.findIndex(item => item.name === productName);
    }

    // ... (your existing JavaScript code) ...

    // Call this function when the page loads to update the cart display
    updateCartDisplay();
</script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>

</html>
