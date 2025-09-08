<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Your database connection code here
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $address = $_POST["address"];
    $phone = $_POST["phone"];
    $productName = $_POST["productName"];
    $productPrice = $_POST["productPrice"];
    $quantity = $_POST["quantity"];
    $productId = $_POST["productId"]; // Add this line to capture ProductID

    $sql = "INSERT INTO purchased_products (Name, Address, PhoneNumber, ProductName, ProductPrice, Quantity, ProductID) VALUES ('$name', '$address', '$phone', '$productName', $productPrice, $quantity, $productId)";

    if ($conn->query($sql) === TRUE) {
        echo "Record inserted successfully";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close the database connection
$conn->close();
?>
