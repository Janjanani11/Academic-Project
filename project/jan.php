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

        .buy-now-btn {
            background-color: blue;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
            width:200px;
        }

        .buy-now-btn:hover {
            background-color: green;
            
        }

        .modal-header {
            background-color: #5bc0de;
            color: white;
        }

        .modal-footer {
            background-color: #f7f7f7;
        }

        .top-left-btn {
            position: fixed;
            top: 10px;
            left: 10px;
        }

        /* Additional styles for the shopping cart */
        #shoppingCart {
            margin-top: 20px;
        }

        #cartItemList {
            list-style-type: none;
            padding: 0;
        }
    </style>
</head>

<body style="background: linear-gradient(to right, #4169E1, white, #4169E1)">
    <!-- Common "Buy Now" Button at the top-left corner -->
    <div class="container mt-5">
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
                                <?php if (strpos($row["Description"], 'Nutrition Facts') !== false) : ?>
                                    <p class='mb-1 nutrition-facts'><?= $row["Description"] ?></p>
                                <?php else : ?>
                                    <p class='mb-1 product-description'><?= $row["Description"] ?></p>
                                <?php endif; ?>
                                <p class='mb-1'><strong>Ordered Quantity:</strong> <?php echo $row["Quantity"]; ?></p>
                                <p class='mb-1'><strong>Cost:</strong> $<?php echo $row["Cost"]; ?></p>
                                <p class='mb-1'><strong>Manufacturing date:</strong> <?php echo $row["ManufactureDate"]; ?></p>
                                <p class='mb-1'><strong>Expiry date:</strong> <?php echo $row["ExpiryDate"]; ?></p>
                                <button class="buy-now-btn" onclick="openBuyNowModal(
    '<?php echo $row["ProductID"]; ?>',
    '<?php echo htmlspecialchars($row["Name"]); ?>',
    '<?php echo $row["Cost"]; ?>'
)">Buy Now</button>

                            </div>
                        </div>
                    </div>
            <?php
                }
            } else {
                echo "<p>No products found.</p>";
            }

            $conn->close();
            ?>
        </div>
    </div>
 <button id="toggleCartBtn" class="top-left-btn btn btn-primary" onclick="toggleShoppingCart()">Toggle Cart</button>
 <div id="shoppingCart" class="container fixed-top" style="display: none; top: 40px; left: 10px; z-index: 1000;">
        <h4>Your Shopping Cart</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product Name</th>
                    <th>Product Cost</th>
                    <th>Quantity</th>
                    <th>Total Cost</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="cartItemList"></tbody>
        </table>
        <div id="totalCartCost"></div>
        <button class="btn btn-danger btn-sm" onclick="deleteCartItem('all')">Delete All</button>

       <button type="button" class="buy-now-btn" onclick="proceedToPayFromCart()">Proceed to Pay (Cart)</button>
          
    </div>
    
