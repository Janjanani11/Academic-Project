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

// Retrieve user information
$username = $_POST["username"];
$address = $_POST["address"];
$phone = $_POST["phone"];
$additionalComments = $_POST["additionalComments"];

// Insert user information into the database
$stmtUser = $conn->prepare("INSERT INTO purchased_users (Username, Address, PhoneNumber, AdditionalComments) VALUES (?, ?, ?, ?)");
$stmtUser->bind_param("ssss", $username, $address, $phone, $additionalComments);

if ($stmtUser->execute()) {
    echo "User details added successfully!";
} else {
    echo "Error adding user details: " . $stmtUser->error;
}

$stmtUser->close();

// Retrieve purchased product details
$products = $_POST["products"];

foreach ($products as $product) {
    $productName = $product["name"];
    $quantity = $product["quantity"];
    $totalCost = $product["cost"];

    // Insert purchased product details into the database (you may need to modify the table structure)
    $stmtProduct = $conn->prepare("INSERT INTO purchased_products (ProductName, Quantity, TotalCost) VALUES (?, ?, ?)");
    $stmtProduct->bind_param("sid", $productName, $quantity, $totalCost);

    if ($stmtProduct->execute()) {
        echo "Purchased product details added successfully!";
    } else {
        echo "Error adding purchased product details: " . $stmtProduct->error;
    }

    $stmtProduct->close();
}

$conn->close();
?>
