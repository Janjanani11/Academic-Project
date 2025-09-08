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

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['orderID'])) {
    $orderID = $_POST['orderID'];

    // Fetch order details from the database
    $sqlOrderDetails = "SELECT * FROM orders WHERE OrderID = $orderID";
    $resultOrderDetails = $conn->query($sqlOrderDetails);

    if ($resultOrderDetails->num_rows > 0) {
        $order = $resultOrderDetails->fetch_assoc();

        // Generate the bill content
        $billContent = "<h1>Order Bill</h1>";
        $billContent .= "<strong>Order ID:</strong> " . $order["OrderID"] . "<br>";
        $billContent .= "<strong>User ID:</strong> " . $order["UserID"] . "<br>";
        $billContent .= "<strong>Username:</strong> " . $order["Username"] . "<br>";
        $billContent .= "<strong>Address:</strong> " . $order["Address"] . "<br>";
        $billContent .= "<strong>Phone Number:</strong> " . $order["PhoneNumber"] . "<br>";
        $billContent .= "<strong>Order Date:</strong> " . $order["OrderDate"] . "<br>";
        $billContent .= "<strong>Product ID:</strong> " . $order["ProductID"] . "<br>";
        $billContent .= "<strong>Quantity:</strong> " . $order["Quantity"] . "<br>";
        $billContent .= "<strong>Total Cost:</strong> $" . $order["TotalCost"] . "<br>";
        $billContent .= "<strong>Payment Status:</strong> " . ($order["PaymentStatus"] ? "Success" : "Cancel") . "<br>";

        // Return the bill content as JSON
        echo json_encode(['billContent' => $billContent]);
    } else {
        echo json_encode(['error' => 'Error fetching order details for bill generation.']);
    }
} else {
    echo json_encode(['error' => 'Invalid request.']);
}

$conn->close();
?>