<!-- Modal for Buy Now -->
<div class="modal fade" id="buyNowModal" tabindex="-1" role="dialog" aria-labelledby="buyNowModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="buyNowModalLabel">Buy Now</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Add your form fields here -->
                <form id="buyNowForm">
                    <div class="form-group">
                        <label for="productId">Product ID</label>
                        <input type="text" class="form-control" id="productId" readonly>
                    </div>
                    <div class="form-group">
                        <label for="productName">Product Name</label>
                        <input type="text" class="form-control" id="productName" readonly>
                    </div>
                    <div class="form-group">
                        <label for="productCost">Product Cost</label>
                        <input type="text" class="form-control" id="productCost" readonly>
                    </div>
                    <div class="form-group">
                        <label for="quantity">Quantity</label>
                        <input type="number" class="form-control" id="quantity" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Add to Cart</button>
                    <button type="button" class="buy-now-btn" onclick="proceedToPayFromBuyNow()">Proceed to Pay (Buy Now)</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Your existing scripts and script for handling multiple products -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<script>
    var cartItems = [];

    function openBuyNowModal(productId, productName, productCost) {
        $('#productId').val(productId);
        $('#productName').val(productName);
        $('#productCost').val(productCost);
        $('#quantity').val(1); // Reset quantity to 1 when opening the modal

        // Set hidden input fields for product details
        $('#productIdInput').val(productId);
        $('#productNameInput').val(productName);
        $('#productCostInput').val(productCost);

        $('#buyNowModal').modal('show');
    }

    function addToCart() {
        var productId = $('#productId').val();
        var productName = $('#productName').val();
        var productCost = parseFloat($('#productCost').val());
        var quantity = parseInt($('#quantity').val());

        if (isNaN(quantity) || quantity <= 0) {
            alert("Please enter a valid quantity greater than 0.");
            return;
        }

        var existingItemIndex = findCartItemIndex(productId);

        if (existingItemIndex !== -1) {
            cartItems[existingItemIndex].quantity += quantity;
        } else {
            var newItem = {
                productId: productId,
                productName: productName,
                productCost: productCost,
                quantity: quantity
            };
            cartItems.push(newItem);
        }

        updateCart();
        calculateTotalCartCost();
        $('#buyNowModal').modal('hide');
    }

    function updateCart() {
        var cartTable = document.getElementById("cartItemList");
        cartTable.innerHTML = "";

        cartItems.forEach(function (item, index) {
            var row = cartTable.insertRow();
            var cellName = row.insertCell(0);
            var cellCost = row.insertCell(1);
            var cellQuantity = row.insertCell(2);
            var cellTotalCost = row.insertCell(3);
            var cellActions = row.insertCell(4);

            cellName.innerHTML = item.productName;
            cellCost.innerHTML = "$" + item.productCost.toFixed(2);
            cellQuantity.innerHTML = "<input type='number' value='" + item.quantity + "' id='qty_" + index + "' />";
            cellTotalCost.innerHTML = "$" + (item.quantity * item.productCost).toFixed(2);
            cellActions.innerHTML = "<button class='btn btn-warning btn-sm' onclick='editCartItem(" + index + ")'>Edit</button> " +
                "<button class='btn btn-danger btn-sm' onclick='deleteCartItem(" + index + ")'>Delete</button>";
        });

        updateTotalCost();
    }

    function updateTotalCost() {
        var totalCost = 0;

        for (var i = 0; i < cartItems.length; i++) {
            totalCost += cartItems[i].quantity * cartItems[i].productCost;
        }

        // Update total cost display in the shopping cart
        $('#totalCartCost').text("Total Cart Cost: $" + totalCost.toFixed(2));
    }

    function calculateTotalCartCost() {
        var totalCartCost = 0;

        // Iterate through cart items and calculate total cost for each product
        for (var i = 0; i < cartItems.length; i++) {
            totalCartCost += cartItems[i].quantity * cartItems[i].productCost;
        }

        // Update the total cost column in the shopping cart
        $('#totalCartCost').text("Total Cart Cost: $" + totalCartCost.toFixed(2));
    }

    function editCartItem(index) {
        var newQty = parseInt($('#qty_' + index).val());

        if (isNaN(newQty) || newQty <= 0) {
            alert("Please enter a valid quantity greater than 0.");
        } else {
            cartItems[index].quantity = newQty;
            updateCart();
        }
    }

    function deleteCartItem(index) {
        var confirmDelete = confirm("Are you sure you want to delete this item?");
        if (confirmDelete) {
            cartItems.splice(index, 1);
            updateCart();
        }
    }

    function findCartItemIndex(productId) {
        for (var i = 0; i < cartItems.length; i++) {
            if (cartItems[i].productId === productId) {
                return i;
            }
        }
        return -1;
    }

    function deleteAllItems() {
        var confirmDeleteAll = confirm("Are you sure you want to delete all items?");
        if (confirmDeleteAll) {
            cartItems = [];
            updateCart();
        }
    }

    $('#buyNowForm').submit(function (event) {
        event.preventDefault();
        addToCart();
        alert('Item added to cart!');
    });

    function toggleShoppingCart() {
        $('#shoppingCart').toggle();
    }

    function proceedToPayFromBuyNow() {
        // Pass product details to payment form before redirecting
        $('#productIdInput').val($('#productId').val());
        $('#productNameInput').val($('#productName').val());
        $('#productCostInput').val($('#productCost').val());

        // Submit the form
        window.location.href = "paymentform.html";
    }

    function proceedToPayFromCart() {
        if (cartItems.length === 0) {
            alert("Your cart is empty. Add items to proceed to payment.");
        } else {
            // Calculate total cost for all products in the cart before proceeding to payment
            calculateTotalCartCost();

            // Pass product details to payment form before redirecting
            $('#productIdInput').val(cartItems[0].productId); // Assuming only one product in the cart
            $('#productNameInput').val(cartItems[0].productName);
            $('#productCostInput').val(cartItems[0].productCost);

            // Pass the total cart cost to the payment form
            $('#totalCartCostInput').val($('#totalCartCost').text().replace("Total Cart Cost: $", ""));

            // Submit the form
            window.location.href = "paymentform.html";
        }
    }

</script>

</body>

</html>
