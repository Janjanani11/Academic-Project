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
    // Extract form data
    $full_name = $_POST["full_name"];
    $name_on_card = $_POST["name_on_card"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $city = $_POST["city"];
    $state = $_POST["state"];
    $zip_code = $_POST["zip_code"];
    $status = $_POST["submit_btn"] === "PAY NOW" ? "paid" : "unpaid";

    // Product details from hidden input fields
    $productId = $_POST["productId"];
    $productName = $_POST["productName"];
    $productCost = $_POST["productCost"];

    // Insert data into the payments table
    // You need to modify this SQL query based on your database structure
  

    // Validate card number (must be 16 digits)
    $card_number = $_POST["card_number"];
    if (!preg_match('/^\d{16}$/', $card_number)) {
        die("Error: Card number must be 16 digits.");
    }

    // Check if the cardholder's name is unique
    $check_duplicate_name = "SELECT id FROM payments WHERE name_on_card = '$name_on_card' LIMIT 1";
    $result_duplicate_name = $conn->query($check_duplicate_name);
    if ($result_duplicate_name->num_rows > 0) {
        die("Error: Cardholder's name must be unique.");
    }

    // Insert data into the database
     $sql = "INSERT INTO payments (full_name, name_on_card, email, address, city, state, zip_code, product_id, product_name, product_cost, status)
            VALUES ('$full_name', '$name_on_card', '$email', '$address', '$city','$zip_code', '$status', '$productId', '$productName', '$productCost', '$state')";


    if ($conn->query($sql) === TRUE) {
        echo "Payment details stored successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
